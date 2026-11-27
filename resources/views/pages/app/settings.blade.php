<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="settingsPage()">
        <x-ui.page-header titleKey="settings.title" subtitleKey="settings.subtitle" />

        <div class="surface-card rounded-2xl border p-6">
            {{-- Tabs --}}
            <div class="mb-5 flex flex-wrap gap-1 border-b border-themed">
                @php($tabs = [['profile','user'],['school','building'],['year','calendar'],['notifications','bell']])
                @foreach ($tabs as $i => $tab)
                    <button type="button" @click="tab = {{ $i }}"
                        class="flex items-center gap-1.5 border-b-2 px-4 py-2.5 text-sm font-medium transition"
                        :class="tab === {{ $i }} ? 'border-brand-500 text-brand-600' : 'border-transparent text-muted hover:text-heading'">
                        <x-icon name="{{ $tab[1] }}" :size="16" /> <span x-text="$t('settings.tabs.{{ $tab[0] }}')"></span>
                    </button>
                @endforeach
            </div>

            {{-- Profile --}}
            <form x-show="tab === 0" class="max-w-xl space-y-4" @submit.prevent="$store.auth.updateProfile(profile); $store.ui.notifySuccess($t('settings.profile.saved'))">
                <div class="flex items-center gap-4">
                    <span class="flex h-14 w-14 items-center justify-center rounded-full bg-brand-500 font-semibold text-white" x-text="($store.auth.user?.name || '?').split(' ').slice(0,2).map(w => w[0]?.toUpperCase()).join('')"></span>
                    <button type="button" class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('settings.profile.changePhoto')"></button>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.name')"></label><input type="text" x-model="profile.name" class="h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" /></div>
                    <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.email')"></label><input type="email" x-model="profile.email" class="h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" /></div>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.role')"></label><input type="text" x-model="profile.role" class="h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" /></div>
                    <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.school')"></label><input type="text" x-model="profile.school" class="h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" /></div>
                </div>
                <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('settings.profile.save')"></button>
            </form>

            {{-- School --}}
            <form x-show="tab === 1" x-cloak class="max-w-xl space-y-4" @submit.prevent="$store.ui.notifySuccess($t('settings.school.saved'))">
                <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.school.name')"></label><input type="text" x-model="school.name" class="h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" /></div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.school.cnpj')"></label><input type="text" x-model="school.cnpj" class="h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" /></div>
                    <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.school.phone')"></label><input type="text" x-model="school.phone" class="h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" /></div>
                </div>
                <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.school.address')"></label><input type="text" x-model="school.address" class="h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" /></div>
                <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.save')"></button>
            </form>

            {{-- School year --}}
            <form x-show="tab === 2" x-cloak class="max-w-xl space-y-4" @submit.prevent="$store.ui.notifySuccess($t('settings.year.saved'))">
                <div class="grid gap-4 sm:grid-cols-3">
                    <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.year.year')"></label><input type="text" x-model="year.year" class="h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" /></div>
                    <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.year.start')"></label><input type="date" x-model="year.start" class="h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" /></div>
                    <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.year.end')"></label><input type="date" x-model="year.end" class="h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" /></div>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.year.system')"></label>
                        <select x-model="year.system" class="h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring">
                            <option value="bimester" x-text="$t('settings.year.bimester')"></option>
                            <option value="trimester" x-text="$t('settings.year.trimester')"></option>
                            <option value="semester" x-text="$t('settings.year.semester')"></option>
                        </select>
                    </div>
                    <div><label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.year.passing')"></label><input type="number" x-model="year.passing" class="h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" /></div>
                </div>
                <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.save')"></button>
            </form>

            {{-- Notifications --}}
            <div x-show="tab === 3" x-cloak class="max-w-xl">
                <template x-for="k in ['email','sms','payments','grades']" :key="k">
                    <div class="flex items-center justify-between border-b border-themed py-4 last:border-0">
                        <div>
                            <p class="text-sm font-medium text-heading" x-text="$t('settings.notifications.' + k)"></p>
                            <p class="text-xs text-muted" x-text="$t('settings.notifications.' + k + 'Desc')"></p>
                        </div>
                        <button type="button" @click="notif[k] = !notif[k]" role="switch" :aria-checked="notif[k]"
                            class="relative inline-flex h-6 w-11 items-center rounded-full transition" :class="notif[k] ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-700'">
                            <span class="inline-block h-4 w-4 transform rounded-full bg-white transition" :class="notif[k] ? 'translate-x-6' : 'translate-x-1'"></span>
                        </button>
                    </div>
                </template>
                <button type="button" @click="$store.ui.notifySuccess($t('settings.notifications.saved'))" class="mt-5 rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.save')"></button>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function settingsPage() {
                return {
                    tab: 0,
                    profile: {
                        name: Alpine.store('auth').user?.name ?? '',
                        email: Alpine.store('auth').user?.email ?? '',
                        role: Alpine.store('auth').user?.role ?? '',
                        school: Alpine.store('auth').user?.school ?? '',
                    },
                    school: { name: 'Colégio Horizonte', cnpj: '12.345.678/0001-90', phone: '+55 11 4000-1234', address: 'Av. Paulista, 1000 — São Paulo, SP' },
                    year: { year: '2026', start: '2026-02-03', end: '2026-12-15', system: 'bimester', passing: '6' },
                    notif: { email: true, sms: false, payments: true, grades: true },
                };
            }
        </script>
    @endpush
</x-layout.app>
