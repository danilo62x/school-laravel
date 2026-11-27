@props([
    'titleKey' => null,
    'title' => null,
    'valueExpr' => null, // Alpine expression
    'value' => null,
    'icon' => 'chart',
    'accent' => 'brand', // brand | success | warning | error | info
    'trend' => null,     // up | down
    'trendValue' => null,
])
@php
    $accentMap = [
        'brand' => 'bg-brand-50 text-brand-500 dark:bg-brand-500/15',
        'success' => 'bg-success-50 text-success-600 dark:bg-success-500/15',
        'warning' => 'bg-warning-50 text-warning-600 dark:bg-warning-500/15',
        'error' => 'bg-error-50 text-error-600 dark:bg-error-500/15',
        'info' => 'bg-blue-light-50 text-blue-light-600 dark:bg-blue-light-500/15',
    ];
    $accentCls = $accentMap[$accent] ?? $accentMap['brand'];
@endphp
<div class="surface-card rounded-2xl border p-5">
    <div class="flex items-center justify-between">
        <span class="flex h-12 w-12 items-center justify-center rounded-xl {{ $accentCls }}">
            <x-icon name="{{ $icon }}" :size="24" />
        </span>
        @if ($trend)
            <span class="inline-flex items-center gap-1 text-xs font-medium {{ $trend === 'up' ? 'text-success-600' : 'text-error-600' }}">
                <x-icon name="{{ $trend === 'up' ? 'arrow-up' : 'arrow-down' }}" :size="14" /> {{ $trendValue }}
            </span>
        @endif
    </div>
    <p class="mt-4 text-2xl font-bold text-heading" @if ($valueExpr) x-text="{{ $valueExpr }}" @endif>@unless($valueExpr){{ $value }}@endunless</p>
    <p class="mt-1 text-sm text-muted" @if ($titleKey) x-text="$t('{{ $titleKey }}')" @endif>@unless($titleKey){{ $title }}@endunless</p>
</div>
