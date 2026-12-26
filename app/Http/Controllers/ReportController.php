<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Invoice;
use App\Models\Program;
use App\Models\Student;
use App\Services\QrCodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $report = $this->buildFinancialReportData($request);

        return view('reports.index', $report);
    }

    public function exportPdf(Request $request): Response
    {
        $report = $this->buildFinancialReportData($request);

        $qrPayload = implode("\n", [
            'CELIK ILMU FINTRACK - LAPORAN KEWANGAN RASMI',
            'Tahun Kewangan: ' . $report['selectedYear'],
            'Skop Bulan: ' . ($report['selectedMonth'] ?: '12 Bulan Penuh'),
            'Kutipan Yuran: RM ' . number_format($report['totals']['collected_revenue'], 2),
            'Jumlah Belanja: RM ' . number_format($report['totals']['operating_expenses'], 2),
            'Lebihan Bersih: RM ' . number_format($report['totals']['net_surplus'], 2),
            'Dijana Pada: ' . now()->format('d/m/Y H:i'),
        ]);

        $report['qrCode'] = QrCodeService::generate($qrPayload);
        $report['generatedAt'] = now();
        $report['generatedBy'] = $request->user();

        try {
            ActivityLog::record(
                'export_pdf',
                'reports',
                "Mengeksport Laporan Kewangan PDF bagi tahun {$report['selectedYear']}" . ($report['selectedMonth'] ? " ({$report['selectedMonth']})" : ' (12 bulan)') . '.'
            );
        } catch (\Throwable $e) {
            Log::warning('Audit log export_pdf skipped: ' . $e->getMessage());
        }

        $pdf = Pdf::loadView('pdf.financial-report', $report)->setPaper('a4', 'portrait');

        $suffix = $report['selectedMonth'] ?: $report['selectedYear'];
        $filename = "Laporan-Kewangan-CelikIlmu-{$suffix}.pdf";

        return $request->boolean('preview')
            ? $pdf->stream($filename)
            : $pdf->download($filename);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $type = $request->input('type', 'pnl');
        $report = $this->buildFinancialReportData($request);
        $year = $report['selectedYear'];
        $month = $report['selectedMonth'];

        try {
            ActivityLog::record(
                'export_csv',
                'reports',
                "Mengeksport fail CSV ({$type}) bagi tempoh " . ($month ?: $year) . '.'
            );
        } catch (\Throwable $e) {
            Log::warning('Audit log export_csv skipped: ' . $e->getMessage());
        }

        $suffix = $month ?: $year;
        $filename = "CelikIlmu-FinTrack-{$type}-{$suffix}.csv";

        return response()->streamDownload(function () use ($type, $report, $year, $month) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            if ($type === 'invoices') {
                fputcsv($handle, [
                    'No. Invois',
                    'Bulan Pengebilan',
                    'Kod Murid',
                    'Nama Murid',
                    'Penjaga',
                    'Pakej Program',
                    'Yuran Asas (RM)',
                    'Yuran Tuisyen (RM)',
                    'Caj Overtime (RM)',
                    'Jumlah Bil (RM)',
                    'Status',
                    'No. Resit Rasmi',
                ]);

                Invoice::with(['student.guardian', 'student.program', 'approvedPayment'])
                    ->when($month, fn ($q) => $q->where('billing_month', $month), fn ($q) => $q->where('billing_month', 'like', "{$year}-%"))
                    ->when($report['selectedProgramId'], function ($q, $progId) {
                        $q->whereHas('student', fn ($s) => $s->where('program_id', $progId));
                    })
                    ->orderBy('billing_month')
                    ->orderBy('invoice_no')
                    ->chunk(200, function ($rows) use ($handle) {
                        foreach ($rows as $inv) {
                            fputcsv($handle, [
                                $inv->invoice_no,
                                $inv->billing_month,
                                $inv->student?->student_code ?? '-',
                                $inv->student?->full_name ?? '-',
                                $inv->student?->guardian?->name ?? '-',
                                $inv->student?->program?->code ?? '-',
                                number_format((float) $inv->base_amount, 2, '.', ''),
                                number_format((float) $inv->tuition_amount, 2, '.', ''),
                                number_format((float) $inv->overtime_amount, 2, '.', ''),
                                number_format((float) $inv->total_amount, 2, '.', ''),
                                strtoupper($inv->status),
                                $inv->approvedPayment?->receipt_no ?? '-',
                            ]);
                        }
                    });
            } elseif ($type === 'expenses') {
                fputcsv($handle, [
                    'No. Rujukan',
                    'Tarikh Perbelanjaan',
                    'Bulan',
                    'Kategori',
                    'Vendor / Pembekal',
                    'Jumlah (RM)',
                    'Status Bayaran',
                    'Direkod Oleh',
                    'Catatan',
                ]);

                Expense::with(['category', 'recorder'])
                    ->when($month, fn ($q) => $q->where('billing_month', $month), fn ($q) => $q->where('billing_month', 'like', "{$year}-%"))
                    ->orderBy('expense_date')
                    ->chunk(200, function ($rows) use ($handle) {
                        foreach ($rows as $exp) {
                            fputcsv($handle, [
                                $exp->ref_no,
                                $exp->expense_date?->format('Y-m-d'),
                                $exp->billing_month,
                                $exp->category?->name ?? '-',
                                $exp->vendor_name,
                                number_format((float) $exp->amount, 2, '.', ''),
                                strtoupper($exp->status),
                                $exp->recorder?->name ?? '-',
                                $exp->notes ?? '',
                            ]);
                        }
                    });
            } else {
                fputcsv($handle, [
                    'Bulan',
                    'Bil. Invois',
                    'Jumlah Dibilkan (RM)',
                    'Kutipan Yuran Sah (RM)',
                    'Tunggakan Belum Selesai (RM)',
                    'Perbelanjaan Operasi (RM)',
                    'Lebihan / Untung Bersih (RM)',
                    'Kadar Kutipan (%)',
                ]);

                foreach ($report['monthlyPnl'] as $row) {
                    fputcsv($handle, [
                        $row['label'] . ' ' . $year,
                        $row['invoices_count'],
                        number_format($row['total_billed'], 2, '.', ''),
                        number_format($row['collected_revenue'], 2, '.', ''),
                        number_format($row['outstanding_amount'], 2, '.', ''),
                        number_format($row['operating_expenses'], 2, '.', ''),
                        number_format($row['net_surplus'], 2, '.', ''),
                        number_format($row['collection_rate'], 1, '.', ''),
                    ]);
                }

                fputcsv($handle, []);
                fputcsv($handle, [
                    'JUMLAH KESELURUHAN',
                    $report['totals']['invoices_count'],
                    number_format($report['totals']['total_billed'], 2, '.', ''),
                    number_format($report['totals']['collected_revenue'], 2, '.', ''),
                    number_format($report['totals']['outstanding_amount'], 2, '.', ''),
                    number_format($report['totals']['operating_expenses'], 2, '.', ''),
                    number_format($report['totals']['net_surplus'], 2, '.', ''),
                    number_format($report['totals']['collection_rate'], 1, '.', ''),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function buildFinancialReportData(Request $request): array
    {
        $currentYear = now()->format('Y');
        $rawMonths = Invoice::query()->pluck('billing_month')->filter()->toArray();
        $expMonths = Expense::query()->pluck('billing_month')->filter()->toArray();

        $years = collect(array_merge($rawMonths, $expMonths))
            ->map(fn ($m) => substr((string) $m, 0, 4))
            ->filter(fn ($y) => preg_match('/^\d{4}$/', $y))
            ->push($currentYear)
            ->unique()
            ->sortDesc()
            ->values();

        $selectedYear = (string) $request->input('year', $currentYear);
        if (!preg_match('/^\d{4}$/', $selectedYear)) {
            $selectedYear = $currentYear;
        }

        $selectedMonth = $request->input('month');
        if ($selectedMonth && !preg_match('/^\d{4}-\d{2}$/', $selectedMonth)) {
            $selectedMonth = null;
        }

        $selectedProgramId = $request->input('program_id') ? (int) $request->input('program_id') : null;

        // Ambil rekod invois tahun dipilih & agregat secara selamat
        $invoices = Invoice::query()
            ->with('student')
            ->where('billing_month', 'like', "{$selectedYear}-%")
            ->when($selectedProgramId, function ($q, $progId) {
                $q->whereHas('student', fn ($s) => $s->where('program_id', $progId));
            })
            ->get();

        $expenses = Expense::query()
            ->where('billing_month', 'like', "{$selectedYear}-%")
            ->get();

        $locale = app()->getLocale();
        $monthNames = $locale === 'en'
            ? [1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April', 5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August', 9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December']
            : [1 => 'Januari', 2 => 'Februari', 3 => 'Mac', 4 => 'April', 5 => 'Mei', 6 => 'Jun', 7 => 'Julai', 8 => 'Ogos', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Disember'];

        $monthlyPnl = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthKey = sprintf('%s-%02d', $selectedYear, $m);
            if ($selectedMonth && $selectedMonth !== $monthKey) {
                continue;
            }

            $mInvoices = $invoices->where('billing_month', $monthKey);
            $mExpenses = $expenses->where('billing_month', $monthKey);

            $billed = round((float) $mInvoices->sum('total_amount'), 2);
            $collected = round((float) $mInvoices->where('status', 'paid')->sum('total_amount'), 2);
            $outstanding = round((float) $mInvoices->whereIn('status', ['unpaid', 'pending'])->sum('total_amount'), 2);
            $expTotal = round((float) $mExpenses->sum('amount'), 2);
            $rate = $billed > 0 ? round(($collected / $billed) * 100, 1) : 0.0;

            $monthlyPnl[] = [
                'billing_month' => $monthKey,
                'label' => $monthNames[$m],
                'invoices_count' => $mInvoices->count(),
                'total_billed' => $billed,
                'collected_revenue' => $collected,
                'outstanding_amount' => $outstanding,
                'operating_expenses' => $expTotal,
                'net_surplus' => round($collected - $expTotal, 2),
                'collection_rate' => $rate,
            ];
        }

        $totalBilled = array_sum(array_column($monthlyPnl, 'total_billed'));
        $totalCollected = array_sum(array_column($monthlyPnl, 'collected_revenue'));
        $totalOutstanding = array_sum(array_column($monthlyPnl, 'outstanding_amount'));
        $totalExpenses = array_sum(array_column($monthlyPnl, 'operating_expenses'));

        $totals = [
            'invoices_count' => array_sum(array_column($monthlyPnl, 'invoices_count')),
            'total_billed' => round($totalBilled, 2),
            'collected_revenue' => round($totalCollected, 2),
            'outstanding_amount' => round($totalOutstanding, 2),
            'operating_expenses' => round($totalExpenses, 2),
            'net_surplus' => round($totalCollected - $totalExpenses, 2),
            'collection_rate' => $totalBilled > 0 ? round(($totalCollected / $totalBilled) * 100, 1) : 0.0,
        ];

        // Prestasi kutipan mengikut pakej program
        $programs = Program::orderBy('name')->get();
        $allStudents = Student::query()->get();
        $scopedInvoices = $invoices->when($selectedMonth, fn ($c) => $c->where('billing_month', $selectedMonth));

        $programPerformance = $programs
            ->when($selectedProgramId, fn ($col) => $col->where('id', $selectedProgramId))
            ->map(function ($prog) use ($allStudents, $scopedInvoices) {
                $progStudents = $allStudents->where('program_id', $prog->id);
                $studentIds = $progStudents->pluck('id');
                $pInvoices = $scopedInvoices->whereIn('student_id', $studentIds);

                return (object) [
                    'id' => $prog->id,
                    'code' => $prog->code,
                    'name' => $prog->name,
                    'active_students' => $progStudents->where('status', 'active')->count(),
                    'invoices_count' => $pInvoices->count(),
                    'collected_amount' => (float) $pInvoices->where('status', 'paid')->sum('total_amount'),
                    'outstanding_amount' => (float) $pInvoices->whereIn('status', ['unpaid', 'pending'])->sum('total_amount'),
                ];
            })
            ->sortByDesc('collected_amount')
            ->values();

        // Analisis perbelanjaan mengikut kategori vs bajet
        $budgetMonthsFactor = $selectedMonth ? 1 : 12;
        $scopedExpenses = $expenses->when($selectedMonth, fn ($c) => $c->where('billing_month', $selectedMonth));

        $expenseBreakdown = ExpenseCategory::orderBy('name')
            ->get()
            ->map(function ($cat) use ($scopedExpenses, $budgetMonthsFactor) {
                $cExpenses = $scopedExpenses->where('expense_category_id', $cat->id);
                $allocatedBudget = round((float) $cat->monthly_budget * $budgetMonthsFactor, 2);
                $spent = round((float) $cExpenses->sum('amount'), 2);
                $utilization = $allocatedBudget > 0 ? round(($spent / $allocatedBudget) * 100, 1) : 0.0;

                return [
                    'name' => $cat->name,
                    'records_count' => $cExpenses->count(),
                    'allocated_budget' => $allocatedBudget,
                    'total_spent' => $spent,
                    'variance' => round($allocatedBudget - $spent, 2),
                    'utilization' => $utilization,
                ];
            })
            ->sortByDesc('total_spent')
            ->values();

        $outstandingInvoices = Invoice::with(['student.guardian', 'student.program'])
            ->when($selectedMonth, fn ($q) => $q->where('billing_month', $selectedMonth), fn ($q) => $q->where('billing_month', 'like', "{$selectedYear}-%"))
            ->when($selectedProgramId, function ($q, $progId) {
                $q->whereHas('student', fn ($s) => $s->where('program_id', $progId));
            })
            ->whereIn('status', ['unpaid', 'pending'])
            ->orderBy('due_date')
            ->limit(10)
            ->get();

        return [
            'availableYears' => $years,
            'selectedYear' => $selectedYear,
            'selectedMonth' => $selectedMonth,
            'selectedProgramId' => $selectedProgramId,
            'programs' => $programs,
            'monthlyPnl' => $monthlyPnl,
            'totals' => $totals,
            'programPerformance' => $programPerformance,
            'expenseBreakdown' => $expenseBreakdown,
            'outstandingInvoices' => $outstandingInvoices,
        ];
    }
}
