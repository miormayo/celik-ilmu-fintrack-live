<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'label' => '',
    'value' => '',
    'subtext' => null,
    'tone' => 'navy',
    'liveKey' => null,
]));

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

foreach (array_filter(([
    'label' => '',
    'value' => '',
    'subtext' => null,
    'tone' => 'navy',
    'liveKey' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $styles = match($tone) {
        'emerald' => [
            'border' => 'border-l-4 border-l-emerald-600',
            'badge'  => 'bg-emerald-50 text-emerald-700',
            'value'  => 'text-emerald-700',
        ],
        'amber' => [
            'border' => 'border-l-4 border-l-amber-500',
            'badge'  => 'bg-amber-50 text-amber-700',
            'value'  => 'text-amber-700',
        ],
        'rose' => [
            'border' => 'border-l-4 border-l-rose-600',
            'badge'  => 'bg-rose-50 text-rose-700',
            'value'  => 'text-rose-700',
        ],
        default => [
            'border' => 'border-l-4 border-l-blue-800',
            'badge'  => 'bg-blue-50 text-blue-800',
            'value'  => 'text-slate-900',
        ],
    };
?>

<div class="bg-white rounded-xl border border-slate-200/90 shadow-sm p-4 sm:p-5 <?php echo e($styles['border']); ?>">
    <div class="flex items-start justify-between gap-2">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500"><?php echo e($label); ?></p>
        <?php if(isset($icon)): ?>
            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg <?php echo e($styles['badge']); ?>">
                <?php echo e($icon); ?>

            </span>
        <?php endif; ?>
    </div>
    <p <?php if($liveKey): ?> data-live-kpi="<?php echo e($liveKey); ?>" <?php endif; ?> class="mt-2 text-xl sm:text-2xl font-bold tracking-tight <?php echo e($styles['value']); ?>">
        <?php echo e($value); ?>

    </p>
    <?php if($subtext): ?>
        <p class="mt-1 text-xs text-slate-500"><?php echo e($subtext); ?></p>
    <?php endif; ?>
</div>
<?php /**PATH C:\laragon\www\celik-ilmu-fintrack\resources\views/components/stat-card.blade.php ENDPATH**/ ?>