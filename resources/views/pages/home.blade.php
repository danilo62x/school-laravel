@php
    $levels = [
        ['icon' => 'book-open', 'key' => 'infantil'],
        ['icon' => 'book', 'key' => 'fundamental'],
        ['icon' => 'graduation-cap', 'key' => 'medio'],
    ];
    $features = [
        ['icon' => 'award', 'key' => 'faculty'],
        ['icon' => 'users', 'key' => 'classes'],
        ['icon' => 'building', 'key' => 'structure'],
        ['icon' => 'calendar-check', 'key' => 'integral'],
        ['icon' => 'globe', 'key' => 'bilingual'],
        ['icon' => 'shield-check', 'key' => 'safety'],
    ];
    $stats = [
        ['value' => '1.2k', 'key' => 'students'],
        ['value' => '38', 'key' => 'years'],
        ['value' => '98%', 'key' => 'approval'],
        ['value' => '85+', 'key' => 'teachers'],
    ];
    $testimonials = ['t1', 't2', 't3'];
@endphp
<x-layout.public :pageTitle="$pageTitle ?? null">
    {{-- Hero --}}
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 -z-10">
            <div class="absolute -top-40 left-1/2 h-[28rem] w-[28rem] -translate-x-1/2 rounded-full bg-brand-200/40 blur-3xl dark:bg-brand-500/10"></div>
        </div>
        <div class="mx-auto max-w-7xl px-4 pb-16 pt-16 sm:px-6 lg:px-8 lg:pt-24">
            <div class="mx-auto max-w-3xl text-center">
                <span class="inline-flex items-center gap-2 rounded-full border border-themed px-3 py-1 text-xs font-medium text-brand-600 surface-card">
                    <span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span>
                    <span x-text="$t('landing.hero.badge')"></span>
                </span>
                <h1 class="mt-6 text-4xl font-bold tracking-tight text-heading sm:text-5xl lg:text-6xl" x-text="$t('landing.hero.title')"></h1>
                <p class="mx-auto mt-5 max-w-2xl text-lg text-muted" x-text="$t('landing.hero.subtitle')"></p>
                <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
                    <a href="{{ route('register') }}"
                        class="flex h-12 items-center justify-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-semibold text-white shadow-theme-md transition hover:bg-brand-600">
                        <span x-text="$t('landing.hero.ctaPrimary')"></span>
                        <x-icon name="arrow-right" :size="18" />
                    </a>
                    <a href="{{ route('contact') }}"
                        class="flex h-12 items-center justify-center rounded-lg border border-themed px-6 text-sm font-semibold text-body transition hover:bg-gray-50 surface-card dark:hover:bg-gray-800"
                        x-text="$t('landing.hero.ctaSecondary')"></a>
                </div>
                <p class="mt-4 text-xs text-muted" x-text="$t('landing.hero.note')"></p>
            </div>

            <div class="mt-16 grid grid-cols-2 gap-4 sm:grid-cols-4">
                @foreach ($stats as $s)
                    <div class="surface-card rounded-2xl border p-5 text-center">
                        <p class="text-2xl font-bold text-heading sm:text-3xl">{{ $s['value'] }}</p>
                        <p class="mt-1 text-xs text-muted" x-text="$t('landing.stats.{{ $s['key'] }}')"></p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Levels --}}
    <section id="levels" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-3xl font-bold text-heading" x-text="$t('landing.levels.title')"></h2>
            <p class="mt-3 text-muted" x-text="$t('landing.levels.subtitle')"></p>
        </div>
        <div class="mt-12 grid gap-6 md:grid-cols-3">
            @foreach ($levels as $l)
                <div class="surface-card rounded-2xl border p-6 transition hover:shadow-theme-md">
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                        <x-icon name="{{ $l['icon'] }}" :size="24" />
                    </span>
                    <h3 class="mt-5 text-lg font-semibold text-heading" x-text="$t('landing.levels.items.{{ $l['key'] }}.title')"></h3>
                    <p class="mt-1 text-xs font-medium text-brand-600" x-text="$t('landing.levels.items.{{ $l['key'] }}.range')"></p>
                    <p class="mt-2 text-sm text-muted" x-text="$t('landing.levels.items.{{ $l['key'] }}.desc')"></p>
                </div>
            @endforeach
        </div>
        <div class="mt-8 text-center">
            <a href="{{ route('courses') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-brand-600 hover:text-brand-700">
                <span x-text="$t('landing.levels.seeAll')"></span> <x-icon name="arrow-right" :size="16" />
            </a>
        </div>
    </section>

    {{-- Features --}}
    <section id="features" class="border-y border-themed surface-card">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-3xl font-bold text-heading" x-text="$t('landing.features.title')"></h2>
                <p class="mt-3 text-muted" x-text="$t('landing.features.subtitle')"></p>
            </div>
            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($features as $f)
                    <div class="rounded-2xl border border-themed p-6">
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                            <x-icon name="{{ $f['icon'] }}" :size="24" />
                        </span>
                        <h3 class="mt-5 text-lg font-semibold text-heading" x-text="$t('landing.features.items.{{ $f['key'] }}.title')"></h3>
                        <p class="mt-2 text-sm text-muted" x-text="$t('landing.features.items.{{ $f['key'] }}.desc')"></p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Testimonials --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <h2 class="text-center text-3xl font-bold text-heading" x-text="$t('landing.testimonials.title')"></h2>
        <div class="mt-12 grid gap-6 md:grid-cols-3">
            @foreach ($testimonials as $i => $q)
                <figure class="surface-card rounded-2xl border p-6">
                    <div class="flex gap-1 text-warning-500">
                        @for ($s = 0; $s < 5; $s++)
                            <x-icon name="star" :size="16" class="fill-current" />
                        @endfor
                    </div>
                    <blockquote class="mt-4 text-sm text-body">"<span x-text="$t('landing.testimonials.items.{{ $q }}.quote')"></span>"</blockquote>
                    <figcaption class="mt-4 flex items-center gap-3">
                        <img src="{{ \App\Support\ScData::photo('tm' . $i) }}" alt="" class="h-10 w-10 rounded-full object-cover" />
                        <div>
                            <p class="text-sm font-semibold text-heading" x-text="$t('landing.testimonials.items.{{ $q }}.author')"></p>
                            <p class="text-xs text-muted" x-text="$t('landing.testimonials.items.{{ $q }}.role')"></p>
                        </div>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </section>

    {{-- CTA --}}
    <section class="mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8">
        <div class="overflow-hidden rounded-3xl bg-brand-500 px-6 py-14 text-center">
            <h2 class="text-3xl font-bold text-white" x-text="$t('landing.cta.title')"></h2>
            <p class="mx-auto mt-3 max-w-xl text-brand-50" x-text="$t('landing.cta.subtitle')"></p>
            <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
                <a href="{{ route('register') }}" class="inline-flex h-12 items-center justify-center rounded-lg bg-white px-6 text-sm font-semibold text-brand-600 transition hover:bg-brand-50" x-text="$t('landing.cta.enroll')"></a>
                <a href="{{ route('contact') }}" class="inline-flex h-12 items-center justify-center rounded-lg border border-white/40 px-6 text-sm font-semibold text-white transition hover:bg-white/10" x-text="$t('landing.cta.visit')"></a>
            </div>
        </div>
    </section>
</x-layout.public>
