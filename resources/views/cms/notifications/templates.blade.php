@extends('cms.layouts.app')
@section('title', 'Notification Templates')
@section('page-title', 'Notification Templates')
@section('breadcrumb', 'All Templates')

@section('content')
    <div class="space-y-5">

        {{-- Header + action --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-slate-900 dark:text-white">Notification Templates</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">
                    {{ number_format($total) }} templates &mdash;
                    <span class="text-green-600 dark:text-green-400">{{ number_format($active) }} active</span>
                </p>
            </div>
            <a href="{{ route('cms.notifications.templates.create') }}"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold
                       bg-blue-800 hover:bg-blue-700 text-white shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                New Template
            </a>
        </div>

        {{-- DataTable card --}}
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between">
                <h2 class="font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h7" />
                    </svg>
                    All Templates
                </h2>
                <div class="flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Server-side DataTable
                </div>
            </div>
            <div class="p-6 overflow-x-auto">
                {!! $dataTable->table(['class' => 'w-full text-sm text-left']) !!}
            </div>
        </div>

    </div>
@endsection

@push('scripts')
    {!! $dataTable->scripts() !!}

    <script>
        // Delete confirmation
        document.addEventListener('click', function (e) {
            const btn = e.target.closest('[data-delete-form]');
            if (!btn) return;
            e.preventDefault();
            const formId = btn.dataset.deleteForm;
            if (confirm('Delete this template? This cannot be undone.')) {
                document.getElementById(formId).submit();
            }
        });
    </script>
@endpush

