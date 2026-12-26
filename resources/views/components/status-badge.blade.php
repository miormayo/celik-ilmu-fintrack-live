@props(['status' => 'unpaid'])

@php
    $normalized = strtolower((string) $status);
    $isEn = app()->getLocale() === 'en';

    [$classes, $label] = match($normalized) {
        'paid', 'approved', 'active', '1' => [
            'bg-emerald-100 text-emerald-800 border-emerald-200',
            match($normalized) {
                'paid' => $isEn ? 'Paid' : 'Lunas',
                'approved' => $isEn ? 'Approved' : 'Diluluskan',
                default => $isEn ? 'Active' : 'Aktif',
            }
        ],
        'pending' => [
            'bg-amber-100 text-amber-800 border-amber-200',
            $isEn ? 'Pending Review' : 'Menunggu Semakan'
        ],
        'unpaid' => [
            'bg-rose-100 text-rose-800 border-rose-200',
            $isEn ? 'Unpaid' : 'Belum Bayar'
        ],
        'rejected' => [
            'bg-rose-100 text-rose-800 border-rose-200',
            $isEn ? 'Rejected' : 'Ditolak'
        ],
        'disabled', 'inactive', '0' => [
            'bg-slate-200 text-slate-700 border-slate-300',
            $normalized === 'disabled'
                ? ($isEn ? 'Disabled' : 'Dinyahaktif')
                : ($isEn ? 'Inactive' : 'Tidak Aktif')
        ],
        default => [
            'bg-blue-100 text-blue-800 border-blue-200',
            strtoupper($normalized)
        ],
    };
@endphp

<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $classes }}">
    {{ $label }}
</span>
