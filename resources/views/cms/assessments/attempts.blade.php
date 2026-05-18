@extends('cms.layouts.app')
@section('title', 'Assessment Attempts')
@section('page-title', 'Assessment Attempts')
@section('breadcrumb', 'Attempts')

@section('content')
    <div class="space-y-5">
        <div>
            <h1 class="text-xl font-bold text-slate-900 dark:text-white">Assessment Attempts</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">View all user assessment attempts and their status
            </p>
        </div>

        <div
            class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700">
                <h2 class="font-semibold text-slate-900 dark:text-white">All Attempts</h2>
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
