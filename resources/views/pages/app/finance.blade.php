<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="financePage()">
        <x-ui.page-header titleKey="finance.title" subtitleKey="finance.subtitle" />

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
            <x-ui.kpi-card titleKey="finance.kpis.received" valueExpr="$currency(h.revenue($store.school.tuition, 'paid'))" icon="dollar" accent="success" />
            <x-ui.kpi-card titleKey="finance.kpis.pending" valueExpr="$currency(h.revenue($store.school.tuition, 'pending'))" icon="clock" accent="warning" />
            <x-ui.kpi-card titleKey="finance.kpis.overdue" valueExpr="$currency(h.revenue($store.school.tuition, 'overdue'))" icon="alert-triangle" accent="error" />
            <x-ui.kpi-card titleKey="finance.kpis.defaultRate" valueExpr="h.defaultRate($store.school.tuition, $store.school.students) + '%'" icon="percent" accent="brand" />
        </div>

        <div class="mt-6 mb-4 flex flex-wrap gap-3">
            <select x-model="statusFilter" class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring">
                <option value="" x-text="$t('finance.filters.allStatuses')"></option>
                <template x-for="st in ['paid','pending','overdue']" :key="st"><option :value="st" x-text="$t('finance.statuses.' + st)"></option></template>
            </select>
            <select x-model="competence" class="h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring">
                <option value="" x-text="$t('finance.filters.allCompetences')"></option>
                <template x-for="c in competences" :key="c"><option :value="c" x-text="c"></option></template>
            </select>
        </div>

        <div class="surface-card overflow-hidden rounded-xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed text-muted">
                            <th class="px-5 py-3 font-medium" x-text="$t('finance.columns.student')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('finance.columns.competence')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('finance.columns.amount')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('finance.columns.dueDate')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('finance.columns.status')"></th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-if="rows.length === 0">
                            <tr><td colspan="6" class="px-5 py-10 text-center text-muted" x-text="$t('common.noResults')"></td></tr>
                        </template>
                        <template x-for="tt in rows.slice(0, 40)" :key="tt.id">
                            <tr class="border-b border-themed last:border-0">
                                <td class="px-5 py-3 font-medium text-heading" x-text="h.studentName($store.school.students, tt.studentId)"></td>
                                <td class="px-5 py-3 text-body" x-text="$competence(tt.competence)"></td>
                                <td class="px-5 py-3 font-semibold text-heading" x-text="$currency(tt.amount)"></td>
                                <td class="px-5 py-3 text-muted" x-text="$date(tt.dueDate)"></td>
                                <td class="px-5 py-3"><x-ui.status-pill statusExpr="tt.status" kind="tuition" /></td>
                                <td class="px-5 py-3 text-right">
                                    <template x-if="tt.status !== 'paid'">
                                        <button type="button" @click="$store.school.registerPayment(tt.id); $store.ui.notifySuccess($t('finance.paymentRegistered'))"
                                            class="rounded-lg bg-brand-500 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-brand-600" x-text="$t('finance.registerPayment')"></button>
                                    </template>
                                    <template x-if="tt.status === 'paid' && tt.paidAt">
                                        <span class="text-xs text-muted" x-text="$date(tt.paidAt)"></span>
                                    </template>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function financePage() {
                return {
                    h: window.scHelpers,
                    statusFilter: '',
                    competence: '',
                    get competences() { return [...new Set($store.school.tuition.map(t => t.competence))].sort().reverse(); },
                    get rows() {
                        return $store.school.tuition
                            .filter(tt => this.statusFilter ? tt.status === this.statusFilter : true)
                            .filter(tt => this.competence ? tt.competence === this.competence : true)
                            .sort((a, b) => (a.competence < b.competence ? 1 : -1));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
