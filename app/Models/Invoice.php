<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'invoice_no',
        'student_id',
        'billing_month',
        'issue_date',
        'due_date',
        'base_amount',
        'tuition_amount',
        'overtime_amount',
        'total_amount',
        'status',
        'notes',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'due_date' => 'date',
        'base_amount' => 'decimal:2',
        'tuition_amount' => 'decimal:2',
        'overtime_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public const MALAY_MONTHS = [
        '01' => 'Januari',
        '02' => 'Februari',
        '03' => 'Mac',
        '04' => 'April',
        '05' => 'Mei',
        '06' => 'Jun',
        '07' => 'Julai',
        '08' => 'Ogos',
        '09' => 'September',
        '10' => 'Oktober',
        '11' => 'November',
        '12' => 'Disember',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class)->withTrashed();
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function approvedPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->where('approval_status', 'approved')->latestOfMany();
    }

    public static function monthNameBm(string $billingMonth): string
    {
        $parts = explode('-', $billingMonth);
        $monthNum = $parts[1] ?? now()->format('m');

        return self::MALAY_MONTHS[$monthNum] ?? 'Bulanan';
    }

    // Jana jujukan nombor invois ikut bulan, cth: Yuran/Disember/001
    public static function generateInvoiceNo(string $billingMonth): string
    {
        $monthLabel = self::monthNameBm($billingMonth);
        $prefix = "Yuran/{$monthLabel}/";

        $existing = static::withTrashed()
            ->where('invoice_no', 'like', $prefix . '%')
            ->pluck('invoice_no');

        $maxSeq = 0;
        foreach ($existing as $invNo) {
            $segments = explode('/', $invNo);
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
                    $sub->where('invoice_no', 'like', "%{$search}%")
                        ->orWhereHas('student', function (Builder $s) use ($search) {
                            $s->withTrashed()
                                ->where('full_name', 'like', "%{$search}%")
                                ->orWhere('student_code', 'like', "%{$search}%");
                        });
                });
            })
            ->when($filters['billing_month'] ?? null, fn (Builder $q, string $month) => $q->where('billing_month', $month))
            ->when($filters['status'] ?? null, fn (Builder $q, string $status) => $q->where('status', $status))
            ->when($filters['program_id'] ?? null, function (Builder $q, $programId) {
                $q->whereHas('student', fn (Builder $s) => $s->where('program_id', $programId));
            })
            ->when($filters['from_date'] ?? null, fn (Builder $q, string $from) => $q->whereDate('issue_date', '>=', $from))
            ->when($filters['to_date'] ?? null, fn (Builder $q, string $to) => $q->whereDate('issue_date', '<=', $to));
    }
}
