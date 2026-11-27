@props([
    'color' => 'brand', // brand | success | warning | error | gray | info
    'dot' => false,
])
@php
    $map = [
        'brand' => ['bg-brand-50 text-brand-700 dark:bg-brand-500/15 dark:text-brand-400', 'bg-brand-500'],
        'success' => ['bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-400', 'bg-success-500'],
        'warning' => ['bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-400', 'bg-warning-500'],
        'error' => ['bg-error-50 text-error-700 dark:bg-error-500/15 dark:text-error-400', 'bg-error-500'],
        'gray' => ['bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300', 'bg-gray-400'],
        'info' => ['bg-blue-light-50 text-blue-light-700 dark:bg-blue-light-500/15 dark:text-blue-light-500', 'bg-blue-light-500'],
    ];
    [$cls, $dotCls] = $map[$color] ?? $map['brand'];
@endphp
<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-medium {$cls}"]) }}>
    @if ($dot)
        <span class="h-1.5 w-1.5 rounded-full {{ $dotCls }}"></span>
    @endif
    {{ $slot }}
</span>
