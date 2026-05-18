@extends('cms.layouts.app')
@section('title', 'Programs')
@section('page-title', 'Programs')
@section('breadcrumb', 'Programs')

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

        {{-- Header --}}
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-800 dark:text-white">Programs</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">All programs</p>
            </div>
            <div class="flex items-center gap-2">
                @include('cms.partials.export-import', [
                    'exportRoute' => 'cms.programs.export',
                    'importRoute' => 'cms.programs.import',
                    'importFields' =>
                        'title*, category, location, age_min, age_max, duration, is_active, display_order',
                ])
                <a href="{{ route('cms.programs.create') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium rounded-xl transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    New Program
                </a>
            </div>
        </div>

        {{-- Filters --}}
        <form method="GET" class="flex flex-wrap gap-3 items-end">
            <input type="text" name="category" value="{{ request('category') }}" placeholder="Category…"
                class="rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition w-40">
            <select name="is_active"
                class="rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 transition">
                <option value="">Any Status</option>
                <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Active</option>
                <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Inactive</option>
            </select>
            <button type="submit"
                class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm rounded-xl transition">Filter</button>
            @if (request()->hasAny(['category', 'is_active']))
                <a href="{{ route('cms.programs.index') }}"
                    class="px-4 py-2 text-sm text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-700 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800 transition">Clear</a>
            @endif
        </form>

        {{-- DataTable --}}
        <div
            class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
            <div class="p-6 overflow-x-auto">
                {!! $dataTable->table(['class' => 'w-full text-sm text-left']) !!}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {!! $dataTable->scripts() !!}
@endpush
