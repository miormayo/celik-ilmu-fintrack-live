<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExpenseRequest;
use App\Http\Requests\UpdateExpenseRequest;
use App\Models\ActivityLog;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only([
            'search',
            'expense_category_id',
            'billing_month',
            'status',
            'from_date',
            'to_date',
        ]);

        $showArchived = $request->boolean('archived');
        $currentMonth = now()->format('Y-m');

        $expenseMonths = Expense::withTrashed()
            ->select('billing_month')
            ->distinct()
            ->pluck('billing_month')
            ->filter()
            ->toArray();

        $availableMonths = collect(array_merge($expenseMonths, [$currentMonth]))
            ->unique()
            ->sortDesc()
            ->values();

        $activeMonthForBudget = !empty($filters['billing_month'])
            ? $filters['billing_month']
            : $currentMonth;

        $listQuery = $showArchived
            ? Expense::onlyTrashed()->with(['category', 'recorder'])
            : Expense::query()->with(['category', 'recorder']);

        $expenses = $listQuery
            ->filter($filters)
            ->orderByDesc('expense_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $activeFiltered = Expense::query()->filter($filters);
        $summary = [
            'total_amount' => (float) (clone $activeFiltered)->sum('amount'),
            'paid_amount' => (float) (clone $activeFiltered)->where('status', 'paid')->sum('amount'),
            'unpaid_amount' => (float) (clone $activeFiltered)->where('status', 'unpaid')->sum('amount'),
            'records_count' => (clone $activeFiltered)->count(),
            'archived_count' => Expense::onlyTrashed()->count(),
        ];

        $monthSpentMap = Expense::query()
            ->where('billing_month', $activeMonthForBudget)
            ->selectRaw('expense_category_id, COALESCE(SUM(amount), 0) as total_spent')
            ->groupBy('expense_category_id')
            ->pluck('total_spent', 'expense_category_id');

        $activeCountMap = Expense::query()
            ->selectRaw('expense_category_id, COUNT(id) as total_count')
            ->groupBy('expense_category_id')
            ->pluck('total_count', 'expense_category_id');

        $categories = ExpenseCategory::orderBy('name')
            ->get()
            ->map(function (ExpenseCategory $cat) use ($monthSpentMap, $activeCountMap) {
                $cat->month_spent = round((float) ($monthSpentMap[$cat->id] ?? 0), 2);
                $cat->active_expenses_count = (int) ($activeCountMap[$cat->id] ?? 0);

                return $cat;
            });

        return view('expenses.index', compact(
            'expenses',
            'filters',
            'showArchived',
            'summary',
            'currentMonth',
            'availableMonths',
            'activeMonthForBudget',
            'categories'
        ));
    }

    public function store(StoreExpenseRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $billingMonth = Carbon::parse($data['expense_date'])->format('Y-m');

        $receiptPath = null;
        if ($request->hasFile('receipt_image')) {
            $receiptPath = $request->file('receipt_image')->store('expenses', 'public');
        }

        $expense = Expense::create([
            'expense_category_id' => $data['expense_category_id'],
            'recorded_by' => $request->user()->id,
            'ref_no' => Expense::generateRefNo($billingMonth),
            'vendor_name' => $data['vendor_name'],
            'expense_date' => $data['expense_date'],
            'billing_month' => $billingMonth,
            'amount' => $data['amount'],
            'status' => $data['status'],
            'receipt_image_path' => $receiptPath,
            'notes' => $data['notes'] ?? null,
        ]);

        $this->safeAudit(
            'create',
            'expenses',
            "Merekod baucar perbelanjaan {$expense->ref_no} ({$expense->vendor_name}) berjumlah RM " . number_format((float) $expense->amount, 2) . '.'
        );

        return redirect()
            ->route('expenses.index')
            ->with('success', __('ui.expense_created'));
    }

    public function update(UpdateExpenseRequest $request, Expense $expense): RedirectResponse
    {
        $data = $request->validated();
        $billingMonth = Carbon::parse($data['expense_date'])->format('Y-m');

        $receiptPath = $expense->receipt_image_path;
        if ($request->hasFile('receipt_image')) {
            if ($receiptPath) {
                Storage::disk('public')->delete($receiptPath);
            }
            $receiptPath = $request->file('receipt_image')->store('expenses', 'public');
        }

        $expense->update([
            'expense_category_id' => $data['expense_category_id'],
            'vendor_name' => $data['vendor_name'],
            'expense_date' => $data['expense_date'],
            'billing_month' => $billingMonth,
            'amount' => $data['amount'],
            'status' => $data['status'],
            'receipt_image_path' => $receiptPath,
            'notes' => $data['notes'] ?? null,
        ]);

        $this->safeAudit(
            'update',
            'expenses',
            "Mengemas kini baucar perbelanjaan {$expense->ref_no} ({$expense->vendor_name})."
        );

        return back()->with('success', __('ui.expense_updated'));
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        $refNo = $expense->ref_no;
        $expense->delete();

        $this->safeAudit(
            'archive',
            'expenses',
            "Mengarkibkan rekod perbelanjaan {$refNo} (Soft Delete)."
        );

        return back()->with('success', __('ui.expense_archived'));
    }

    public function restore(int $id): RedirectResponse
    {
        $expense = Expense::onlyTrashed()->findOrFail($id);
        $expense->restore();

        $this->safeAudit(
            'restore',
            'expenses',
            "Memulihkan semula rekod perbelanjaan {$expense->ref_no} daripada arkib."
        );

        return redirect()
            ->route('expenses.index', ['archived' => 1])
            ->with('success', __('ui.expense_restored'));
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'monthly_budget' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $baseSlug = Str::slug($validated['name']) ?: 'kategori-kos';
        $slug = $baseSlug;
        $counter = 2;
        while (ExpenseCategory::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $category = ExpenseCategory::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'monthly_budget' => $validated['monthly_budget'],
            'description' => $validated['description'] ?? null,
        ]);

        $this->safeAudit(
            'create_category',
            'expenses',
            "Menambah kotak kategori bajet baharu: {$category->name} (RM " . number_format((float) $category->monthly_budget, 2) . ")."
        );

        return back()->with('success', __('ui.category_created'));
    }

    public function updateCategory(Request $request, ExpenseCategory $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'monthly_budget' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $category->update([
            'name' => $validated['name'],
            'monthly_budget' => $validated['monthly_budget'],
            'description' => $validated['description'] ?? null,
        ]);

        $this->safeAudit(
            'update_category',
            'expenses',
            "Mengemas kini kotak kategori bajet: {$category->name} (RM " . number_format((float) $category->monthly_budget, 2) . ")."
        );

        return back()->with('success', __('ui.category_updated'));
    }

    public function destroyCategory(Request $request, ExpenseCategory $category): RedirectResponse
    {
        $validated = $request->validate([
            'expense_action' => ['nullable', 'in:reassign,delete_all'],
            'reassign_category_id' => ['nullable', 'integer', 'exists:expense_categories,id'],
        ]);

        $activeCount = Expense::where('expense_category_id', $category->id)->count();
        $action = $validated['expense_action'] ?? null;
        $targetCategoryId = isset($validated['reassign_category_id']) ? (int) $validated['reassign_category_id'] : null;

        if ($activeCount > 0) {
            if ($action === 'reassign') {
                if (!$targetCategoryId || $targetCategoryId === (int) $category->id) {
                    return back()->with('error', __('ui.category_reassign_invalid'));
                }
            } elseif ($action !== 'delete_all') {
                return back()->with('error', __('ui.category_in_use', [
                    'name' => $category->name,
                    'count' => $activeCount,
                ]));
            }
        }

        $categoryName = $category->name;

        DB::transaction(function () use ($category, $activeCount, $action, $targetCategoryId) {
            if ($activeCount > 0 && $action === 'reassign' && $targetCategoryId) {
                Expense::withTrashed()
                    ->where('expense_category_id', $category->id)
                    ->update(['expense_category_id' => $targetCategoryId]);
            } else {
                $linkedExpenses = Expense::withTrashed()
                    ->where('expense_category_id', $category->id)
                    ->get();

                foreach ($linkedExpenses as $exp) {
                    if ($exp->receipt_image_path) {
                        Storage::disk('public')->delete($exp->receipt_image_path);
                    }
                    $exp->forceDelete();
                }
            }

            $category->delete();
        });

        $this->safeAudit(
            'delete_category',
            'expenses',
            "Memadam kotak kategori bajet perbelanjaan: {$categoryName}."
        );

        return back()->with('success', __('ui.category_deleted', ['name' => $categoryName]));
    }

    private function safeAudit(string $action, string $module, string $description): void
    {
        try {
            ActivityLog::record($action, $module, $description);
        } catch (\Throwable $e) {
            Log::warning("Audit log ({$action}) skipped: " . $e->getMessage());
        }
    }
}
