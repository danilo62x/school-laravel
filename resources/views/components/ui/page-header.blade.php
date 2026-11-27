@props([
    'titleKey' => null,
    'title' => null,
    'subtitleKey' => null,
    'subtitle' => null,
    'subtitleExpr' => null, // Alpine expression for dynamic subtitle (e.g. welcome with name)
])
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
    <div>
        <h1 class="text-2xl font-bold text-heading" @if ($titleKey) x-text="$t('{{ $titleKey }}')" @endif>@unless($titleKey){{ $title }}@endunless</h1>
        @if ($subtitleExpr)
            <p class="mt-1 text-sm text-muted" x-text="{{ $subtitleExpr }}"></p>
        @elseif ($subtitleKey)
            <p class="mt-1 text-sm text-muted" x-text="$t('{{ $subtitleKey }}')"></p>
        @elseif ($subtitle)
            <p class="mt-1 text-sm text-muted">{{ $subtitle }}</p>
        @endif
    </div>
    @isset($actions)
        <div class="flex items-center gap-2">{{ $actions }}</div>
    @endisset
</div>
