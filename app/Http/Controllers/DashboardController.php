<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $currentSystemMonth = now()->format('Y-m');

        // Senarai bulan arkib + bulan semasa (auto-rollover pada setiap 1hb)
        $invoiceMonths = Invoice::query()->select('billing_month')->distinct()->pluck('billing_month')->toArray();
        $expenseMonths = Expense::query()->select('billing_month')->distinct()->pluck('billing_month')->toArray();
        $availableMonths = collect(array_merge($invoiceMonths, $expenseMonths, [$currentSystemMonth]))
            ->unique()
            ->sortDesc()
            ->values();

        $selectedMonth = $request->input('month', $currentSystemMonth);
        if (!preg_match('/^\d{4}-\d{2}$/', $selectedMonth)) {
            $selectedMonth = $currentSystemMonth;
        }
        $selectedYear = substr($selectedMonth, 0, 4);

        if ($user->isAdmin()) {
            $monthCollected = (float) Invoice::where('billing_month', $selectedMonth)
                ->where('status', 'paid')
                ->sum('total_amount');

            $monthOutstanding = (float) Invoice::where('billing_month', $selectedMonth)
                ->whereIn('status', ['unpaid', 'pending'])
                ->sum('total_amount');

            $monthExpenses = (float) Expense::where('billing_month', $selectedMonth)
                ->sum('amount');

            $kpis = [
                'active_students' => Student::where('status', 'active')->count(),
                'month_collected' => $monthCollected,
                'month_outstanding' => $monthOutstanding,
                'month_expenses' => $monthExpenses,
                'net_balance' => $monthCollected - $monthExpenses,
                'pending_verifications' => Payment::where('approval_status', 'pending')->count(),
                'overdue_invoices' => Invoice::where('status', 'unpaid')
                    ->whereDate('due_date', '<', today())
                    ->count(),
            ];

            $pendingPayments = Payment::with(['invoice.student', 'submitter'])
                ->where('approval_status', 'pending')
                ->latest()
                ->limit(6)
                ->get();

            $recentInvoices = Invoice::with(['student.program', 'student.guardian'])
                ->where('billing_month', $selectedMonth)
                ->whereIn('status', ['unpaid', 'pending'])
                ->orderBy('due_date')
                ->limit(6)
                ->get();

            $recentLogs = ActivityLog::with('user')
                ->latest()
                ->limit(6)
                ->get();

            return view('dashboard.index', compact(
                'user',
                'selectedMonth',
                'selectedYear',
                'availableMonths',
                'kpis',
                'pendingPayments',
                'recentInvoices',
                'recentLogs'
            ));
        }

        // Paparan khas Ibu Bapa / Penjaga (hanya data anak sendiri)
        $studentIds = $user->students()->pluck('id');

        $kpis = [
            'children_count' => $studentIds->count(),
            'unpaid_count' => Invoice::whereIn('student_id', $studentIds)->where('status', 'unpaid')->count(),
            'pending_count' => Invoice::whereIn('student_id', $studentIds)->where('status', 'pending')->count(),
            'total_due' => (float) Invoice::whereIn('student_id', $studentIds)
                ->where('status', 'unpaid')
                ->sum('total_amount'),
            'total_paid_year' => (float) Invoice::whereIn('student_id', $studentIds)
                ->where('billing_month', 'like', "{$selectedYear}-%")
                ->where('status', 'paid')
                ->sum('total_amount'),
        ];

        $pendingPayments = collect();
        $recentLogs = collect();
        $recentInvoices = Invoice::with(['student.program', 'latestPayment'])
            ->whereIn('student_id', $studentIds)
            ->latest('billing_month')
            ->limit(8)
            ->get();

        return view('dashboard.index', compact(
            'user',
            'selectedMonth',
            'selectedYear',
            'availableMonths',
            'kpis',
            'pendingPayments',
            'recentInvoices',
            'recentLogs'
        ));
    }
}
