@props([
    'label' => '',
    'value' => '',
    'subtext' => null,
    'tone' => 'navy',
    'liveKey' => null,
])

@php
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
@endphp

<div class="bg-white rounded-xl border border-slate-200/90 shadow-sm p-4 sm:p-5 {{ $styles['border'] }}">
    <div class="flex items-start justify-between gap-2">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $label }}</p>
        @if(isset($icon))
            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg {{ $styles['badge'] }}">
                {{ $icon }}
            </span>
        @endif
    </div>
    <p @if($liveKey) data-live-kpi="{{ $liveKey }}" @endif class="mt-2 text-xl sm:text-2xl font-bold tracking-tight {{ $styles['value'] }}">
        {{ $value }}
    </p>
    @if($subtext)
        <p class="mt-1 text-xs text-slate-500">{{ $subtext }}</p>
    @endif
</div>
