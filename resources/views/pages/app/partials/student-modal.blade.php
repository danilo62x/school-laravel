{{-- Create / edit student modal. Expects `modalOpen`, `form`, `editing`, `saveStudent()` in scope. --}}
<template x-teleport="body">
    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-[90] flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm"
        @click.self="modalOpen = false" @keydown.escape.window="modalOpen = false">
        <div class="surface-card w-full max-w-lg rounded-2xl border shadow-theme-xl" x-show="modalOpen" x-transition>
            <div class="flex items-center justify-between border-b border-themed px-6 py-4">
                <h3 class="text-lg font-semibold text-heading" x-text="editing ? $t('students.editTitle') : $t('students.newTitle')"></h3>
                <button type="button" @click="modalOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
            </div>
            <form @submit.prevent="saveStudent()" class="max-h-[70vh] space-y-4 overflow-y-auto p-6">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('students.fields.name')"></label>
                        <input type="text" x-model="form.name" required class="h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('students.fields.registration')"></label>
                        <input type="text" x-model="form.registration" required class="h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('students.fields.class')"></label>
                        <select x-model="form.classId" class="h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring">
                            <template x-for="c in $store.school.classes" :key="c.id"><option :value="c.id" x-text="c.name"></option></template>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('students.fields.status')"></label>
                        <select x-model="form.status" class="h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring">
                            <template x-for="st in ['active','overdue','transferred']" :key="st"><option :value="st" x-text="$t('students.statuses.' + st)"></option></template>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('students.fields.birthDate')"></label>
                        <input type="date" x-model="form.birthDate" class="h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('students.fields.phone')"></label>
                        <input type="text" x-model="form.phone" class="h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('students.fields.email')"></label>
                        <input type="email" x-model="form.email" class="h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('students.guardian.name')"></label>
                        <input type="text" x-model="form.guardian.name" class="h-10 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" />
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
