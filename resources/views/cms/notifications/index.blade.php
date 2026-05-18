@extends('cms.layouts.app')

@section('title', 'Notifications')
@section('page-title', 'Notifications')
@section('breadcrumb', 'All Notifications')

@section('content')
    <div class="space-y-5">

        {{-- Stats --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            @php
                $tiles = [
                    [
                        'label' => 'Total Sent',
                        'value' => $stats['total'],
                        'color' => 'text-blue-600 dark:text-blue-400',
                        'bg' => 'bg-blue-50 dark:bg-blue-900/20',
                    ],
                    [
                        'label' => 'Unread',
                        'value' => $stats['unread'],
                        'color' => 'text-amber-600 dark:text-amber-400',
                        'bg' => 'bg-amber-50 dark:bg-amber-900/20',
                    ],
                    [
                        'label' => 'Sent Today',
                        'value' => $stats['today'],
                        'color' => 'text-green-600 dark:text-green-400',
                        'bg' => 'bg-green-50 dark:bg-green-900/20',
                    ],
                ];
            @endphp
            @foreach ($tiles as $tile)
                <div
                    class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 p-5 shadow-sm">
                    <p class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                        {{ $tile['label'] }}</p>
                    <p class="text-3xl font-bold {{ $tile['color'] }} mt-1">{{ number_format($tile['value']) }}</p>
                </div>
            @endforeach
        </div>

        {{-- DataTable card --}}
        <div
            class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between">
                <h2 class="font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    Notification Log
                </h2>
                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Server-side DataTable
                    </div>
                    @include('cms.partials.export-import', [
                        'exportRoute' => 'cms.notifications.export',
                    ])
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
@endpush
