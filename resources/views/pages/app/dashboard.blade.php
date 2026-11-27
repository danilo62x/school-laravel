<x-layout.app :pageTitle="$pageTitle ?? null">
    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    @endpush

    <div x-data="dashboardPage()">
        <x-ui.page-header titleKey="dashboard.title" subtitleExpr="$t('dashboard.welcome', { name: $store.auth.user?.name || '' })" />

        {{-- KPIs --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
            <x-ui.kpi-card titleKey="dashboard.kpis.activeStudents" valueExpr="m.activeStudents" icon="graduation-cap" accent="brand" trend="up" trendValue="4%" />
            <x-ui.kpi-card titleKey="dashboard.kpis.classes" valueExpr="m.classes" icon="users" accent="info" />
            <x-ui.kpi-card titleKey="dashboard.kpis.avgAttendance" valueExpr="m.avgAttendance + '%'" icon="calendar-check" accent="success" trend="up" trendValue="2%" />
            <x-ui.kpi-card titleKey="dashboard.kpis.defaultRate" valueExpr="m.defaultRate + '%'" icon="alert-triangle" accent="error" trend="down" trendValue="1%" />
        </div>

        {{-- Enrollment area chart + overall average --}}
        <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5 xl:col-span-2">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.enrollmentTitle')"></h3>
                <div class="mt-4" x-ref="enrollmentChart"></div>
            </div>
            <div class="surface-card rounded-2xl border p-5">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.overallTitle')"></h3>
                <div class="mt-6 flex flex-col items-center">
                    <div class="text-5xl font-bold text-brand-500" x-text="m.overallAverage.toFixed(1)"></div>
                    <p class="mt-2 text-sm text-muted" x-text="$t('dashboard.overallDesc')"></p>
                </div>
            </div>
        </div>

        {{-- Subject averages bar + announcements --}}
        <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5 xl:col-span-2">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.subjectAvgTitle')"></h3>
                <div class="mt-4" x-ref="subjectChart"></div>
            </div>
            <div class="surface-card rounded-2xl border p-5">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.announcements')"></h3>
                <ul class="mt-4 space-y-4">
                    <template x-for="a in announcements.slice(0, 4)" :key="a.id">
                        <li class="border-b border-themed pb-3 last:border-0 last:pb-0">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                                    :class="{
                                        'bg-brand-50 text-brand-700 dark:bg-brand-500/15 dark:text-brand-400': a.kind === 'info',
                                        'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-400': a.kind === 'event',
                                        'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-400': a.kind === 'warning',
                                    }"
                                    x-text="$t('announcements.kinds.' + a.kind)"></span>
                                <span class="text-xs text-muted" x-text="a.author"></span>
                            </div>
                            <p class="mt-1.5 text-sm font-medium text-heading" x-text="a.title"></p>
                            <p class="mt-0.5 text-xs text-muted" x-text="a.body"></p>
                        </li>
                    </template>
                </ul>
            </div>
        </div>

        {{-- Overdue tuition --}}
        <div class="mt-5 surface-card rounded-2xl border p-5">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.overdueTitle')"></h3>
                <a href="{{ route('app.finance') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('common.viewAll')"></a>
            </div>
            <template x-if="overdue.length === 0">
                <p class="mt-6 text-center text-sm text-muted" x-text="$t('dashboard.noOverdue')"></p>
            </template>
            <template x-if="overdue.length > 0">
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-themed text-muted">
                                <th class="pb-2 pr-4 font-medium" x-text="$t('finance.columns.student')"></th>
                                <th class="pb-2 pr-4 font-medium" x-text="$t('finance.columns.competence')"></th>
                                <th class="pb-2 text-right font-medium" x-text="$t('finance.columns.amount')"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="tt in overdue.slice(0, 6)" :key="tt.id">
                                <tr class="border-b border-themed last:border-0">
                                    <td class="py-3 pr-4 font-medium text-heading" x-text="h.studentName($store.school.students, tt.studentId)"></td>
                                    <td class="py-3 pr-4 text-muted" x-text="$competence(tt.competence)"></td>
                                    <td class="py-3 text-right font-semibold text-error-600" x-text="$currency(tt.amount)"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </template>
        </div>
    </div>

    @push('scripts')
        <script>
            function dashboardPage() {
                return {
                    h: window.scHelpers,
                    enrollmentChart: null,
                    subjectChart: null,
                    get s() { return Alpine.store('school'); },
                    get m() { return this.h.computeMetrics(this.s.students, this.s.classes, this.s.attendance, this.s.grades, this.s.tuition); },
                    get subjAvg() { return this.h.subjectAverageSeries(this.s.grades, this.s.subjects); },
                    get overdue() { return this.h.overdueTuition(this.s.tuition); },
                    get announcements() { return this.s.announcements; },
                    init() {
                        const series = window.SC.enrollmentSeries;
                        this.enrollmentChart = new ApexCharts(this.$refs.enrollmentChart, {
                            chart: { type: 'area', height: 300, fontFamily: 'Outfit, sans-serif', toolbar: { show: false } },
                            series: [{ name: this.$t('dashboard.enrollmentLegend'), data: series.enrollments }],
                            xaxis: { categories: series.categories },
                            stroke: { curve: 'smooth', width: 2 },
                            fill: { type: 'gradient', gradient: { opacityFrom: 0.4, opacityTo: 0.05 } },
                            colors: ['#465fff'],
                            dataLabels: { enabled: false },
                        });
                        this.enrollmentChart.render();

                        const sa = this.subjAvg;
                        this.subjectChart = new ApexCharts(this.$refs.subjectChart, {
                            chart: { type: 'bar', height: 320, fontFamily: 'Outfit, sans-serif', toolbar: { show: false } },
                            series: [{ name: this.$t('grades.average'), data: sa.map(s => s.average) }],
                            plotOptions: { bar: { horizontal: true, borderRadius: 4, barHeight: '60%', distributed: true } },
                            xaxis: { categories: sa.map(s => s.subject), max: 10 },
                            legend: { show: false },
                            dataLabels: { enabled: true },
                            colors: ['#465fff', '#12b76a', '#f79009', '#f04438', '#0ba5ec', '#7592ff', '#039855', '#dc6803'],
                        });
                        this.subjectChart.render();
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
