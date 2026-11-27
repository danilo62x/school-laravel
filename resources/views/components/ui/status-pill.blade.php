@props([
    'statusExpr',        // Alpine expression resolving to the status string
    'kind' => 'student', // student | tuition
])
@php
    $colorMap = $kind === 'tuition'
        ? "{ paid: 'success', pending: 'warning', overdue: 'error' }"
        : "{ active: 'success', overdue: 'error', transferred: 'gray' }";
    $i18nPrefix = $kind === 'tuition' ? 'finance.statuses' : 'students.statuses';
    $classMap = [
        'success' => 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-400',
        'warning' => 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-400',
        'error' => 'bg-error-50 text-error-700 dark:bg-error-500/15 dark:text-error-400',
        'gray' => 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300',
    ];
    $dotMap = ['success' => 'bg-success-500', 'warning' => 'bg-warning-500', 'error' => 'bg-error-500', 'gray' => 'bg-gray-400'];
@endphp
<span x-data="{ st: {{ $statusExpr }}, colors: {{ $colorMap }} }"
    class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-medium"
    :class="{
        '{{ $classMap['success'] }}': colors[st] === 'success',
        '{{ $classMap['warning'] }}': colors[st] === 'warning',
        '{{ $classMap['error'] }}': colors[st] === 'error',
        '{{ $classMap['gray'] }}': colors[st] === 'gray',
    }">
    <span class="h-1.5 w-1.5 rounded-full"
        :class="{
            '{{ $dotMap['success'] }}': colors[st] === 'success',
            '{{ $dotMap['warning'] }}': colors[st] === 'warning',
            '{{ $dotMap['error'] }}': colors[st] === 'error',
            '{{ $dotMap['gray'] }}': colors[st] === 'gray',
        }"></span>
    <span x-text="$t('{{ $i18nPrefix }}.' + st)"></span>
</span>
