<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="studentsPage()">
        <x-ui.page-header titleKey="students.title" subtitleKey="students.subtitle">
            <x-slot:actions>
                <button type="button" @click="openCreate()"
                    class="flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="16" /> <span x-text="$t('students.new')"></span>
                </button>
            </x-slot:actions>
        </x-ui.page-header>

        {{-- Filter bar --}}
        <div class="mb-4 flex flex-wrap items-center gap-3">
            <div class="relative">
                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-muted"><x-icon name="search" :size="16" /></span>
                <input type="text" :value="$store.school.filters.query" @input="$store.school.setFilters({ query: $event.target.value }); page = 1"
                    :placeholder="$t('students.searchPlaceholder')"
                    class="h-10 w-64 rounded-lg border border-themed bg-transparent pl-9 pr-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" />
            </div>
            <select :value="$store.school.filters.classId" @change="$store.school.setFilters({ classId: $event.target.value ? Number($event.target.value) : '' }); page = 1"
                class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring">
                <option value="" x-text="$t('students.filters.allClasses')"></option>
                <template x-for="c in $store.school.classes" :key="c.id">
                    <option :value="c.id" x-text="c.name" :selected="c.id == $store.school.filters.classId"></option>
                </template>
            </select>
            <select :value="$store.school.filters.status" @change="$store.school.setFilters({ status: $event.target.value }); page = 1"
                class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring">
                <option value="" x-text="$t('students.filters.allStatuses')"></option>
                <template x-for="st in ['active','overdue','transferred']" :key="st">
                    <option :value="st" x-text="$t('students.statuses.' + st)" :selected="st === $store.school.filters.status"></option>
                </template>
            </select>
            <button type="button" @click="$store.school.resetFilters(); page = 1"
                class="ml-auto flex h-10 items-center gap-1.5 rounded-lg border border-themed px-3 text-sm font-medium text-muted hover:text-heading">
                <x-icon name="refresh-cw" :size="14" /> <span x-text="$t('common.clearFilters')"></span>
            </button>
        </div>

        {{-- DataTable --}}
        <div class="surface-card overflow-hidden rounded-xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed text-muted">
                            <th class="px-5 py-3 font-medium" x-text="$t('students.columns.name')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('students.columns.class')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('students.columns.guardian')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('students.columns.status')"></th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-if="pageItems.length === 0">
                            <tr><td colspan="5" class="px-5 py-10 text-center text-muted" x-text="$t('common.noResults')"></td></tr>
                        </template>
                        <template x-for="s in pageItems" :key="s.id">
                            <tr class="border-b border-themed last:border-0">
                                <td class="px-5 py-3">
                                    <button type="button" @click="openDrawer(s)" class="flex items-center gap-3 text-left">
                                        <span class="flex h-9 w-9 shrink-0 overflow-hidden rounded-full"><img :src="s.photo" :alt="s.name" class="h-full w-full object-cover" /></span>
                                        <span>
                                            <span class="block font-medium text-heading hover:text-brand-600" x-text="s.name"></span>
                                            <span class="block text-xs text-muted" x-text="s.registration"></span>
                                        </span>
                                    </button>
                                </td>
                                <td class="px-5 py-3 text-muted" x-text="h.className($store.school.classes, s.classId)"></td>
                                <td class="px-5 py-3 text-muted" x-text="s.guardian.name"></td>
                                <td class="px-5 py-3"><x-ui.status-pill statusExpr="s.status" kind="student" /></td>
                                <td class="px-5 py-3">
                                    <div class="flex justify-end gap-1">
                                        <button type="button" @click="openEdit(s)" :aria-label="$t('common.edit')"
                                            class="rounded-md p-1.5 text-muted hover:bg-gray-100 hover:text-brand-600 dark:hover:bg-gray-800"><x-icon name="edit" :size="16" /></button>
                                        <button type="button" @click="$store.school.removeStudent(s.id); $store.ui.notifySuccess($t('students.removed'))" :aria-label="$t('common.delete')"
                                            class="rounded-md p-1.5 text-muted hover:bg-error-50 hover:text-error-600 dark:hover:bg-error-500/10"><x-icon name="trash" :size="16" /></button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <div class="flex items-center justify-between border-t border-themed px-5 py-3 text-sm" x-show="totalPages > 1">
                <span class="text-muted" x-text="`${page} / ${totalPages}`"></span>
                <div class="flex gap-1">
                    <button type="button" @click="page = Math.max(1, page - 1)" :disabled="page === 1"
                        class="rounded-lg border border-themed px-3 py-1.5 text-xs text-body disabled:opacity-40" x-text="$t('common.previous')"></button>
                    <button type="button" @click="page = Math.min(totalPages, page + 1)" :disabled="page === totalPages"
                        class="rounded-lg border border-themed px-3 py-1.5 text-xs text-body disabled:opacity-40" x-text="$t('common.next')"></button>
                </div>
            </div>
        </div>

        {{-- Student drawer (ficha) --}}
        @include('pages.app.partials.student-drawer')

        {{-- Student modal (create / edit) --}}
        @include('pages.app.partials.student-modal')
    </div>

    @push('scripts')
        <script>
            function studentsPage() {
                return {
                    h: window.scHelpers,
                    page: 1,
                    pageSize: 8,
                    drawer: null,
                    drawerTab: 0,
                    modalOpen: false,
                    editing: null,
                    form: {},
                    get s() { return Alpine.store('school'); },
                    get rows() {
                        const f = this.s.filters;
                        return this.h.filterStudents(this.s.students, { query: f.query, classId: f.classId, status: f.status });
                    },
                    get totalPages() { return Math.max(1, Math.ceil(this.rows.length / this.pageSize)); },
                    get pageItems() {
                        const p = Math.min(this.page, this.totalPages);
                        return this.h.paginate(this.rows, p, this.pageSize);
                    },
                    openDrawer(s) { this.drawer = s; this.drawerTab = 0; document.body.style.overflow = 'hidden'; },
                    closeDrawer() { this.drawer = null; document.body.style.overflow = ''; },
                    openCreate() {
                        this.editing = null;
                        this.form = { name: '', registration: '', classId: this.s.classes[0]?.id ?? '', status: 'active', birthDate: '', phone: '', email: '', guardian: { name: '', relation: 'mother', phone: '', email: '' }, enrolledAt: new Date().toISOString().slice(0,10) };
                        this.modalOpen = true;
                    },
                    openEdit(s) { this.editing = s; this.form = JSON.parse(JSON.stringify(s)); this.modalOpen = true; },
                    saveStudent() {
                        if (!this.form.name || !this.form.registration || !this.form.classId) return;
                        this.form.classId = Number(this.form.classId);
                        if (this.editing) {
                            this.s.updateStudent(this.editing.id, this.form);
                            $store.ui.notifySuccess(this.$t('students.updated'));
                        } else {
                            this.s.addStudent(this.form);
                            $store.ui.notifySuccess(this.$t('students.created'));
                        }
                        this.modalOpen = false;
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
