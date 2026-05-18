@extends('cms.layouts.app')
@section('title', 'Careers')
@section('page-title', 'Careers')
@section('breadcrumb', 'Careers')

@section('content')
    <div class="space-y-6">

        {{-- Flash --}}
        @if (session('success'))
            <div
                class="flex items-center gap-3 px-4 py-3 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-xl text-green-800 dark:text-green-300 text-sm">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div
                class="flex items-center gap-3 px-4 py-3 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl text-red-800 dark:text-red-300 text-sm">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                {{ session('error') }}
            </div>
        @endif

        {{-- Header --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold text-slate-800 dark:text-white">Career Library</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Manage career entries and sync from O*NET</p>
            </div>
            <div class="flex items-center gap-3">

                {{-- O*NET Sync modal trigger --}}
                <div x-data="{ open: false }">
                    <button x-on:click="open = true"
                        class="inline-flex items-center gap-2 px-4 py-2 text-sm text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-700 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        Sync O*NET
                    </button>

                    {{-- Sync modal --}}
                    <div x-show="open" x-on:keydown.escape.window="open = false"
                        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50" style="display:none">
                        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-xl p-6 w-full max-w-sm space-y-4"
                            x-on:click.outside="open = false">
                            <h3 class="text-base font-semibold text-slate-800 dark:text-white">Sync from O*NET</h3>
                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                This will import or update careers from the O*NET Web Services API.
                            </p>
                            <form method="POST" action="{{ route('cms.careers.sync-onet') }}">
                                @csrf
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Max
                                        careers</label>
                                    <input type="number" name="limit" value="50" min="1" max="500"
                                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500">
                                </div>
                                <div class="flex justify-end gap-3">
                                    <button type="button" x-on:click="open = false"
                                        class="px-4 py-2 text-sm text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-700 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                                        Cancel
                                    </button>
                                    <button type="submit"
                                        class="px-5 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium rounded-xl transition">
                                        Start Sync
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                @include('cms.partials.export-import', [
                    'exportRoute' => 'cms.careers.export',
                    'importRoute' => 'cms.careers.import',
                    'importFields' =>
                        'name*, onet_code, slug, education_level, location, salary_range_min, salary_range_max, is_active',
                ])

                <a href="{{ route('cms.careers.create') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium rounded-xl transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    New Career
                </a>
            </div>
        </div>

        {{-- DataTable --}}
        <div
            class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
            <div class="overflow-x-auto p-4">
                {!! $dataTable->table(['class' => 'w-full text-sm text-slate-700 dark:text-slate-300']) !!}
            </div>
        </div>

    </div>
@endsection

@push('scripts')
    {!! $dataTable->scripts() !!}
@endpush
