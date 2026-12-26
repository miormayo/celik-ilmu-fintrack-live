<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['status' => 'unpaid']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['status' => 'unpaid']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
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
?>

<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border <?php echo e($classes); ?>">
    <?php echo e($label); ?>

</span>
<?php /**PATH C:\laragon\www\celik-ilmu-fintrack\resources\views/components/status-badge.blade.php ENDPATH**/ ?>