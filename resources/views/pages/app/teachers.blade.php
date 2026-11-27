<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="teachersPage()">
        <x-ui.page-header titleKey="teachers.title" subtitleKey="teachers.subtitle">
            <x-slot:actions>
                <button type="button" @click="openCreate()"
                    class="flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="16" /> <span x-text="$t('teachers.new')"></span>
                </button>
            </x-slot:actions>
        </x-ui.page-header>

        <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
            <template x-for="te in $store.school.teachers" :key="te.id">
                <div class="surface-card flex flex-col rounded-2xl border p-5">
                    <div class="flex items-center gap-4">
                        <span class="flex h-14 w-14 shrink-0 overflow-hidden rounded-full"><img :src="te.photo" :alt="te.name" class="h-full w-full object-cover" /></span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-semibold text-heading" x-text="te.name"></p>
                            <p class="truncate text-xs text-muted" x-text="te.email"></p>
                        </div>
                        <button type="button" @click="openEdit(te)" aria-label="edit" class="rounded-md p-1.5 text-muted hover:bg-gray-100 hover:text-brand-600 dark:hover:bg-gray-800"><x-icon name="edit" :size="16" /></button>
                    </div>
                    <div class="mt-4 flex flex-wrap gap-1.5">
                        <template x-for="id in te.subjectIds" :key="id">
                            <span class="inline-flex items-center rounded-full bg-brand-50 px-2.5 py-0.5 text-xs font-medium text-brand-700 dark:bg-brand-500/15 dark:text-brand-400" x-text="h.subjectName($store.school.subjects, id)"></span>
                        </template>
                    </div>
                </div>
            </template>
        </div>

        {{-- Create / edit modal --}}
        <template x-teleport="body">
            <div x-show="modalOpen" x-cloak class="fixed inset-0 z-[90] flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm" @click.self="modalOpen = false" @keydown.escape.window="modalOpen = false">
                <div class="surface-card w-full max-w-md rounded-2xl border shadow-theme-xl" x-show="modalOpen" x-transition>
                    <div class="flex items-center justify-between border-b border-themed px-6 py-4">
                        <h3 class="text-lg font-semibold text-heading" x-text="editing ? $t('teachers.editTitle') : $t('teachers.newTitle')"></h3>
                        <button type="button" @click="modalOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                    </div>
                    <form @submit.prevent="saveTeacher()" class="space-y-4 p-6">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('teachers.fields.name')"></label>
                            <input type="text" x-model="form.name" required class="h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" />
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('teachers.fields.email')"></label>
                                <input type="email" x-model="form.email" class="h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" />
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('teachers.fields.phone')"></label>
                                <input type="text" x-model="form.phone" class="h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" />
                            </div>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('teachers.fields.subjects')"></label>
                            <div class="flex flex-wrap gap-1.5">
                                <template x-for="s in $store.school.subjects" :key="s.id">
                                    <button type="button" @click="toggleSubject(s.id)"
                                        class="rounded-full border px-2.5 py-1 text-xs font-medium transition"
                                        :class="form.subjectIds.includes(s.id) ? 'border-brand-500 bg-brand-50 text-brand-700 dark:bg-brand-500/15 dark:text-brand-400' : 'border-themed text-muted hover:text-heading'"
                                        x-text="s.name"></button>
                                </template>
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
            function teachersPage() {
                return {
                    h: window.scHelpers,
                    modalOpen: false,
                    editing: null,
                    form: { name: '', email: '', phone: '', subjectIds: [] },
                    openCreate() { this.editing = null; this.form = { name: '', email: '', phone: '', subjectIds: [], hiredAt: new Date().toISOString().slice(0,10) }; this.modalOpen = true; },
                    openEdit(te) { this.editing = te; this.form = JSON.parse(JSON.stringify(te)); this.modalOpen = true; },
                    toggleSubject(id) {
                        const i = this.form.subjectIds.indexOf(id);
                        if (i === -1) this.form.subjectIds.push(id); else this.form.subjectIds.splice(i, 1);
                    },
                    saveTeacher() {
                        if (!this.form.name) return;
                        if (this.editing) { $store.school.updateTeacher(this.editing.id, this.form); $store.ui.notifySuccess(this.$t('teachers.updated')); }
                        else { $store.school.addTeacher(this.form); $store.ui.notifySuccess(this.$t('teachers.created')); }
                        this.modalOpen = false;
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
