@php
    $info = [
        ['icon' => 'mail', 'label' => 'contact.info.email', 'value' => 'secretaria@colegiohorizonte.com'],
        ['icon' => 'phone', 'label' => 'contact.info.phone', 'value' => '+55 11 4000-1234'],
        ['icon' => 'map-pin', 'label' => 'contact.info.address', 'valueKey' => 'contact.info.addressValue'],
    ];
@endphp
<x-layout.public :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <h1 class="text-3xl font-bold text-heading sm:text-4xl" x-text="$t('contact.title')"></h1>
            <p class="mt-3 text-muted" x-text="$t('contact.subtitle')"></p>
        </div>

        <div class="mt-12 grid gap-8 lg:grid-cols-[1fr_1.4fr]">
            <div class="space-y-4">
                @foreach ($info as $i)
                    <div class="surface-card flex items-start gap-4 rounded-2xl border p-5">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                            <x-icon name="{{ $i['icon'] }}" :size="20" />
                        </span>
                        <div>
                            <p class="text-sm font-medium text-heading" x-text="$t('{{ $i['label'] }}')"></p>
                            <p class="mt-0.5 text-sm text-muted" @if (isset($i['valueKey'])) x-text="$t('{{ $i['valueKey'] }}')" @endif>@unless(isset($i['valueKey'])){{ $i['value'] }}@endunless</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="surface-card rounded-2xl border p-6 md:p-8">
                <form class="space-y-5"
                    x-data="{
                        f: { name: '', email: '', subject: '', message: '' },
                        errors: {},
                        sending: false,
                        validate() {
                            this.errors = {};
                            if (!this.f.name.trim()) this.errors.name = $t('contact.form.errors.name');
                            if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(this.f.email)) this.errors.email = $t('contact.form.errors.email');
                            if (!this.f.subject.trim()) this.errors.subject = $t('contact.form.errors.subject');
                            if (this.f.message.trim().length < 10) this.errors.message = $t('contact.form.errors.message');
                            return Object.keys(this.errors).length === 0;
                        },
                        submit() {
                            if (!this.validate()) return;
                            this.sending = true;
                            setTimeout(() => {
                                this.sending = false;
                                $store.ui.notifySuccess($t('contact.form.success'));
                                this.f = { name: '', email: '', subject: '', message: '' };
                                this.errors = {};
                            }, 500);
                        }
                    }"
                    @submit.prevent="submit()">
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('contact.form.name')"></label>
                            <input type="text" x-model="f.name" placeholder="Maria Silva"
                                class="h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                            <p x-show="errors.name" x-cloak class="mt-1 text-xs text-error-600" x-text="errors.name"></p>
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('contact.form.email')"></label>
                            <input type="email" x-model="f.email" placeholder="seu@email.com"
                                class="h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                            <p x-show="errors.email" x-cloak class="mt-1 text-xs text-error-600" x-text="errors.email"></p>
                        </div>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('contact.form.subject')"></label>
                        <input type="text" x-model="f.subject" :placeholder="$t('contact.form.subject')"
                            class="h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                        <p x-show="errors.subject" x-cloak class="mt-1 text-xs text-error-600" x-text="errors.subject"></p>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('contact.form.message')"></label>
                        <textarea x-model="f.message" rows="5" :placeholder="$t('contact.form.message')"
                            class="w-full rounded-lg border border-themed bg-gray-50 px-3 py-2 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900"></textarea>
                        <p x-show="errors.message" x-cloak class="mt-1 text-xs text-error-600" x-text="errors.message"></p>
                    </div>
                    <button type="submit" :disabled="sending"
                        class="flex h-11 w-full items-center justify-center rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600 focus-ring disabled:opacity-60"
                        x-text="sending ? $t('contact.form.sending') : $t('contact.form.send')"></button>
                </form>
            </div>
        </div>
    </div>
</x-layout.public>
