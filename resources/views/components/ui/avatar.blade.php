@props([
    'src' => null,      // literal URL
    'srcExpr' => null,  // Alpine expression resolving to URL
    'nameExpr' => null, // Alpine expression resolving to display name (for initials)
    'name' => null,
    'size' => 'md',     // sm | md | lg
])
@php
    $dims = ['sm' => 'h-9 w-9 text-xs', 'md' => 'h-10 w-10 text-sm', 'lg' => 'h-14 w-14 text-base'][$size] ?? 'h-10 w-10 text-sm';
@endphp
<span {{ $attributes->merge(['class' => "relative flex shrink-0 items-center justify-center overflow-hidden rounded-full bg-brand-500 font-semibold text-white {$dims}"]) }}>
    @if ($srcExpr)
        <img :src="{{ $srcExpr }}" :alt="{{ $nameExpr ?? "''" }}" class="h-full w-full object-cover" />
    @elseif ($src)
        <img src="{{ $src }}" alt="{{ $name }}" class="h-full w-full object-cover" />
    @elseif ($nameExpr)
        <span x-text="({{ $nameExpr }} || '?').split(' ').slice(0,2).map(w => w[0]?.toUpperCase()).join('')"></span>
    @else
        {{ $name ? collect(explode(' ', $name))->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') : '?' }}
    @endif
</span>
