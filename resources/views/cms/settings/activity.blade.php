@extends('cms.layouts.app')

@section('title', 'Activity Log')
@section('page-title', 'Activity Log')
@section('breadcrumb', 'Activity Log')

@section('content')
    <div class="space-y-5">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-slate-900 dark:text-white">Activity Log</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">All CMS mutations — who changed what and when.
                </p>
            </div>
            <div class="text-sm text-slate-500 dark:text-slate-400">
                {{ number_format($logs->total()) }} entries
            </div>
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('cms.settings.activity') }}"
            class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-3">

                {{-- Search --}}
                <div class="relative xl:col-span-2">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z" />
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search description…"
                        class="w-full pl-9 pr-4 py-2 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>

                {{-- Causer user --}}
                <select name="user_id"
                    class="px-3 py-2 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">All Users</option>
                    @foreach ($causerUsers as $id => $name)
                        <option value="{{ $id }}" {{ request('user_id') == $id ? 'selected' : '' }}>
                            {{ $name }}</option>
                    @endforeach
                </select>

                {{-- Model type --}}
                <select name="model"
                    class="px-3 py-2 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">All Models</option>
                    @foreach ($modelTypes as $m)
                        <option value="{{ $m }}" {{ request('model') === $m ? 'selected' : '' }}>
                            {{ $m }}</option>
                    @endforeach
                </select>

                {{-- Event type --}}
                <select name="event"
                    class="px-3 py-2 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">All Events</option>
                    @foreach ($events as $ev)
                        <option value="{{ $ev }}" {{ request('event') === $ev ? 'selected' : '' }}>
                            {{ ucfirst($ev) }}</option>
                    @endforeach
                </select>

                {{-- Date from --}}
                <input type="date" name="from" value="{{ request('from') }}"
                    class="px-3 py-2 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500" />

                {{-- Date to --}}
                <input type="date" name="to" value="{{ request('to') }}"
                    class="px-3 py-2 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500" />

                {{-- Buttons --}}
                <div class="flex gap-2 sm:col-span-2 lg:col-span-3 xl:col-span-6">
                    <button type="submit"
                        class="px-4 py-2 text-sm font-medium bg-blue-600 hover:bg-blue-700 text-white rounded-xl transition">
                        Filter
                    </button>
                    @if (request()->hasAny(['search', 'user_id', 'model', 'event', 'from', 'to']))
                        <a href="{{ route('cms.settings.activity') }}"
                            class="px-4 py-2 text-sm text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-700 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                            Clear
                        </a>
                    @endif
                </div>
            </div>
        </form>

        {{-- Log table --}}
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden"
            x-data="{ expanded: {} }">

            @if ($logs->isEmpty())
                <div class="p-12 text-center text-sm text-slate-400 dark:text-slate-500">
                    <svg class="w-12 h-12 mx-auto mb-3 text-slate-200 dark:text-slate-700" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    No activity log entries found.
                </div>
            @else
                <table class="w-full text-sm">
                    <thead>
                        <tr
                            class="bg-slate-50 dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400">
                            <th class="px-4 py-3 text-left font-semibold w-36">When</th>
                            <th class="px-4 py-3 text-left font-semibold">Who</th>
                            <th class="px-4 py-3 text-left font-semibold w-24">Event</th>
                            <th class="px-4 py-3 text-left font-semibold">Subject</th>
                            <th class="px-4 py-3 text-left font-semibold">Description</th>
                            <th class="px-4 py-3 text-center font-semibold w-16">Diff</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach ($logs as $log)
                            @php
                                $props = $log->properties ?? collect();
                                $attrs = $props->get('attributes', []);
                                $old = $props->get('old', []);
                                $hasDiff = !empty($old) && !empty($attrs);
                                $diffKey = 'diff-' . $log->id;
                                $eventColor = match ($log->event) {
                                    'created' => 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-300',
                                    'updated' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300',
                                    'deleted' => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-300',
                                    default => 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400',
                                };
                                $subjectModel = class_basename($log->subject_type ?? '');
                            @endphp
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition-colors">

                                {{-- When --}}
                                <td class="px-4 py-3 text-xs text-slate-500 dark:text-slate-400 whitespace-nowrap">
                                    <span title="{{ $log->created_at->toDateTimeString() }}">
                                        {{ $log->created_at->diffForHumans() }}
                                    </span>
                                    <span class="block text-slate-400 dark:text-slate-600 text-[10px]">
                                        {{ $log->created_at->format('d M Y H:i') }}
                                    </span>
                                </td>

                                {{-- Who --}}
                                <td class="px-4 py-3">
                                    @if ($log->causer)
                                        <div class="flex items-center gap-2">
                                            <div
                                                class="w-6 h-6 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 text-[10px] font-bold flex items-center justify-center shrink-0">
                                                {{ strtoupper(substr($log->causer->name, 0, 1)) }}
                                            </div>
                                            <span
                                                class="text-slate-700 dark:text-slate-300 text-xs font-medium">{{ $log->causer->name }}</span>
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400 italic">System</span>
                                    @endif
                                </td>

                                {{-- Event --}}
                                <td class="px-4 py-3">
                                    <span
                                        class="inline-block px-2 py-0.5 rounded-lg text-xs font-medium {{ $eventColor }}">
                                        {{ ucfirst($log->event ?? '—') }}
                                    </span>
                                </td>

                                {{-- Subject --}}
                                <td class="px-4 py-3 text-xs">
                                    <span class="font-medium text-slate-700 dark:text-slate-300">{{ $subjectModel }}</span>
                                    @if ($log->subject_id)
                                        <span class="text-slate-400 dark:text-slate-600"> #{{ $log->subject_id }}</span>
                                    @endif
                                </td>

                                {{-- Description --}}
                                <td class="px-4 py-3 text-xs text-slate-600 dark:text-slate-400 max-w-xs truncate">
                                    {{ $log->description }}
                                </td>

                                {{-- Diff toggle --}}
                                <td class="px-4 py-3 text-center">
                                    @if ($hasDiff)
                                        <button type="button"
                                            @click="expanded['{{ $diffKey }}'] = !expanded['{{ $diffKey }}']"
                                            class="inline-flex items-center justify-center w-7 h-7 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800 transition"
                                            :class="expanded['{{ $diffKey }}'] &&
                                                'bg-blue-50 border-blue-300 text-blue-600 dark:bg-blue-900/20'"
                                            title="View changes">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 5l7 7-7 7" />
                                            </svg>
                                        </button>
                                    @else
                                        <span class="text-slate-300 dark:text-slate-700 text-xs">—</span>
                                    @endif
                                </td>
                            </tr>

                            {{-- Diff row --}}
                            @if ($hasDiff)
                                <tr x-show="expanded['{{ $diffKey }}']" x-cloak
                                    class="bg-slate-50/80 dark:bg-slate-800/40 border-b border-slate-100 dark:border-slate-800">
                                    <td colspan="6" class="px-6 py-3">
                                        <div
                                            class="rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden text-xs font-mono">
                                            <div class="grid grid-cols-2 divide-x divide-slate-200 dark:divide-slate-700">
                                                <div class="p-3">
                                                    <p
                                                        class="text-xs font-sans font-semibold text-red-600 dark:text-red-400 mb-2 uppercase tracking-wide">
                                                        Old values</p>
                                                    @foreach ($old as $key => $val)
                                                        @if (isset($attrs[$key]) && $attrs[$key] != $val)
                                                            <div class="flex gap-2 py-0.5">
                                                                <span
                                                                    class="text-slate-500 shrink-0 w-32 truncate">{{ $key }}</span>
                                                                <span
                                                                    class="text-red-600 dark:text-red-400 truncate">{{ is_array($val) ? json_encode($val) : $val }}</span>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                                <div class="p-3">
                                                    <p
                                                        class="text-xs font-sans font-semibold text-green-600 dark:text-green-400 mb-2 uppercase tracking-wide">
                                                        New values</p>
                                                    @foreach ($attrs as $key => $val)
                                                        @if (isset($old[$key]) && $old[$key] != $val)
                                                            <div class="flex gap-2 py-0.5">
                                                                <span
                                                                    class="text-slate-500 shrink-0 w-32 truncate">{{ $key }}</span>
                                                                <span
                                                                    class="text-green-600 dark:text-green-400 truncate">{{ is_array($val) ? json_encode($val) : $val }}</span>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>

                @if ($logs->hasPages())
                    <div class="px-4 py-3 border-t border-slate-200 dark:border-slate-700">
                        {{ $logs->links() }}
                    </div>
                @endif
            @endif
        </div>

    </div>
@endsection
