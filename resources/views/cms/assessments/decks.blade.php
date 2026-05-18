@extends('cms.layouts.app')
@section('title', 'Assessment Decks')
@section('page-title', 'Assessment Decks')
@section('breadcrumb', 'Assessment Decks')

@section('content')
    <div class="space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-slate-900 dark:text-white">Assessment Decks</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Manage assessment decks, slides and scoring</p>
            </div>
            <div class="flex items-center gap-2">
                @include('cms.partials.export-import', [
                    'exportRoute' => 'cms.assessments.decks.export',
                ])
                <a href="{{ route('cms.assessments.decks.create') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Add Deck
                </a>
            </div>
        </div>

        <div
            class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700">
                <h2 class="font-semibold text-slate-900 dark:text-white">All Decks</h2>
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
