<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use App\Models\ActivityLog;
use App\Models\Invoice;
use App\Models\Program;
use App\Models\Student;
use App\Services\QrCodeService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $filters = $request->only(['search', 'billing_month', 'status', 'program_id', 'from_date', 'to_date']);
        $showArchived = $user->isAdmin() && $request->boolean('archived');

        $query = $showArchived
            ? Invoice::onlyTrashed()->with(['student.guardian', 'student.program', 'latestPayment'])
            : Invoice::with(['student.guardian', 'student.program', 'latestPayment']);

        if ($user->isParent()) {
            $studentIds = $user->students()->pluck('id');
            $query->whereIn('student_id', $studentIds);
        }

        $invoices = $query
            ->filter($filters)
            ->orderByDesc('billing_month')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        // Kiraan ringkasan mengikut skop pengguna & tapisan semasa
        $summaryBase = $user->isParent()
            ? Invoice::whereIn('student_id', $user->students()->pluck('id'))
            : Invoice::query();

        $summaryFiltered = (clone $summaryBase)->filter($filters);

        $summary = [
            'total_billed' => (float) (clone $summaryFiltered)->sum('total_amount'),
            'total_paid' => (float) (clone $summaryFiltered)->where('status', 'paid')->sum('total_amount'),
            'total_pending' => (float) (clone $summaryFiltered)->where('status', 'pending')->sum('total_amount'),
            'total_unpaid' => (float) (clone $summaryFiltered)->where('status', 'unpaid')->sum('total_amount'),
            'pending_count' => (clone $summaryFiltered)->where('status', 'pending')->count(),
            'archived_count' => $user->isAdmin() ? Invoice::onlyTrashed()->count() : 0,
        ];

        $currentMonth = now()->format('Y-m');
        $availableMonths = Invoice::withTrashed()
            ->select('billing_month')
            ->distinct()
            ->pluck('billing_month')
            ->push($currentMonth)
            ->unique()
            ->sortDesc()
            ->values();

        $programs = Program::orderBy('name')->get();
        $activeStudents = $user->isAdmin()
            ? Student::with('program')->where('status', 'active')->orderBy('full_name')->get()
            : collect();

        return view('invoices.index', compact(
            'invoices',
            'filters',
            'showArchived',
            'summary',
            'currentMonth',
            'availableMonths',
            'programs',
            'activeStudents'
        ));
    }

    public function show(Request $request, Invoice $invoice): View
    {
        $user = $request->user();
        $invoice->load([
            'student.guardian',
            'student.program',
            'payments.submitter',
            'payments.verifier',
            'approvedPayment.verifier',
        ]);

        if ($user->isParent() && $invoice->student?->user_id !== $user->id) {
            abort(403, __('ui.unauthorized_access'));
        }

        $approvedPayment = $invoice->approvedPayment;
        $qrPayload = implode("\n", [
            'CELIK ILMU FINTRACK - PENGESAHAN BIL & RESIT',
            'No. Invois: ' . $invoice->invoice_no,
            'No. Resit: ' . ($approvedPayment?->receipt_no ?? 'BELUM DISAHKAN'),
            'Murid: ' . ($invoice->student?->full_name ?? '-'),
            'Bulan: ' . $invoice->billing_month,
            'Jumlah: RM ' . number_format((float) $invoice->total_amount, 2),
            'Status: ' . strtoupper($invoice->status),
        ]);

        $qrCode = QrCodeService::generate($qrPayload);

        return view('invoices.show', compact('invoice', 'approvedPayment', 'qrCode'));
    }

    public function store(StoreInvoiceRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $exists = Invoice::withTrashed()
            ->where('student_id', $data['student_id'])
            ->where('billing_month', $data['billing_month'])
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->with('error', __('ui.invoice_duplicate_month'));
        }

        $base = (float) $data['base_amount'];
        $tuition = (float) $data['tuition_amount'];
        $overtime = (float) ($data['overtime_amount'] ?? 0);

        $invoice = Invoice::create([
            'invoice_no' => Invoice::generateInvoiceNo($data['billing_month']),
            'student_id' => $data['student_id'],
            'billing_month' => $data['billing_month'],
            'issue_date' => $data['issue_date'],
            'due_date' => $data['due_date'],
            'base_amount' => $base,
            'tuition_amount' => $tuition,
            'overtime_amount' => $overtime,
            'total_amount' => $base + $tuition + $overtime,
            'status' => 'unpaid',
            'notes' => $data['notes'] ?? null,
        ]);

        ActivityLog::record(
            'create',
            'invoices',
            "Menjana invois individu {$invoice->invoice_no} berjumlah RM " . number_format((float) $invoice->total_amount, 2) . '.',
            $invoice->id
        );

        return redirect()->route('invoices.index', ['billing_month' => $invoice->billing_month])
            ->with('success', __('ui.invoice_created'));
    }

    // Jana invois bulanan secara pukal satu klik untuk semua murid aktif
    public function generateBulk(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'billing_month' => ['required', 'regex:/^\d{4}-\d{2}$/'],
            'due_day' => ['nullable', 'integer', 'min:1', 'max:28'],
        ]);

        $billingMonth = $validated['billing_month'];
        $dueDay = (int) ($validated['due_day'] ?? 10);

        [$year, $month] = array_map('intval', explode('-', $billingMonth));
        $issueDate = Carbon::create($year, $month, 1)->toDateString();
        $dueDate = Carbon::create($year, $month, $dueDay)->toDateString();

        $activeStudents = Student::with('program')
            ->where('status', 'active')
            ->orderBy('id')
            ->get();

        $createdCount = 0;

        DB::transaction(function () use ($activeStudents, $billingMonth, $issueDate, $dueDate, &$createdCount) {
            foreach ($activeStudents as $student) {
                $alreadyBilled = Invoice::withTrashed()
                    ->where('student_id', $student->id)
                    ->where('billing_month', $billingMonth)
                    ->exists();

                if ($alreadyBilled || !$student->program) {
                    continue;
                }

                $base = (float) $student->program->base_fee;
                $tuition = (float) $student->program->tuition_fee;

                Invoice::create([
                    'invoice_no' => Invoice::generateInvoiceNo($billingMonth),
                    'student_id' => $student->id,
                    'billing_month' => $billingMonth,
                    'issue_date' => $issueDate,
                    'due_date' => $dueDate,
                    'base_amount' => $base,
                    'tuition_amount' => $tuition,
                    'overtime_amount' => 0.00,
                    'total_amount' => $base + $tuition,
                    'status' => 'unpaid',
                    'notes' => 'Invois yuran bulanan dijana secara pukal mengikut pakej semasa.',
                ]);

                $createdCount++;
            }
        });

        if ($createdCount === 0) {
            return back()->with('error', __('ui.invoice_bulk_none', ['month' => $billingMonth]));
        }

        ActivityLog::record(
            'create',
            'invoices',
            "Menjana {$createdCount} invois pukal bagi kitaran {$billingMonth}."
        );

        return redirect()->route('invoices.index', ['billing_month' => $billingMonth])
            ->with('success', __('ui.invoice_bulk_generated', [
                'count' => $createdCount,
                'month' => $billingMonth,
            ]));
    }

    public function update(UpdateInvoiceRequest $request, Invoice $invoice): RedirectResponse
    {
        $data = $request->validated();

        $base = (float) $data['base_amount'];
        $tuition = (float) $data['tuition_amount'];
        $overtime = (float) ($data['overtime_amount'] ?? 0);

        $invoice->update([
            'due_date' => $data['due_date'],
            'base_amount' => $base,
            'tuition_amount' => $tuition,
            'overtime_amount' => $overtime,
            'total_amount' => $base + $tuition + $overtime,
            'status' => $data['status'],
            'notes' => $data['notes'] ?? null,
        ]);

        ActivityLog::record(
            'update',
            'invoices',
            "Mengemas kini butiran invois {$invoice->invoice_no} (Jumlah baharu: RM " . number_format((float) $invoice->total_amount, 2) . ').',
            $invoice->id
        );

        return back()->with('success', __('ui.invoice_updated'));
    }

    public function destroy(Invoice $invoice): RedirectResponse
    {
        $invoiceNo = $invoice->invoice_no;
        $id = $invoice->id;

        $invoice->delete();

        ActivityLog::record(
            'soft_delete',
            'invoices',
            "Mengarkibkan rekod invois (Soft Delete): {$invoiceNo}.",
            $id
        );

        return redirect()->route('invoices.index')
            ->with('success', __('ui.invoice_archived'));
    }

    public function restore(int $id): RedirectResponse
    {
        $invoice = Invoice::onlyTrashed()->findOrFail($id);
        $invoice->restore();

        ActivityLog::record(
            'restore',
            'invoices',
            "Memulihkan semula invois daripada arkib: {$invoice->invoice_no}.",
            $invoice->id
        );

        return redirect()->route('invoices.index', ['archived' => 1])
            ->with('success', __('ui.invoice_restored'));
    }
}
