@extends('cms.layouts.app')

@section('title', 'Donations')
@section('page-title', 'Donations')
@section('breadcrumb', 'All Donations')

@section('content')
    <div class="space-y-5">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-slate-900 dark:text-white">Donation Management</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">View and refund incoming donations</p>
            </div>
            <div class="flex items-center gap-2">
                @include('cms.partials.export-import', [
                    'exportRoute' => 'cms.donations.export',
                ])
                <a href="{{ route('cms.donations.tiers.index') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-lg
                           bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300
                           hover:bg-slate-200 dark:hover:bg-slate-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                    Manage Tiers
                </a>
            </div>
        </div>

        <div
            class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between">
                <h2 class="font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    All Donations
                </h2>
                <span class="text-xs text-slate-500 dark:text-slate-400">Server-side DataTable</span>
            </div>
            <div class="p-6 overflow-x-auto">
                {!! $dataTable->table(['class' => 'w-full text-sm text-left']) !!}
            </div>
        </div>

    </div>
@endsection

@push('scripts')
    {!! $dataTable->scripts() !!}
@endpush
