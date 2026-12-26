<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnalyticsApiController extends Controller
{
    public function summary(Request $request): JsonResponse
    {
        $user = $request->user();
        $currentMonth = now()->format('Y-m');
        $selectedMonth = $request->input('month', $currentMonth);

        if (!preg_match('/^\d{4}-\d{2}$/', $selectedMonth)) {
            $selectedMonth = $currentMonth;
        }

        $year = $request->input('year', substr($selectedMonth, 0, 4));
        if (!preg_match('/^\d{4}$/', (string) $year)) {
            $year = now()->format('Y');
        }

        $locale = app()->getLocale();
        $labels = $locale === 'en'
            ? ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']
            : ['Jan', 'Feb', 'Mac', 'Apr', 'Mei', 'Jun', 'Jul', 'Ogo', 'Sep', 'Okt', 'Nov', 'Dis'];

        if ($user->isAdmin()) {
            return $this->adminAnalytics($year, $selectedMonth, $labels);
        }

        return $this->parentAnalytics($user->id, $year, $selectedMonth, $labels);
    }

    public function livePulse(Request $request): JsonResponse
    {
        $user = $request->user();
        $currentMonth = now()->format('Y-m');
        $selectedMonth = $request->input('month', $currentMonth);

        if (!preg_match('/^\d{4}-\d{2}$/', $selectedMonth)) {
            $selectedMonth = $currentMonth;
        }

        if ($user->isAdmin()) {
            $collected = (float) Invoice::where('billing_month', $selectedMonth)
                ->where('status', 'paid')
                ->sum('total_amount');

            $outstanding = (float) Invoice::where('billing_month', $selectedMonth)
                ->whereIn('status', ['unpaid', 'pending'])
                ->sum('total_amount');

            $expenses = (float) Expense::where('billing_month', $selectedMonth)
                ->sum('amount');

            return response()->json([
                'role' => 'admin',
                'server_time_iso' => now()->toIso8601String(),
                'server_time_formatted' => now()->format('d M Y, h:i:s A'),
                'current_billing_month' => $currentMonth,
                'selected_month' => $selectedMonth,
                'pending_verifications' => Payment::where('approval_status', 'pending')->count(),
                'overdue_invoices' => Invoice::where('status', 'unpaid')
                    ->whereDate('due_date', '<', today())
                    ->count(),
                'kpis' => [
                    'active_students' => Student::where('status', 'active')->count(),
                    'month_collected' => round($collected, 2),
                    'month_outstanding' => round($outstanding, 2),
                    'month_expenses' => round($expenses, 2),
                    'net_balance' => round($collected - $expenses, 2),
                ],
            ]);
        }

        $studentIds = $user->students()->pluck('id');

        return response()->json([
            'role' => 'parent',
            'server_time_iso' => now()->toIso8601String(),
            'server_time_formatted' => now()->format('d M Y, h:i:s A'),
            'current_billing_month' => $currentMonth,
            'selected_month' => $selectedMonth,
            'kpis' => [
                'children_count' => $studentIds->count(),
                'unpaid_count' => Invoice::whereIn('student_id', $studentIds)->where('status', 'unpaid')->count(),
                'pending_count' => Invoice::whereIn('student_id', $studentIds)->where('status', 'pending')->count(),
                'total_due' => round((float) Invoice::whereIn('student_id', $studentIds)
                    ->where('status', 'unpaid')
                    ->sum('total_amount'), 2),
            ],
        ]);
    }

    private function adminAnalytics(string $year, string $selectedMonth, array $labels): JsonResponse
    {
        // 1. Agregasi kutipan yuran bulanan (SQL GROUP BY)
        $revenueByMonth = Invoice::query()
            ->where('billing_month', 'like', "{$year}-%")
            ->where('status', 'paid')
            ->selectRaw('billing_month, COALESCE(SUM(total_amount), 0) as total_collected')
            ->groupBy('billing_month')
            ->pluck('total_collected', 'billing_month');

        // 2. Agregasi perbelanjaan operasi bulanan (SQL GROUP BY)
        $expenseByMonth = Expense::query()
            ->where('billing_month', 'like', "{$year}-%")
            ->selectRaw('billing_month, COALESCE(SUM(amount), 0) as total_spent')
            ->groupBy('billing_month')
            ->pluck('total_spent', 'billing_month');

        // 3. Trend utiliti TNB & Air 12 bulan
        $utilityRows = Expense::query()
            ->join('expense_categories', 'expenses.expense_category_id', '=', 'expense_categories.id')
            ->where('expenses.billing_month', 'like', "{$year}-%")
            ->whereIn('expense_categories.slug', ['bil-elektrik-tnb', 'bil-air-utiliti'])
            ->selectRaw('expenses.billing_month, expense_categories.slug, COALESCE(SUM(expenses.amount), 0) as total_amount')
            ->groupBy('expenses.billing_month', 'expense_categories.slug')
            ->get();

        $utilityMap = [];
        foreach ($utilityRows as $row) {
            $utilityMap[$row->slug][$row->billing_month] = (float) $row->total_amount;
        }

        $revenueSeries = [];
        $expenseSeries = [];
        $netSeries = [];
        $tnbSeries = [];
        $waterSeries = [];

        for ($m = 1; $m <= 12; $m++) {
            $key = sprintf('%s-%02d', $year, $m);
            $rev = round((float) ($revenueByMonth[$key] ?? 0), 2);
            $exp = round((float) ($expenseByMonth[$key] ?? 0), 2);

            $revenueSeries[] = $rev;
            $expenseSeries[] = $exp;
            $netSeries[] = round($rev - $exp, 2);
            $tnbSeries[] = round((float) ($utilityMap['bil-elektrik-tnb'][$key] ?? 0), 2);
            $waterSeries[] = round((float) ($utilityMap['bil-air-utiliti'][$key] ?? 0), 2);
        }

        // 4. Pecahan kategori perbelanjaan bulan dipilih
        $categoryBreakdown = ExpenseCategory::query()
            ->leftJoin('expenses', function ($join) use ($selectedMonth) {
                $join->on('expense_categories.id', '=', 'expenses.expense_category_id')
                    ->whereNull('expenses.deleted_at')
                    ->where('expenses.billing_month', '=', $selectedMonth);
            })
            ->selectRaw('expense_categories.id, expense_categories.name, expense_categories.monthly_budget, COALESCE(SUM(expenses.amount), 0) as actual_spent')
            ->groupBy('expense_categories.id', 'expense_categories.name', 'expense_categories.monthly_budget')
            ->orderByDesc('actual_spent')
            ->get()
            ->map(fn ($cat) => [
                'name' => $cat->name,
                'budget' => round((float) $cat->monthly_budget, 2),
                'spent' => round((float) $cat->actual_spent, 2),
            ]);

        // 5. Taburan status invois bulan dipilih
        $statusRows = Invoice::query()
            ->where('billing_month', $selectedMonth)
            ->selectRaw('status, COUNT(id) as total_count, COALESCE(SUM(total_amount), 0) as total_amount')
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        $invoiceStatus = [];
        foreach (['paid', 'pending', 'unpaid'] as $st) {
            $invoiceStatus[$st] = [
                'count' => (int) ($statusRows[$st]->total_count ?? 0),
                'amount' => round((float) ($statusRows[$st]->total_amount ?? 0), 2),
            ];
        }

        return response()->json([
            'role' => 'admin',
            'year' => $year,
            'selected_month' => $selectedMonth,
            'server_time' => now()->format('d M Y, h:i:s A'),
            'labels' => $labels,
            'cashflow' => [
                'revenue' => $revenueSeries,
                'expenses' => $expenseSeries,
                'net' => $netSeries,
            ],
            'utilities' => [
                'tnb' => $tnbSeries,
                'water' => $waterSeries,
            ],
            'expense_categories' => $categoryBreakdown,
            'invoice_status' => $invoiceStatus,
        ]);
    }

    private function parentAnalytics(int $userId, string $year, string $selectedMonth, array $labels): JsonResponse
    {
        $studentIds = Student::where('user_id', $userId)->pluck('id');

        $rows = Invoice::query()
            ->whereIn('student_id', $studentIds)
            ->where('billing_month', 'like', "{$year}-%")
            ->selectRaw('billing_month, status, COALESCE(SUM(total_amount), 0) as total_amount')
            ->groupBy('billing_month', 'status')
            ->get();

        $paidMap = [];
        $dueMap = [];
        foreach ($rows as $row) {
            if ($row->status === 'paid') {
                $paidMap[$row->billing_month] = (float) $row->total_amount;
            } else {
                $dueMap[$row->billing_month] = ($dueMap[$row->billing_month] ?? 0) + (float) $row->total_amount;
            }
        }

        $paidSeries = [];
        $dueSeries = [];
        for ($m = 1; $m <= 12; $m++) {
            $key = sprintf('%s-%02d', $year, $m);
            $paidSeries[] = round((float) ($paidMap[$key] ?? 0), 2);
            $dueSeries[] = round((float) ($dueMap[$key] ?? 0), 2);
        }

        $statusRows = Invoice::query()
            ->whereIn('student_id', $studentIds)
            ->selectRaw('status, COUNT(id) as total_count, COALESCE(SUM(total_amount), 0) as total_amount')
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        $invoiceStatus = [];
        foreach (['paid', 'pending', 'unpaid'] as $st) {
            $invoiceStatus[$st] = [
                'count' => (int) ($statusRows[$st]->total_count ?? 0),
                'amount' => round((float) ($statusRows[$st]->total_amount ?? 0), 2),
            ];
        }

        return response()->json([
            'role' => 'parent',
            'year' => $year,
            'selected_month' => $selectedMonth,
            'server_time' => now()->format('d M Y, h:i:s A'),
            'labels' => $labels,
            'family_payments' => [
                'paid' => $paidSeries,
                'outstanding' => $dueSeries,
            ],
            'invoice_status' => $invoiceStatus,
        ]);
    }
}
