<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'program_id',
        'student_code',
        'full_name',
        'ic_number',
        'school_name',
        'registered_date',
        'support_doc_path',
        'status',
    ];

    protected $casts = [
        'registered_date' => 'date',
    ];

    public function guardian(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public static function generateStudentCode(): string
    {
        $year = now()->format('Y');
        $prefix = "CIM-{$year}-";

        $codes = static::withTrashed()
            ->where('student_code', 'like', $prefix . '%')
            ->pluck('student_code');

        $maxSeq = 0;
        foreach ($codes as $code) {
            $parts = explode('-', $code);
            $maxSeq = max($maxSeq, (int) end($parts));
        }
        $next = $maxSeq + 1;

        return $prefix . str_pad((string) $next, 3, '0', STR_PAD_LEFT);
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? null, function (Builder $q, string $search) {
                $q->where(function (Builder $sub) use ($search) {
                    $sub->where('full_name', 'like', "%{$search}%")
                        ->orWhere('student_code', 'like', "%{$search}%")
                        ->orWhere('ic_number', 'like', "%{$search}%")
                        ->orWhere('school_name', 'like', "%{$search}%")
                        ->orWhereHas('guardian', fn (Builder $g) => $g->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($filters['program_id'] ?? null, fn (Builder $q, $programId) => $q->where('program_id', $programId))
            ->when($filters['user_id'] ?? null, fn (Builder $q, $userId) => $q->where('user_id', $userId))
            ->when($filters['status'] ?? null, fn (Builder $q, string $status) => $q->where('status', $status))
            ->when($filters['from_date'] ?? null, fn (Builder $q, string $from) => $q->whereDate('registered_date', '>=', $from))
            ->when($filters['to_date'] ?? null, fn (Builder $q, string $to) => $q->whereDate('registered_date', '<=', $to));
    }
}
