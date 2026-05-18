@extends('cms.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    @php
        $periodLabels = [
            'today' => 'Today',
            'week' => 'Last 7 Days',
            'month' => 'This Month',
            'year' => 'This Year',
            'custom' => 'Custom',
        ];
        $activePeriodLabel = $periodLabels[$period] ?? 'This Month';
    @endphp

    <div class="space-y-6">

        {{-- Welcome banner --}}
        <div
            class="relative overflow-hidden bg-gradient-to-r from-brand-800 to-blue-600 rounded-2xl p-6 text-white shadow-xl">
            <div class="relative z-10">
                <h2 class="text-xl font-bold">Welcome back, {{ auth()->user()->name }} 👋</h2>
                <p class="text-blue-200 text-sm mt-1">Here's what's happening at Beat the Streets today.</p>
            </div>
            <div class="absolute right-6 top-1/2 -translate-y-1/2 opacity-10">
                <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3z" />
                    <path
                        d="M3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z" />
                </svg>
            </div>
        </div>

        {{-- ── Date Filter ─────────────────────────────────────────────────────── --}}
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 p-4 shadow-sm"
            x-data="{ showCustom: {{ $period === 'custom' ? 'true' : 'false' }} }">
            <div class="flex flex-wrap items-center gap-2">
                <span
                    class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider mr-1">Period:</span>

                @foreach (['today' => 'Today', 'week' => 'Last 7 Days', 'month' => 'This Month', 'year' => 'This Year'] as $key => $label)
                    <a href="{{ route('cms.dashboard', ['period' => $key]) }}"
                        class="px-3 py-1.5 rounded-lg text-sm font-medium transition-colors
                              {{ $period === $key
                                  ? 'bg-brand-600 text-white shadow-sm'
                                  : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-700' }}">
                        {{ $label }}
                    </a>
                @endforeach

                <button type="button" x-on:click="showCustom = !showCustom"
                    class="px-3 py-1.5 rounded-lg text-sm font-medium transition-colors
                               {{ $period === 'custom'
                                   ? 'bg-brand-600 text-white shadow-sm'
                                   : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-700' }}">
                    Custom Range
                </button>

                @if ($period !== 'month')
                    <span class="ml-auto text-xs text-slate-500 dark:text-slate-400">
                        Showing: <strong class="text-slate-700 dark:text-slate-300">{{ $activePeriodLabel }}</strong>
                        @if ($period === 'custom' && $dateFrom && $dateTo)
                            ({{ \Carbon\Carbon::parse($dateFrom)->format('M d') }} –
                            {{ \Carbon\Carbon::parse($dateTo)->format('M d, Y') }})
                        @endif
                    </span>
                @endif
            </div>

            {{-- Custom date range form --}}
            <div x-show="showCustom" x-cloak class="mt-3 pt-3 border-t border-slate-200 dark:border-slate-700">
                <form method="GET" action="{{ route('cms.dashboard') }}" class="flex flex-wrap gap-3 items-end">
                    <input type="hidden" name="period" value="custom">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">From</label>
                        <input type="date" name="from" value="{{ $dateFrom }}"
                            class="px-3 py-1.5 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:ring-2 focus:ring-brand-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">To</label>
                        <input type="date" name="to" value="{{ $dateTo }}"
                            class="px-3 py-1.5 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:ring-2 focus:ring-brand-500 focus:outline-none">
                    </div>
                    <button type="submit"
                        class="px-4 py-1.5 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium rounded-lg transition-colors">
                        Apply
                    </button>
                </form>
            </div>
        </div>

        {{-- ── Stat Tiles ──────────────────────────────────────────────────────── --}}
        @php
            $statTiles = [
                [
                    'label' => 'Total Users',
                    'value' => number_format($tiles['users']['total']),
                    'sub' =>
                        'Active: ' .
                        number_format($tiles['users']['active']) .
                        ' · Inactive: ' .
                        number_format($tiles['users']['inactive']),
                    'color' => 'blue',
                    'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197',
                ],
                [
                    'label' => 'New Signups',
                    'value' => number_format($tiles['users']['new_signups']),
                    'sub' => 'In selected period',
                    'color' => 'green',
                    'icon' => 'M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z',
                ],
                [
                    'label' => 'Active Jobs',
                    'value' => number_format($tiles['jobs']['active']),
                    'sub' => 'Applications: ' . number_format($tiles['jobs']['new_applications']),
                    'color' => 'indigo',
                    'icon' =>
                        'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
                ],
                [
                    'label' => 'Upcoming Events',
                    'value' => number_format($tiles['events']['upcoming']),
                    'sub' => 'Registrations: ' . number_format($tiles['events']['new_registrations']),
                    'color' => 'purple',
                    'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
                ],
                [
                    'label' => 'Assessments Done',
                    'value' => number_format($tiles['assessments']['completed']),
                    'sub' => 'In selected period',
                    'color' => 'teal',
                    'icon' =>
                        'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4',
                ],
                [
                    'label' => 'Donations',
                    'value' => '$' . number_format($tiles['donations']['total_amount'], 2),
                    'sub' => 'Recurring: ' . number_format($tiles['donations']['recurring_subscribers']),
                    'color' => 'rose',
                    'icon' =>
                        'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z',
                ],
                [
                    'label' => 'Active Programs',
                    'value' => number_format($tiles['programs']['active']),
                    'sub' => 'Currently running',
                    'color' => 'yellow',
                    'icon' =>
                        'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
                ],
                [
                    'label' => 'Unread Contacts',
                    'value' => number_format($tiles['contacts']['unread']),
                    'sub' => 'Awaiting response',
                    'color' => 'orange',
                    'icon' =>
                        'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
                ],
                [
                    'label' => 'Notifications Sent',
                    'value' => number_format($tiles['notifications']['sent']),
                    'sub' => 'In selected period',
                    'color' => 'amber',
                    'icon' =>
                        'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9',
                ],
            ];
            $colorMap = [
                'blue' => [
                    'bg' => 'bg-blue-50 dark:bg-blue-900/20',
                    'text' => 'text-blue-600 dark:text-blue-400',
                    'border' => 'border-blue-200 dark:border-blue-800',
                ],
                'green' => [
                    'bg' => 'bg-green-50 dark:bg-green-900/20',
                    'text' => 'text-green-600 dark:text-green-400',
                    'border' => 'border-green-200 dark:border-green-800',
                ],
                'indigo' => [
                    'bg' => 'bg-indigo-50 dark:bg-indigo-900/20',
                    'text' => 'text-indigo-600 dark:text-indigo-400',
                    'border' => 'border-indigo-200 dark:border-indigo-800',
                ],
                'purple' => [
                    'bg' => 'bg-purple-50 dark:bg-purple-900/20',
                    'text' => 'text-purple-600 dark:text-purple-400',
                    'border' => 'border-purple-200 dark:border-purple-800',
                ],
                'teal' => [
                    'bg' => 'bg-teal-50 dark:bg-teal-900/20',
                    'text' => 'text-teal-600 dark:text-teal-400',
                    'border' => 'border-teal-200 dark:border-teal-800',
                ],
                'rose' => [
                    'bg' => 'bg-rose-50 dark:bg-rose-900/20',
                    'text' => 'text-rose-600 dark:text-rose-400',
                    'border' => 'border-rose-200 dark:border-rose-800',
                ],
                'yellow' => [
                    'bg' => 'bg-yellow-50 dark:bg-yellow-900/20',
                    'text' => 'text-yellow-600 dark:text-yellow-400',
                    'border' => 'border-yellow-200 dark:border-yellow-800',
                ],
                'orange' => [
                    'bg' => 'bg-orange-50 dark:bg-orange-900/20',
                    'text' => 'text-orange-600 dark:text-orange-400',
                    'border' => 'border-orange-200 dark:border-orange-800',
                ],
                'amber' => [
                    'bg' => 'bg-amber-50 dark:bg-amber-900/20',
                    'text' => 'text-amber-600 dark:text-amber-400',
                    'border' => 'border-amber-200 dark:border-amber-800',
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            @foreach ($statTiles as $tile)
                @php $c = $colorMap[$tile['color']]; @endphp
                <div
                    class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 p-5 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p
                                class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider truncate">
                                {{ $tile['label'] }}</p>
                            <p class="text-2xl font-bold text-slate-900 dark:text-white mt-1 truncate">{{ $tile['value'] }}
                            </p>
                            @if (!empty($tile['sub']))
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 truncate">{{ $tile['sub'] }}</p>
                            @endif
                        </div>
                        <div
                            class="w-11 h-11 shrink-0 rounded-xl flex items-center justify-center {{ $c['bg'] }} {{ $c['border'] }} border">
                            <svg class="w-5 h-5 {{ $c['text'] }}" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="{{ $tile['icon'] }}" />
                            </svg>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- ── Charts ──────────────────────────────────────────────────────────── --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            {{-- User Signups Line Chart --}}
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 p-5 shadow-sm">
                <h3 class="text-sm font-semibold text-slate-700 dark:text-slate-300 mb-4">New User Signups</h3>
                <div class="relative h-48">
                    <canvas id="signupsChart"></canvas>
                </div>
            </div>

            {{-- Donation Revenue Bar Chart --}}
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 p-5 shadow-sm">
                <h3 class="text-sm font-semibold text-slate-700 dark:text-slate-300 mb-4">Donation Revenue</h3>
                <div class="relative h-48">
                    <canvas id="donationsChart"></canvas>
                </div>
            </div>

            {{-- Activity Log Chart --}}
            <div
                class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 p-5 shadow-sm lg:col-span-2">
                <h3 class="text-sm font-semibold text-slate-700 dark:text-slate-300 mb-4">CMS Activity</h3>
                <div class="relative h-48">
                    <canvas id="activityChart"></canvas>
                </div>
            </div>

        </div>

        {{-- ── Bottom: Quick Actions + Recent Activity ────────────────────────── --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Quick Actions --}}
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 p-5 shadow-sm">
                <h3 class="text-sm font-semibold text-slate-700 dark:text-slate-300 mb-4">Quick Actions</h3>
                <div class="space-y-2">
                    @php
                        $actions = [
                            [
                                'label' => 'Manage Users',
                                'icon' =>
                                    'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197',
                                'route' => 'cms.users.index',
                                'color' => 'blue',
                            ],
                            [
                                'label' => 'Post a Job',
                                'icon' =>
                                    'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
                                'route' => 'cms.jobs.create',
                                'color' => 'indigo',
                            ],
                            [
                                'label' => 'Create Event',
                                'icon' =>
                                    'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
                                'route' => 'cms.events.create',
                                'color' => 'purple',
                            ],
                            [
                                'label' => 'Add Career',
                                'icon' =>
                                    'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
                                'route' => 'cms.careers.create',
                                'color' => 'teal',
                            ],
                            [
                                'label' => 'Contact Inbox',
                                'icon' =>
                                    'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
                                'route' => 'cms.contacts.index',
                                'color' => 'orange',
                            ],
                            [
                                'label' => 'Send Announcement',
                                'icon' =>
                                    'M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z',
                                'route' => 'cms.notifications.index',
                                'color' => 'amber',
                            ],
                        ];
                    @endphp
                    @foreach ($actions as $action)
                        @php
                            $actionColor = match ($action['color']) {
                                'blue'
                                    => 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 group-hover:bg-blue-100',
                                'indigo'
                                    => 'bg-indigo-50 dark:bg-indigo-900/20 text-indigo-600 dark:text-indigo-400 group-hover:bg-indigo-100',
                                'purple'
                                    => 'bg-purple-50 dark:bg-purple-900/20 text-purple-600 dark:text-purple-400 group-hover:bg-purple-100',
                                'teal'
                                    => 'bg-teal-50 dark:bg-teal-900/20 text-teal-600 dark:text-teal-400 group-hover:bg-teal-100',
                                'orange'
                                    => 'bg-orange-50 dark:bg-orange-900/20 text-orange-600 dark:text-orange-400 group-hover:bg-orange-100',
                                'amber'
                                    => 'bg-amber-50 dark:bg-amber-900/20 text-amber-600 dark:text-amber-400 group-hover:bg-amber-100',
                                default
                                    => 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 group-hover:bg-slate-200',
                            };
                        @endphp
                        <a href="{{ route($action['route']) }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800 transition group">
                            <div
                                class="w-8 h-8 rounded-lg flex items-center justify-center transition {{ $actionColor }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="{{ $action['icon'] }}" />
                                </svg>
                            </div>
                            <span
                                class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ $action['label'] }}</span>
                            <svg class="w-4 h-4 text-slate-400 ml-auto opacity-0 group-hover:opacity-100 transition"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Recent Activity Feed --}}
            <div
                class="lg:col-span-2 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 p-5 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-semibold text-slate-700 dark:text-slate-300">Recent Activity</h3>
                    <a href="{{ route('filament.admin.resources.activity-log.activity-logs.index') }}"
                        class="text-xs text-brand-600 dark:text-brand-400 hover:underline">View all →</a>
                </div>

                @if ($recent->isEmpty())
                    <p class="text-sm text-slate-500 dark:text-slate-400 text-center py-8">No activity recorded yet.</p>
                @else
                    <div class="space-y-3">
                        @foreach ($recent as $log)
                            @php
                                $eventColor = match ($log->event) {
                                    'created' => 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400',
                                    'updated' => 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400',
                                    'deleted' => 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400',
                                    default => 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400',
                                };
                            @endphp
                            <div class="flex items-start gap-3">
                                <div
                                    class="w-7 h-7 rounded-full bg-slate-200 dark:bg-slate-700 flex items-center justify-center shrink-0 text-xs font-bold text-slate-600 dark:text-slate-300">
                                    {{ strtoupper(substr($log->causer?->name ?? 'S', 0, 1)) }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span
                                            class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ $log->causer?->name ?? 'System' }}</span>
                                        @if ($log->event)
                                            <span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium {{ $eventColor }}">{{ $log->event }}</span>
                                        @endif
                                        @if ($log->subject_type)
                                            <span
                                                class="text-xs text-slate-500 dark:text-slate-400">{{ class_basename($log->subject_type) }}</span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 truncate">
                                        {{ $log->description }}</p>
                                </div>
                                <span
                                    class="text-xs text-slate-400 dark:text-slate-500 shrink-0 whitespace-nowrap">{{ $log->created_at->diffForHumans() }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>

    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        (function() {
            const isDark = () => document.documentElement.classList.contains('dark');
            const gridColor = () => isDark() ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.06)';
            const labelColor = () => isDark() ? '#94a3b8' : '#64748b';
            const fontFamily = "'Inter', system-ui, sans-serif";

            const chartDefaults = {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false
                    },
                },
                scales: {
                    x: {
                        grid: {
                            color: gridColor()
                        },
                        ticks: {
                            color: labelColor(),
                            font: {
                                family: fontFamily,
                                size: 11
                            },
                            maxTicksLimit: 10
                        }
                    },
                    y: {
                        grid: {
                            color: gridColor()
                        },
                        ticks: {
                            color: labelColor(),
                            font: {
                                family: fontFamily,
                                size: 11
                            }
                        },
                        beginAtZero: true
                    },
                },
            };

            // Signups line chart
            const signupLabels = @json($signups['labels']);
            const signupData = @json($signups['data']);
            new Chart(document.getElementById('signupsChart'), {
                type: 'line',
                data: {
                    labels: signupLabels,
                    datasets: [{
                        label: 'New Signups',
                        data: signupData,
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59,130,246,0.1)',
                        fill: true,
                        tension: 0.4,
                        pointRadius: 3,
                        pointHoverRadius: 5,
                    }],
                },
                options: JSON.parse(JSON.stringify(chartDefaults)),
            });

            // Donations bar chart
            const donationLabels = @json($donations['labels']);
            const donationData = @json($donations['data']);
            new Chart(document.getElementById('donationsChart'), {
                type: 'bar',
                data: {
                    labels: donationLabels,
                    datasets: [{
                        label: 'Revenue ($)',
                        data: donationData,
                        backgroundColor: 'rgba(244,63,94,0.7)',
                        borderColor: '#f43f5e',
                        borderWidth: 1,
                        borderRadius: 4,
                    }],
                },
                options: JSON.parse(JSON.stringify(chartDefaults)),
            });

            // Activity line chart
            const activityLabels = @json($activity['labels']);
            const activityData = @json($activity['data']);
            new Chart(document.getElementById('activityChart'), {
                type: 'line',
                data: {
                    labels: activityLabels,
                    datasets: [{
                        label: 'Activity Events',
                        data: activityData,
                        borderColor: '#8b5cf6',
                        backgroundColor: 'rgba(139,92,246,0.08)',
                        fill: true,
                        tension: 0.4,
                        pointRadius: 2,
                        pointHoverRadius: 5,
                    }],
                },
                options: {
                    ...JSON.parse(JSON.stringify(chartDefaults)),
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false
                        },
                    },
                },
            });
        })();
    </script>
@endpush
