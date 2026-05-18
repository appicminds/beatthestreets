@extends('cms.layouts.app')
@section('title', 'Contact Submissions')
@section('page-title', 'Contact Submissions')
@section('breadcrumb', 'Contacts')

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

        {{-- Filters card --}}
        <div
            class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 space-y-4">

            <div class="flex items-center justify-between flex-wrap gap-3">
                {{-- Status tabs --}}
                <div class="flex flex-wrap gap-2">
                    @php
                        $statuses = [
                            '' => 'All',
                            'new' => 'New',
                            'read' => 'Read',
                            'replied' => 'Replied',
                            'archived' => 'Archived',
                        ];
                        $activeStatus = request('status', '');
                    @endphp
                    @foreach ($statuses as $key => $label)
                        <a href="{{ request()->fullUrlWithQuery(['status' => $key ?: null, 'page' => null]) }}"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-medium transition
                           {{ $activeStatus === $key ? 'bg-brand-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700' }}">
                            {{ $label }}
                            @if ($key && isset($counts[$key]) && $counts[$key] > 0)
                                <span
                                    class="inline-flex items-center justify-center w-5 h-5 text-xs rounded-full
                                     {{ $activeStatus === $key ? 'bg-white/20 text-white' : 'bg-slate-300 dark:bg-slate-600 text-slate-700 dark:text-slate-300' }}">
                                    {{ $counts[$key] }}
                                </span>
                            @endif
                        </a>
                    @endforeach
                </div>
                @include('cms.partials.export-import', [
                    'exportRoute' => 'cms.contacts.export',
                ])
            </div>

            {{-- Date range --}}
            <form method="GET" class="flex flex-wrap items-center gap-3">
                <input type="hidden" name="status" value="{{ request('status') }}">
                <input type="date" name="from" value="{{ request('from') }}"
                    class="rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm">
                <input type="date" name="to" value="{{ request('to') }}"
                    class="rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm">
                <button type="submit"
                    class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-lg text-sm font-medium transition">
                    Filter
                </button>
                @if (request()->hasAny(['from', 'to']))
                    <a href="{{ route('cms.contacts.index', ['status' => request('status')]) }}"
                        class="px-3 py-2 text-sm text-slate-500 hover:text-slate-700 dark:hover:text-slate-300">
                        Clear
                    </a>
                @endif
            </form>
        </div>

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
