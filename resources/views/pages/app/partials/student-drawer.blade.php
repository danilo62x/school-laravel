{{-- Student ficha drawer — mirrors school/react StudentDrawer.tsx. `drawer` holds the student. --}}
<template x-teleport="body">
    <div x-show="drawer" x-cloak class="fixed inset-0 z-[80] flex justify-end bg-gray-900/60 backdrop-blur-sm"
        @click.self="closeDrawer()" @keydown.escape.window="closeDrawer()">
        <div class="surface-card flex h-full w-full max-w-md flex-col border-l shadow-theme-xl" x-show="drawer" x-transition:enter-start="translate-x-full" x-transition:enter="transition duration-200">
            <template x-if="drawer">
                <div class="flex h-full flex-col">
                    <header class="flex items-start gap-4 border-b border-themed p-5">
                        <span class="flex h-14 w-14 shrink-0 overflow-hidden rounded-full"><img :src="drawer.photo" :alt="drawer.name" class="h-full w-full object-cover" /></span>
                        <div class="min-w-0 flex-1">
                            <h3 class="truncate text-lg font-semibold text-heading" x-text="drawer.name"></h3>
                            <p class="text-xs text-muted" x-text="drawer.registration"></p>
                            <div class="mt-2"><x-ui.status-pill statusExpr="drawer.status" kind="student" /></div>
                        </div>
                        <button type="button" @click="closeDrawer()" :aria-label="$t('common.close')" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                    </header>

                    {{-- Tabs --}}
                    <div class="flex gap-1 border-b border-themed px-5 pt-3">
                        @php($tabs = [['info','user'],['guardian','users'],['grades','book'],['attendance','calendar-check'],['finance','dollar']])
                        @foreach ($tabs as $i => $tab)
                            <button type="button" @click="drawerTab = {{ $i }}"
                                class="flex items-center gap-1.5 border-b-2 px-3 py-2 text-xs font-medium transition"
                                :class="drawerTab === {{ $i }} ? 'border-brand-500 text-brand-600' : 'border-transparent text-muted hover:text-heading'">
                                <x-icon name="{{ $tab[1] }}" :size="15" /> <span class="hidden sm:inline" x-text="$t('students.tabs.{{ $tab[0] }}')"></span>
                            </button>
                        @endforeach
                    </div>

                    <div class="flex-1 overflow-y-auto p-5">
                        {{-- Info --}}
                        <dl x-show="drawerTab === 0" class="space-y-3 text-sm">
                            <div class="flex items-start justify-between gap-4"><dt class="text-muted" x-text="$t('students.registration')"></dt><dd class="text-right font-medium text-heading" x-text="drawer.registration"></dd></div>
                            <div class="flex items-start justify-between gap-4"><dt class="text-muted" x-text="$t('students.class')"></dt><dd class="text-right font-medium text-heading" x-text="h.className($store.school.classes, drawer.classId)"></dd></div>
                            <div class="flex items-start justify-between gap-4"><dt class="text-muted" x-text="$t('students.birthDate')"></dt><dd class="text-right font-medium text-heading" x-text="`${$date(drawer.birthDate)} (${$age(drawer.birthDate)})`"></dd></div>
                            <div class="flex items-start justify-between gap-4"><dt class="text-muted" x-text="$t('students.enrolledAt')"></dt><dd class="text-right font-medium text-heading" x-text="$date(drawer.enrolledAt)"></dd></div>
                            <div class="flex items-start justify-between gap-4"><dt class="text-muted" x-text="$t('students.phone')"></dt><dd class="text-right font-medium text-heading" x-text="drawer.phone"></dd></div>
                            <div class="flex items-start justify-between gap-4"><dt class="text-muted" x-text="$t('students.email')"></dt><dd class="text-right font-medium text-heading" x-text="drawer.email"></dd></div>
                        </dl>

                        {{-- Guardian --}}
                        <dl x-show="drawerTab === 1" x-cloak class="space-y-3 text-sm">
                            <div class="flex items-start justify-between gap-4"><dt class="text-muted" x-text="$t('students.guardian.name')"></dt><dd class="text-right font-medium text-heading" x-text="drawer.guardian.name"></dd></div>
                            <div class="flex items-start justify-between gap-4"><dt class="text-muted" x-text="$t('students.guardian.relation')"></dt><dd class="text-right font-medium text-heading" x-text="$t('students.relations.' + drawer.guardian.relation)"></dd></div>
                            <div class="flex items-start justify-between gap-4"><dt class="text-muted" x-text="$t('students.guardian.phone')"></dt><dd class="text-right font-medium text-heading" x-text="drawer.guardian.phone"></dd></div>
                            <div class="flex items-start justify-between gap-4"><dt class="text-muted" x-text="$t('students.guardian.email')"></dt><dd class="text-right font-medium text-heading" x-text="drawer.guardian.email"></dd></div>
                        </dl>

                        {{-- Grades (report card) --}}
                        <div x-show="drawerTab === 2" x-cloak>
                            <template x-if="h.className($store.school.classes, drawer.classId) !== '—'">
                                <div x-data="{ get cls() { return $store.school.classes.find(c => c.id === drawer.classId); },
                                    get rows() { return this.cls ? h.reportCard($store.school.grades, drawer, this.cls, $store.school.subjects) : []; },
                                    get overall() { return h.studentOverall($store.school.grades, drawer.id); } }">
                                    @include('pages.app.partials.report-card-table')
                                </div>
                            </template>
                        </div>

                        {{-- Attendance --}}
                        <div x-show="drawerTab === 3" x-cloak x-data="{ get history() { return h.attendanceForStudent($store.school.attendance, drawer.id); } }">
                            <div class="mb-4 flex items-center gap-2 rounded-xl border border-themed p-4">
                                <x-icon name="calendar-check" :size="20" class="text-brand-500" />
                                <span class="text-sm text-muted" x-text="$t('attendance.rate')"></span>
                                <span class="ml-auto text-lg font-bold text-heading" x-text="h.attendanceRate($store.school.attendance, drawer.id) + '%'"></span>
                            </div>
                            <ul class="divide-y divide-themed text-sm">
                                <template x-for="a in history.slice(0, 12)" :key="a.date">
                                    <li class="flex items-center justify-between py-2.5">
                                        <span class="text-body" x-text="$date(a.date)"></span>
                                        <span class="font-medium" :class="{ 'text-success-600': a.status === 'present', 'text-error-600': a.status === 'absent', 'text-warning-600': a.status === 'justified' }" x-text="$t('attendance.statuses.' + a.status)"></span>
                                    </li>
                                </template>
                            </ul>
                        </div>

                        {{-- Finance --}}
                        <div x-show="drawerTab === 4" x-cloak x-data="{ get items() { return h.tuitionForStudent($store.school.tuition, drawer.id); } }">
                            <ul class="divide-y divide-themed text-sm">
                                <template x-for="tt in items" :key="tt.id">
                                    <li class="flex items-center justify-between py-3">
                                        <div>
                                            <p class="font-medium text-heading" x-text="$competence(tt.competence)"></p>
                                            <p class="text-xs text-muted" x-text="$currency(tt.amount)"></p>
                                        </div>
                                        <x-ui.status-pill statusExpr="tt.status" kind="tuition" />
                                    </li>
                                </template>
                            </ul>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
</template>
