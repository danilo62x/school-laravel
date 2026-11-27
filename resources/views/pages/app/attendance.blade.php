<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="attendancePage()">
        <x-ui.page-header titleKey="attendance.title" subtitleKey="attendance.subtitle" />

        <div class="mb-4 flex flex-wrap gap-3">
            <select x-model.number="classId" class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring">
                <template x-for="c in $store.school.classes" :key="c.id"><option :value="c.id" x-text="c.name"></option></template>
            </select>
            <select x-model="date" class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring">
                <template x-for="d in dates" :key="d"><option :value="d" x-text="$date(d)"></option></template>
            </select>
        </div>

        <div class="mb-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
            <div class="surface-card flex items-center gap-3 rounded-xl border p-4"><x-icon name="users" :size="20" class="text-brand-500" /><div><p class="text-lg font-bold text-heading" x-text="summary.total"></p><p class="text-xs text-muted" x-text="$t('attendance.total')"></p></div></div>
            <div class="surface-card flex items-center gap-3 rounded-xl border p-4"><x-icon name="check" :size="20" class="text-success-600" /><div><p class="text-lg font-bold text-heading" x-text="summary.present"></p><p class="text-xs text-muted" x-text="$t('attendance.statuses.present')"></p></div></div>
            <div class="surface-card flex items-center gap-3 rounded-xl border p-4"><x-icon name="x" :size="20" class="text-error-600" /><div><p class="text-lg font-bold text-heading" x-text="summary.absent"></p><p class="text-xs text-muted" x-text="$t('attendance.statuses.absent')"></p></div></div>
            <div class="surface-card flex items-center gap-3 rounded-xl border p-4"><x-icon name="file-text" :size="20" class="text-warning-600" /><div><p class="text-lg font-bold text-heading" x-text="summary.justified"></p><p class="text-xs text-muted" x-text="$t('attendance.statuses.justified')"></p></div></div>
        </div>

        <div class="surface-card overflow-hidden rounded-xl border">
            <ul class="divide-y divide-themed">
                <template x-if="rows.length === 0"><li class="px-5 py-10 text-center text-muted" x-text="$t('common.noResults')"></li></template>
                <template x-for="r in rows" :key="r.student.id">
                    <li class="flex items-center gap-3 px-5 py-3">
                        <span class="flex h-9 w-9 shrink-0 overflow-hidden rounded-full"><img :src="r.student.photo" :alt="r.student.name" class="h-full w-full object-cover" /></span>
                        <div class="min-w-0 flex-1"><p class="truncate font-medium text-heading" x-text="r.student.name"></p><p class="text-xs text-muted" x-text="r.student.registration"></p></div>
                        <div class="flex items-center gap-1.5">
                            <template x-for="opt in options" :key="opt.value">
                                <button type="button" @click="setStatus(r.student.id, opt.value)" :title="$t('attendance.statuses.' + opt.value)" :aria-pressed="(r.record?.status ?? 'present') === opt.value"
                                    class="flex h-9 items-center gap-1.5 rounded-lg border px-2.5 text-xs font-medium transition"
                                    :class="(r.record?.status ?? 'present') === opt.value ? opt.active : 'border-themed text-muted hover:text-heading'">
                                    <span x-html="opt.iconSvg"></span>
                                    <span class="hidden sm:inline" x-text="$t('attendance.statuses.' + opt.value)"></span>
                                </button>
                            </template>
                        </div>
                    </li>
                </template>
            </ul>
        </div>
    </div>

    @push('scripts')
        <script>
            function attendancePage() {
                const ICONS = {
                    check: '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>',
                    x: '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
                    file: '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>',
                };
                return {
                    h: window.scHelpers,
                    classId: Alpine.store('school').classes[0]?.id ?? 0,
                    dates: window.SC.attendanceDates,
                    date: window.SC.attendanceDates[window.SC.attendanceDates.length - 1],
                    options: [
                        { value: 'present', iconSvg: ICONS.check, active: 'bg-success-500 text-white border-success-500' },
                        { value: 'absent', iconSvg: ICONS.x, active: 'bg-error-500 text-white border-error-500' },
                        { value: 'justified', iconSvg: ICONS.file, active: 'bg-warning-500 text-white border-warning-500' },
                    ],
                    get rows() { return this.h.attendanceByClass($store.school.attendance, $store.school.students, this.classId, this.date); },
                    get summary() {
                        const r = this.rows;
                        return {
                            present: r.filter(x => (x.record?.status ?? 'present') === 'present').length,
                            absent: r.filter(x => x.record?.status === 'absent').length,
                            justified: r.filter(x => x.record?.status === 'justified').length,
                            total: r.length,
                        };
                    },
                    setStatus(studentId, status) { $store.school.setAttendance(studentId, this.date, status); $store.ui.notifySuccess(this.$t('attendance.saved')); },
                };
            }
        </script>
    @endpush
</x-layout.app>
