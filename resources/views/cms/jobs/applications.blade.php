@extends('cms.layouts.app')
@section('title', 'Job Applications')
@section('page-title', 'Job Applications')
@section('breadcrumb', 'Applications')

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
                <h2 class="text-xl font-bold text-slate-800 dark:text-white">Applications</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">All applications</p>
            </div>
            <div class="flex items-center gap-2">
                @include('cms.partials.export-import', [
                    'exportRoute' => 'cms.jobs.applications.export',
                ])
                <a href="{{ route('cms.jobs.index') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 text-sm text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-700 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                    ← Back to Jobs
                </a>
            </div>
        </div>

        {{-- Filters --}}
        <form method="GET" class="flex flex-wrap gap-3 items-end">
            <select name="job_id"
                class="rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 transition">
                <option value="">All Jobs</option>
                @foreach ($jobs as $job)
                    <option value="{{ $job->id }}" {{ request('job_id') == $job->id ? 'selected' : '' }}>
                        {{ $job->title }}</option>
                @endforeach
            </select>
            <select name="status"
                class="rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 transition">
                <option value="">All Statuses</option>
                @foreach (['pending', 'reviewed', 'shortlisted', 'interviewed', 'accepted', 'rejected'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}
                    </option>
                @endforeach
            </select>
            <button type="submit"
                class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm rounded-xl transition">Filter</button>
            @if (request()->hasAny(['job_id', 'status']))
                <a href="{{ route('cms.jobs.applications') }}"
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
