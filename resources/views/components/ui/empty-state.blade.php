@props([
    'icon' => 'info',
    'titleKey' => null,
    'title' => null,
])
<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center rounded-xl border border-dashed border-themed p-10 text-center']) }}>
    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-muted dark:bg-gray-800">
        <x-icon name="{{ $icon }}" :size="24" />
    </span>
    <p class="mt-4 text-sm text-muted" @if ($titleKey) x-text="$t('{{ $titleKey }}')" @endif>@unless($titleKey){{ $title }}@endunless</p>
</div>
