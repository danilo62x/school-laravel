@php
    $values = [
        ['icon' => 'award', 'key' => 'excellence'],
        ['icon' => 'heart-pulse', 'key' => 'care'],
        ['icon' => 'globe', 'key' => 'citizenship'],
        ['icon' => 'shield-check', 'key' => 'safety'],
    ];
@endphp
<x-layout.public :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-5xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <h1 class="text-3xl font-bold text-heading sm:text-4xl" x-text="$t('about.title')"></h1>
            <p class="mt-3 text-muted" x-text="$t('about.subtitle')"></p>
        </div>

        <div class="mt-12 grid gap-8 md:grid-cols-2">
            <div class="surface-card rounded-2xl border p-6">
                <h2 class="text-lg font-semibold text-heading" x-text="$t('about.mission.title')"></h2>
                <p class="mt-2 text-sm text-muted" x-text="$t('about.mission.body')"></p>
            </div>
            <div class="surface-card rounded-2xl border p-6">
                <h2 class="text-lg font-semibold text-heading" x-text="$t('about.vision.title')"></h2>
                <p class="mt-2 text-sm text-muted" x-text="$t('about.vision.body')"></p>
            </div>
        </div>

        <h2 class="mt-14 text-center text-2xl font-bold text-heading" x-text="$t('about.valuesTitle')"></h2>
        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($values as $v)
                <div class="surface-card rounded-2xl border p-6 text-center">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                        <x-icon name="{{ $v['icon'] }}" :size="24" />
                    </span>
                    <h3 class="mt-4 text-base font-semibold text-heading" x-text="$t('about.values.{{ $v['key'] }}.title')"></h3>
                    <p class="mt-2 text-sm text-muted" x-text="$t('about.values.{{ $v['key'] }}.desc')"></p>
                </div>
            @endforeach
        </div>
    </div>
</x-layout.public>
