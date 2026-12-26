<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Expense extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'expense_category_id',
        'recorded_by',
        'ref_no',
        'vendor_name',
        'expense_date',
        'billing_month',
        'amount',
        'status',
        'receipt_image_path',
        'notes',
    ];

    protected $casts = [
        'expense_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ExpenseCategory::class, 'expense_category_id');
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public static function generateRefNo(string $billingMonth): string
    {
        $monthLabel = Invoice::monthNameBm($billingMonth);
        $prefix = "Belanja/{$monthLabel}/";

        $existing = static::withTrashed()
            ->where('ref_no', 'like', $prefix . '%')
            ->pluck('ref_no');

        $maxSeq = 0;
        foreach ($existing as $ref) {
            $segments = explode('/', $ref);
            $maxSeq = max($maxSeq, (int) end($segments));
        }
        $next = $maxSeq + 1;

        return $prefix . str_pad((string) $next, 3, '0', STR_PAD_LEFT);
    }

    // Tapisan berbilang parameter serentak (kata kunci, kategori, bulan, status & julat tarikh)
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? null, function (Builder $q, string $search) {
                $q->where(function (Builder $sub) use ($search) {
                    $sub->where('ref_no', 'like', "%{$search}%")
                        ->orWhere('vendor_name', 'like', "%{$search}%")
                        ->orWhere('notes', 'like', "%{$search}%");
                });
            })
            ->when($filters['expense_category_id'] ?? null, fn (Builder $q, $catId) => $q->where('expense_category_id', $catId))
            ->when($filters['billing_month'] ?? null, fn (Builder $q, string $month) => $q->where('billing_month', $month))
            ->when($filters['status'] ?? null, fn (Builder $q, string $status) => $q->where('status', $status))
            ->when($filters['from_date'] ?? null, fn (Builder $q, string $from) => $q->whereDate('expense_date', '>=', $from))
            ->when($filters['to_date'] ?? null, fn (Builder $q, string $to) => $q->whereDate('expense_date', '<=', $to));
    }
}
