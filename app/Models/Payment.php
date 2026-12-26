<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'receipt_no',
        'invoice_id',
        'submitted_by',
        'verified_by',
        'amount_paid',
        'payment_date',
        'payment_method',
        'proof_file_path',
        'approval_status',
        'remarks',
        'verified_at',
    ];

    protected $casts = [
        'amount_paid' => 'decimal:2',
        'payment_date' => 'date',
        'verified_at' => 'datetime',
    ];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class)->withTrashed();
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // Jana jujukan nombor resit rasmi ikut bulan, cth: Resit/Disember/001
    public static function generateReceiptNo(string $billingMonth): string
    {
        $monthLabel = Invoice::monthNameBm($billingMonth);
        $prefix = "Resit/{$monthLabel}/";

        $existing = static::where('receipt_no', 'like', $prefix . '%')
            ->pluck('receipt_no');

        $maxSeq = 0;
        foreach ($existing as $recNo) {
            $segments = explode('/', $recNo);
            $maxSeq = max($maxSeq, (int) end($segments));
        }
        $next = $maxSeq + 1;

        return $prefix . str_pad((string) $next, 3, '0', STR_PAD_LEFT);
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? null, function (Builder $q, string $search) {
                $q->where(function (Builder $sub) use ($search) {
                    $sub->where('receipt_no', 'like', "%{$search}%")
                        ->orWhereHas('invoice', fn (Builder $inv) => $inv->where('invoice_no', 'like', "%{$search}%"))
                        ->orWhereHas('submitter', fn (Builder $u) => $u->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($filters['approval_status'] ?? null, fn (Builder $q, string $status) => $q->where('approval_status', $status))
            ->when($filters['payment_method'] ?? null, fn (Builder $q, string $method) => $q->where('payment_method', $method))
            ->when($filters['from_date'] ?? null, fn (Builder $q, string $from) => $q->whereDate('payment_date', '>=', $from))
            ->when($filters['to_date'] ?? null, fn (Builder $q, string $to) => $q->whereDate('payment_date', '<=', $to));
    }
}
