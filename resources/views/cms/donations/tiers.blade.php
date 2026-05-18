@extends('cms.layouts.app')

@section('title', 'Donation Tiers')
@section('page-title', 'Donation Tiers')
@section('breadcrumb', 'Donation Tiers')

@section('content')
    <div class="space-y-5">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-slate-900 dark:text-white">Donation Tiers</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Manage the donation amounts and labels shown to
                    donors</p>
            </div>
            <div class="flex items-center gap-2">
                @include('cms.partials.export-import', [
                    'exportRoute' => 'cms.donations.tiers.export',
                    'importRoute' => 'cms.donations.tiers.import',
                    'importFields' =>
                        'label*, amount*, description, frequency_supported, is_active, display_order',
                ])
                <a href="{{ route('cms.donations.tiers.create') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Add Tier
                </a>
            </div>
        </div>

        <div
            class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between">
                <h2 class="font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                    All Tiers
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
