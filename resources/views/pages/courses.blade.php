@php
    $levels = [
        ['icon' => 'book-open', 'key' => 'infantil', 'subjects' => ['Linguagem', 'Psicomotricidade', 'Música', 'Arte']],
        ['icon' => 'book', 'key' => 'fundamental', 'subjects' => ['Português', 'Matemática', 'Ciências', 'História', 'Geografia', 'Inglês']],
        ['icon' => 'graduation-cap', 'key' => 'medio', 'subjects' => ['Linguagens', 'Matemática', 'Ciências da Natureza', 'Ciências Humanas', 'Eletivas']],
    ];
@endphp
<x-layout.public :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <h1 class="text-3xl font-bold text-heading sm:text-4xl" x-text="$t('courses.title')"></h1>
            <p class="mt-3 text-muted" x-text="$t('courses.subtitle')"></p>
        </div>

        <div class="mt-12 space-y-6">
            @foreach ($levels as $l)
                <div class="surface-card grid gap-6 rounded-2xl border p-6 md:grid-cols-[auto_1fr] md:p-8">
                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                        <x-icon name="{{ $l['icon'] }}" :size="28" />
                    </span>
                    <div>
                        <div class="flex flex-wrap items-center gap-3">
                            <h2 class="text-xl font-bold text-heading" x-text="$t('landing.levels.items.{{ $l['key'] }}.title')"></h2>
                            <span class="rounded-full bg-brand-50 px-2.5 py-1 text-xs font-medium text-brand-600 dark:bg-brand-500/15"
                                x-text="$t('landing.levels.items.{{ $l['key'] }}.range')"></span>
                        </div>
                        <p class="mt-2 text-sm text-muted" x-text="$t('courses.items.{{ $l['key'] }}')"></p>
                        <div class="mt-4 flex flex-wrap gap-2">
                            @foreach ($l['subjects'] as $s)
                                <span class="rounded-lg border border-themed px-3 py-1.5 text-xs text-body">{{ $s }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-12 overflow-hidden rounded-3xl bg-brand-500 px-6 py-12 text-center">
            <h2 class="text-2xl font-bold text-white" x-text="$t('courses.ctaTitle')"></h2>
            <p class="mx-auto mt-2 max-w-lg text-brand-50" x-text="$t('courses.ctaDesc')"></p>
            <a href="{{ route('register') }}" class="mt-6 inline-flex h-11 items-center justify-center rounded-lg bg-white px-6 text-sm font-semibold text-brand-600 hover:bg-brand-50" x-text="$t('landing.cta.enroll')"></a>
        </div>
    </div>
</x-layout.public>
