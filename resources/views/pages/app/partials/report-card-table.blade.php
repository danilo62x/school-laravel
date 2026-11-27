{{-- Boletim — read-only subject×bimester grid. Expects `rows` and `overall` in scope. --}}
<div class="surface-card overflow-hidden rounded-xl border">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b border-themed text-muted">
                    <th class="px-5 py-3 font-medium" x-text="$t('grades.subject')"></th>
                    <template x-for="b in [1,2,3,4]" :key="b">
                        <th class="px-3 py-3 text-center font-medium" x-text="$t('grades.bimesterShort', { n: b })"></th>
                    </template>
                    <th class="px-3 py-3 text-center font-medium" x-text="$t('grades.average')"></th>
                    <th class="px-5 py-3 font-medium" x-text="$t('grades.situation')"></th>
                </tr>
            </thead>
            <tbody>
                <template x-for="row in rows" :key="row.subject.id">
                    <tr class="border-b border-themed last:border-0">
                        <td class="px-5 py-3 font-medium text-heading" x-text="row.subject.name"></td>
                        <template x-for="b in [1,2,3,4]" :key="b">
                            <td class="px-3 py-3 text-center text-body" x-text="$score(row.byBimester[b])"></td>
                        </template>
                        <td class="px-3 py-3 text-center font-semibold text-heading" x-text="$score(row.average)"></td>
                        <td class="px-5 py-3">
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                                :class="row.passing ? 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-400' : 'bg-error-50 text-error-700 dark:bg-error-500/15 dark:text-error-400'"
                                x-text="row.passing ? $t('grades.passing') : $t('grades.failing')"></span>
                        </td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>
    <div class="flex items-center justify-between border-t border-themed px-5 py-3">
        <span class="text-sm text-muted" x-text="$t('grades.overallAverage')"></span>
        <span class="text-lg font-bold text-heading" x-text="$score(overall)"></span>
    </div>
</div>
