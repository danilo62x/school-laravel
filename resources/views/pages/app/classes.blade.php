<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="classesPage()">
        <x-ui.page-header titleKey="classes.title" subtitleKey="classes.subtitle">
            <x-slot:actions>
                <button type="button" @click="openCreate()"
                    class="flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="16" /> <span x-text="$t('classes.new')"></span>
                </button>
            </x-slot:actions>
        </x-ui.page-header>

        <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
            <template x-for="c in $store.school.classes" :key="c.id">
                <button type="button" @click="detail = c" class="surface-card flex w-full flex-col rounded-2xl border p-5 text-left transition hover:shadow-theme-md">
                    <div class="flex items-center justify-between">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="users" :size="22" /></span>
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                            :class="{ 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-400': c.shift === 'morning', 'bg-brand-50 text-brand-700 dark:bg-brand-500/15 dark:text-brand-400': c.shift === 'afternoon', 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300': c.shift === 'evening' }"
                            x-text="$t('classes.shifts.' + c.shift)"></span>
                    </div>
                    <h3 class="mt-4 text-lg font-semibold text-heading" x-text="c.name"></h3>
                    <p class="text-sm text-muted" x-text="c.grade"></p>
                    <dl class="mt-4 space-y-1.5 text-sm">
                        <div class="flex items-center gap-2 text-muted"><x-icon name="award" :size="15" /> <span x-text="h.teacherName($store.school.teachers, c.teacherId)"></span></div>
                        <div class="flex items-center gap-2 text-muted"><x-icon name="building" :size="15" /> <span x-text="c.room"></span></div>
                        <div class="flex items-center gap-2 text-muted"><x-icon name="graduation-cap" :size="15" /> <span x-text="$t('classes.studentCount', { count: h.studentsInClass($store.school.students, c.id).length })"></span></div>
                    </dl>
                </button>
            </template>
        </div>

        {{-- Detail modal --}}
        <template x-teleport="body">
            <div x-show="detail" x-cloak class="fixed inset-0 z-[90] flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm" @click.self="detail = null" @keydown.escape.window="detail = null">
                <div class="surface-card w-full max-w-2xl rounded-2xl border shadow-theme-xl" x-show="detail" x-transition>
                    <template x-if="detail">
                        <div>
                            <div class="flex items-center justify-between border-b border-themed px-6 py-4">
                                <div>
                                    <h3 class="text-lg font-semibold text-heading" x-text="detail.name"></h3>
                                    <p class="text-sm text-muted" x-text="detail.grade"></p>
                                </div>
                                <button type="button" @click="detail = null" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                            </div>
                            <div class="max-h-[70vh] space-y-5 overflow-y-auto p-6">
                                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                                    <div class="rounded-xl border border-themed p-3"><p class="text-xs text-muted" x-text="$t('classes.fields.shift')"></p><p class="mt-0.5 text-sm font-semibold text-heading" x-text="$t('classes.shifts.' + detail.shift)"></p></div>
                                    <div class="rounded-xl border border-themed p-3"><p class="text-xs text-muted" x-text="$t('classes.fields.room')"></p><p class="mt-0.5 text-sm font-semibold text-heading" x-text="detail.room"></p></div>
                                    <div class="rounded-xl border border-themed p-3"><p class="text-xs text-muted" x-text="$t('classes.fields.teacher')"></p><p class="mt-0.5 text-sm font-semibold text-heading" x-text="h.teacherName($store.school.teachers, detail.teacherId)"></p></div>
                                    <div class="rounded-xl border border-themed p-3"><p class="text-xs text-muted" x-text="$t('classes.students')"></p><p class="mt-0.5 text-sm font-semibold text-heading" x-text="h.studentsInClass($store.school.students, detail.id).length"></p></div>
                                </div>
                                <div>
                                    <p class="mb-2 text-sm font-semibold text-heading" x-text="$t('classes.grid')"></p>
                                    <div class="flex flex-wrap gap-1.5">
                                        <template x-for="id in detail.subjectIds" :key="id">
                                            <span class="inline-flex items-center rounded-full bg-brand-50 px-2.5 py-0.5 text-xs font-medium text-brand-700 dark:bg-brand-500/15 dark:text-brand-400" x-text="h.subjectName($store.school.subjects, id)"></span>
                                        </template>
                                    </div>
                                </div>
                                <div>
                                    <p class="mb-2 text-sm font-semibold text-heading" x-text="$t('classes.studentsList')"></p>
                                    <div class="grid max-h-72 gap-2 overflow-y-auto sm:grid-cols-2">
                                        <template x-for="s in h.studentsInClass($store.school.students, detail.id)" :key="s.id">
                                            <div class="surface-card flex items-center gap-3 rounded-xl border p-3">
                                                <span class="flex h-10 w-10 shrink-0 overflow-hidden rounded-full"><img :src="s.photo" :alt="s.name" class="h-full w-full object-cover" /></span>
                                                <div class="min-w-0 flex-1">
                                                    <p class="truncate text-sm font-semibold text-heading" x-text="s.name"></p>
                                                    <p class="text-xs text-muted" x-text="s.registration"></p>
                                                </div>
                                                <x-ui.status-pill statusExpr="s.status" kind="student" />
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </template>

        {{-- Create class modal --}}
        <template x-teleport="body">
            <div x-show="modalOpen" x-cloak class="fixed inset-0 z-[90] flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm" @click.self="modalOpen = false" @keydown.escape.window="modalOpen = false">
                <div class="surface-card w-full max-w-md rounded-2xl border shadow-theme-xl" x-show="modalOpen" x-transition>
                    <div class="flex items-center justify-between border-b border-themed px-6 py-4">
                        <h3 class="text-lg font-semibold text-heading" x-text="$t('classes.newTitle')"></h3>
                        <button type="button" @click="modalOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                    </div>
                    <form @submit.prevent="saveClass()" class="space-y-4 p-6">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('classes.fields.name')"></label>
                            <input type="text" x-model="form.name" required class="h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" />
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('classes.fields.grade')"></label>
                                <input type="text" x-model="form.grade" required class="h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" />
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('classes.fields.shift')"></label>
                                <select x-model="form.shift" class="h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring">
                                    <template x-for="sh in ['morning','afternoon','evening']" :key="sh"><option :value="sh" x-text="$t('classes.shifts.' + sh)"></option></template>
                                </select>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('classes.fields.room')"></label>
                                <input type="text" x-model="form.room" class="h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" />
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('classes.fields.teacher')"></label>
                                <select x-model="form.teacherId" class="h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring">
                                    <template x-for="t in $store.school.teachers" :key="t.id"><option :value="t.id" x-text="t.name"></option></template>
                                </select>
                            </div>
                        </div>
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" @click="modalOpen = false" class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                            <button type="submit" class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.save')"></button>
                        </div>
                    </form>
                </div>
            </div>
        </template>
    </div>

    @push('scripts')
        <script>
            function classesPage() {
                return {
                    h: window.scHelpers,
                    detail: null,
                    modalOpen: false,
                    form: {},
                    openCreate() {
                        this.form = { name: '', grade: '', shift: 'morning', room: '', teacherId: Alpine.store('school').teachers[0]?.id ?? 1, subjectIds: [1,2,3,4,5,6] };
                        this.modalOpen = true;
                    },
                    saveClass() {
                        if (!this.form.name || !this.form.grade) return;
                        this.form.teacherId = Number(this.form.teacherId);
                        Alpine.store('school').addClass(this.form);
                        $store.ui.notifySuccess(this.$t('classes.created'));
                        this.modalOpen = false;
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
