@extends('cms.layouts.app')
@section('title', 'Event Registrations')
@section('page-title', 'Event Registrations')
@section('breadcrumb', 'Registrations')

@section('content')
    <div class="space-y-6">

        @if (session('success'))
            <div
                class="flex items-center gap-3 px-4 py-3 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-xl text-green-800 dark:text-green-300 text-sm">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-800 dark:text-white">Event Registrations</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">All registrations across all events</p>
            </div>
            <div class="flex items-center gap-2">
                @include('cms.partials.export-import', [
                    'exportRoute' => 'cms.events.registrations.export',
                ])
                <a href="{{ route('cms.events.index') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 text-slate-700 dark:text-slate-300 text-sm font-medium rounded-xl transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Back to Events
                </a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {!! $dataTable->scripts() !!}
@endpush
