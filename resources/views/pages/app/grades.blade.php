<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="gradesPage()">
        <x-ui.page-header titleKey="grades.title" subtitleKey="grades.subtitle" />

        <div class="surface-card rounded-2xl border p-6">
            {{-- Tabs --}}
            <div class="mb-5 flex gap-1 border-b border-themed">
                <button type="button" @click="tab = 0"
                    class="flex items-center gap-1.5 border-b-2 px-4 py-2.5 text-sm font-medium transition"
                    :class="tab === 0 ? 'border-brand-500 text-brand-600' : 'border-transparent text-muted hover:text-heading'">
                    <x-icon name="clipboard-list" :size="16" /> <span x-text="$t('grades.tabs.launch')"></span>
                </button>
                <button type="button" @click="tab = 1"
                    class="flex items-center gap-1.5 border-b-2 px-4 py-2.5 text-sm font-medium transition"
                    :class="tab === 1 ? 'border-brand-500 text-brand-600' : 'border-transparent text-muted hover:text-heading'">
                    <x-icon name="book" :size="16" /> <span x-text="$t('grades.tabs.report')"></span>
                </button>
            </div>

            {{-- Launch grades --}}
            <div x-show="tab === 0" class="space-y-4">
                <div class="flex flex-wrap gap-3">
                    <select x-model.number="classId" @change="onClassChange()" class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring">
                        <template x-for="c in $store.school.classes" :key="c.id"><option :value="c.id" x-text="c.name"></option></template>
                    </select>
                    <select x-model.number="subjectId" class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring">
                        <template x-for="s in availableSubjects" :key="s.id"><option :value="s.id" x-text="s.name"></option></template>
                    </select>
                    <select x-model.number="bimester" class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring">
                        <template x-for="b in [1,2,3,4]" :key="b"><option :value="b" x-text="$t('grades.bimester', { n: b })"></option></template>
                    </select>
                </div>

                <div class="surface-card overflow-hidden rounded-xl border">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="border-b border-themed text-muted">
                                    <th class="px-5 py-3 font-medium" x-text="$t('grades.student')"></th>
                                    <th class="px-5 py-3 font-medium" x-text="$t('grades.score')"></th>
                                    <th class="px-5 py-3 font-medium" x-text="$t('grades.situation')"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-if="launchRows.length === 0">
                                    <tr><td colspan="3" class="px-5 py-10 text-center text-muted" x-text="$t('common.noResults')"></td></tr>
                                </template>
                                <template x-for="r in launchRows" :key="r.student.id">
                                    <tr class="border-b border-themed last:border-0">
                                        <td class="px-5 py-3">
                                            <div class="flex items-center gap-3">
                                                <span class="flex h-9 w-9 shrink-0 overflow-hidden rounded-full"><img :src="r.student.photo" :alt="r.student.name" class="h-full w-full object-cover" /></span>
                                                <div><p class="font-medium text-heading" x-text="r.student.name"></p><p class="text-xs text-muted" x-text="r.student.registration"></p></div>
                                            </div>
                                        </td>
                                        <td class="px-5 py-3">
                                            <input type="number" min="0" max="10" step="0.1" :value="r.grade?.score ?? ''" placeholder="—"
                                                @blur="commit(r.student.id, $event.target.value)" @keydown.enter="$event.target.blur()"
                                                class="focus-ring w-20 rounded-lg border border-themed bg-transparent px-3 py-1.5 text-sm text-body" />
                                        </td>
                                        <td class="px-5 py-3">
                                            <template x-if="r.grade?.score == null">
                                                <span class="text-muted">—</span>
                                            </template>
                                            <template x-if="r.grade?.score != null">
                                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                                                    :class="r.grade.score >= 6 ? 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-400' : 'bg-error-50 text-error-700 dark:bg-error-500/15 dark:text-error-400'"
                                                    x-text="r.grade.score >= 6 ? $t('grades.passing') : $t('grades.failing')"></span>
                                            </template>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                    <div class="flex items-center justify-between border-t border-themed px-5 py-3 text-sm text-muted">
                        <span x-text="$t('grades.classAverage')"></span>
                        <span class="font-semibold text-heading" x-text="$score(h.average(launchRows.map(r => r.grade?.score).filter(s => s != null)))"></span>
                    </div>
                </div>
            </div>

            {{-- Report card --}}
            <div x-show="tab === 1" x-cloak class="space-y-4">
                <div class="flex flex-wrap gap-3">
                    <select x-model.number="classId" @change="onClassChange()" class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring">
                        <template x-for="c in $store.school.classes" :key="c.id"><option :value="c.id" x-text="c.name"></option></template>
                    </select>
                    <select x-model.number="studentId" class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring">
                        <template x-for="s in classStudents" :key="s.id"><option :value="s.id" x-text="s.name"></option></template>
                    </select>
                </div>
                <template x-if="boletimStudent && cls">
                    <div x-data="{ get rows() { return h.reportCard($store.school.grades, boletimStudent, cls, $store.school.subjects); }, get overall() { return h.studentOverall($store.school.grades, boletimStudent.id); } }">
                        @include('pages.app.partials.report-card-table')
                    </div>
                </template>
                <template x-if="!boletimStudent || !cls">
                    <x-ui.empty-state icon="book" titleKey="grades.empty" />
                </template>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function gradesPage() {
                return {
                    h: window.scHelpers,
                    tab: 0,
                    classId: Alpine.store('school').classes[0]?.id ?? 0,
                    subjectId: 0,
                    bimester: 1,
                    studentId: 0,
                    init() {
                        this.subjectId = this.availableSubjects[0]?.id ?? 0;
                        this.studentId = this.classStudents[0]?.id ?? 0;
                    },
                    get cls() { return $store.school.classes.find(c => c.id === this.classId); },
                    get availableSubjects() { return $store.school.subjects.filter(s => this.cls?.subjectIds.includes(s.id)); },
                    get effectiveSubjectId() { return this.cls?.subjectIds.includes(this.subjectId) ? this.subjectId : (this.cls?.subjectIds[0] ?? this.subjectId); },
                    get launchRows() { return this.cls ? this.h.classGrades($store.school.grades, $store.school.students, this.classId, this.effectiveSubjectId, this.bimester) : []; },
                    get classStudents() { return this.h.studentsInClass($store.school.students, this.classId); },
                    get boletimStudent() { return $store.school.students.find(s => s.id === this.studentId) || this.classStudents[0]; },
                    onClassChange() {
                        this.subjectId = this.availableSubjects[0]?.id ?? this.subjectId;
                        this.studentId = this.classStudents[0]?.id ?? 0;
                    },
                    commit(studentId, raw) {
                        if (String(raw).trim() === '') { $store.school.setGrade(studentId, this.effectiveSubjectId, this.bimester, null); $store.ui.notifySuccess(this.$t('grades.saved')); return; }
                        let n = Number(String(raw).replace(',', '.'));
                        if (Number.isNaN(n)) return;
                        n = Math.max(0, Math.min(10, Math.round(n * 10) / 10));
                        $store.school.setGrade(studentId, this.effectiveSubjectId, this.bimester, n);
                        $store.ui.notifySuccess(this.$t('grades.saved'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
