@extends('cms.layouts.app')

@section('title', 'Users')
@section('page-title', 'Users')
@section('breadcrumb', 'All Users')

@section('content')
    <div class="space-y-5">

        {{-- Page header + stats --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-slate-900 dark:text-white">User Management</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">
                    {{ number_format($totalUsers) }} total &mdash;
                    <span class="text-green-600 dark:text-green-400">{{ number_format($activeUsers) }} active</span>
                </p>
            </div>
            @include('cms.partials.export-import', [
                'exportRoute' => 'cms.users.export',
                'importRoute' => 'cms.users.import',
                'importFields' => 'name*, email*, password, status, signup_source',
            ])
        </div>

        {{-- DataTable card --}}
        <div
            class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between">
                <h2 class="font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197" />
                    </svg>
                    All Users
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
        // Re-init DataTables with custom options after script loads
        $(document).ready(function() {
            // Dark mode awareness — reinit on theme switch
            document.querySelectorAll('[\\@click]').forEach(el => {
                if (el.getAttribute('@click') === 'darkMode = !darkMode') {
                    el.addEventListener('click', () => {
                        setTimeout(() => location.reload(), 100);
                    });
                }
            });
        });
    </script>
@endpush
