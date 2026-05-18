@extends('cms.layouts.app')

@section('title', 'Roles & Permissions')
@section('page-title', 'Roles & Permissions')
@section('breadcrumb', 'Roles & Permissions')

@section('content')
    <div class="space-y-6" x-data="rolesMatrix()">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-slate-900 dark:text-white">Roles &amp; Permissions</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">
                    {{ $roles->count() }} roles &mdash; {{ $grouped->flatten()->count() }} permissions
                </p>
            </div>
            {{-- Toast feedback --}}
            <div x-show="toast.show" x-cloak x-transition
                :class="toast.ok ?
                    'bg-green-50 border-green-200 text-green-800 dark:bg-green-900/20 dark:border-green-800 dark:text-green-300' :
                    'bg-red-50 border-red-200 text-red-700 dark:bg-red-900/20 dark:border-red-800 dark:text-red-300'"
                class="flex items-center gap-2 px-4 py-2 border rounded-xl text-sm">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        :d="toast.ok ? 'M5 13l4 4L19 7' : 'M6 18L18 6M6 6l12 12'" />
                </svg>
                <span x-text="toast.msg"></span>
            </div>
        </div>

        @if (session('success'))
            <div
                class="flex items-center gap-2 px-4 py-3 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-xl text-green-800 dark:text-green-300 text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- Tabs --}}
        <div class="flex gap-1 border-b border-slate-200 dark:border-slate-700">
            <button @click="tab = 'matrix'"
                :class="tab === 'matrix' ?
                    'border-b-2 border-blue-600 text-blue-600 dark:text-blue-400 dark:border-blue-400' :
                    'text-slate-500 hover:text-slate-700 dark:hover:text-slate-300'"
                class="px-4 py-2.5 text-sm font-medium transition -mb-px">
                Permission Matrix
            </button>
            <button @click="tab = 'users'"
                :class="tab === 'users' ?
                    'border-b-2 border-blue-600 text-blue-600 dark:text-blue-400 dark:border-blue-400' :
                    'text-slate-500 hover:text-slate-700 dark:hover:text-slate-300'"
                class="px-4 py-2.5 text-sm font-medium transition -mb-px">
                User Role Assignment
            </button>
        </div>

        {{-- ── PERMISSION MATRIX TAB ─────────────────────────────────────── --}}
        <div x-show="tab === 'matrix'" x-cloak>
            <div
                class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">

                {{-- Legend --}}
                <div
                    class="px-6 py-3 border-b border-slate-200 dark:border-slate-700 flex flex-wrap items-center gap-4 text-xs text-slate-500 dark:text-slate-400">
                    <span class="flex items-center gap-1.5">
                        <span class="w-4 h-4 rounded bg-blue-600"></span> Granted
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="w-4 h-4 rounded border-2 border-slate-300 dark:border-slate-600"></span> Not granted
                    </span>
                    <span class="flex items-center gap-1.5 ml-auto text-yellow-600 dark:text-yellow-400">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Click checkbox to toggle instantly. Super Admin always has all permissions.
                    </span>
                </div>

                {{-- Scrollable matrix --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-slate-50 dark:bg-slate-800">
                                <th
                                    class="sticky left-0 z-10 bg-slate-50 dark:bg-slate-800 px-4 py-3 text-left font-semibold text-slate-700 dark:text-slate-300 min-w-64 border-r border-slate-200 dark:border-slate-700">
                                    Permission
                                </th>
                                @foreach ($roles as $role)
                                    <th
                                        class="px-3 py-3 text-center font-semibold min-w-32
                                    {{ $role->name === 'Super Admin' ? 'text-purple-700 dark:text-purple-300' : 'text-slate-700 dark:text-slate-300' }}">
                                        {{ $role->name }}
                                        @if ($role->name === 'Super Admin')
                                            <span
                                                class="block text-xs font-normal text-purple-500 dark:text-purple-400">(all)</span>
                                        @endif
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @foreach ($grouped as $resource => $perms)
                                {{-- Group header row --}}
                                <tr class="bg-slate-50/80 dark:bg-slate-800/60">
                                    <td colspan="{{ $roles->count() + 1 }}"
                                        class="px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                        {{ str_replace('-', ' ', $resource) }}
                                    </td>
                                </tr>
                                @foreach ($perms as $perm)
                                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition-colors">
                                        <td
                                            class="sticky left-0 bg-white dark:bg-slate-900 px-4 py-2 font-mono text-xs text-slate-600 dark:text-slate-400 border-r border-slate-100 dark:border-slate-800">
                                            {{ $perm->name }}
                                        </td>
                                        @foreach ($roles as $role)
                                            @php
                                                $isSuperAdmin = $role->name === 'Super Admin';
                                                $hasIt = $isSuperAdmin || $role->permissions->contains('id', $perm->id);
                                            @endphp
                                            <td class="px-3 py-2 text-center">
                                                <input type="checkbox" {{ $hasIt ? 'checked' : '' }}
                                                    {{ $isSuperAdmin ? 'disabled' : '' }}
                                                    @if (!$isSuperAdmin) @change="toggle('{{ $role->name }}', '{{ $perm->name }}', $event.target.checked)" @endif
                                                    class="w-4 h-4 rounded border-slate-300 dark:border-slate-600 text-blue-600 focus:ring-blue-500
                                                       {{ $isSuperAdmin ? 'opacity-40 cursor-not-allowed' : 'cursor-pointer' }}" />
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- ── USER ROLE ASSIGNMENT TAB ──────────────────────────────────── --}}
        <div x-show="tab === 'users'" x-cloak>

            {{-- Search + filter --}}
            <form method="GET" action="{{ route('cms.roles.index') }}" class="flex flex-col sm:flex-row gap-3 mb-4">
                <input type="hidden" name="tab" value="users" />
                <div class="relative flex-1">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z" />
                    </svg>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Search by name or email…"
                        class="w-full pl-9 pr-4 py-2 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>
                <select name="role"
                    class="px-3 py-2 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">All Roles</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->name }}" {{ $filterRole === $role->name ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
                <button type="submit"
                    class="px-4 py-2 text-sm font-medium bg-blue-600 hover:bg-blue-700 text-white rounded-xl transition">
                    Filter
                </button>
                @if ($search || $filterRole)
                    <a href="{{ route('cms.roles.index') }}?tab=users"
                        class="px-4 py-2 text-sm text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-700 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                        Clear
                    </a>
                @endif
            </form>

            <div
                class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-50 dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700">
                            <th class="px-4 py-3 text-left font-semibold text-slate-700 dark:text-slate-300">User</th>
                            <th class="px-4 py-3 text-left font-semibold text-slate-700 dark:text-slate-300">Current Role
                            </th>
                            <th class="px-4 py-3 text-left font-semibold text-slate-700 dark:text-slate-300">Change Role
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse ($users as $user)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-8 h-8 rounded-full bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center text-blue-700 dark:text-blue-300 text-xs font-bold shrink-0">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="font-medium text-slate-900 dark:text-white">{{ $user->name }}</p>
                                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ $user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    @foreach ($user->roles as $r)
                                        <span
                                            class="inline-block px-2 py-0.5 rounded-lg text-xs font-medium
                                        {{ $r->name === 'Super Admin'
                                            ? 'bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-300'
                                            : ($r->name === 'Admin'
                                                ? 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300'
                                                : ($r->name === 'Editor'
                                                    ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-300'
                                                    : ($r->name === 'Manager'
                                                        ? 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300'
                                                        : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400'))) }}">
                                            {{ $r->name }}
                                        </span>
                                    @endforeach
                                    @if ($user->roles->isEmpty())
                                        <span class="text-xs text-slate-400 italic">No role</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <form action="{{ route('cms.roles.users.assign', $user) }}" method="POST"
                                        class="flex items-center gap-2">
                                        @csrf
                                        <select name="role"
                                            class="px-2 py-1.5 text-xs rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                            @foreach ($roles as $r)
                                                <option value="{{ $r->name }}"
                                                    {{ $user->hasRole($r->name) ? 'selected' : '' }}>
                                                    {{ $r->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button type="submit"
                                            class="px-3 py-1.5 text-xs font-medium bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                                            Assign
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3"
                                    class="px-4 py-8 text-center text-sm text-slate-400 dark:text-slate-500">
                                    No users found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                @if ($users->hasPages())
                    <div class="px-4 py-3 border-t border-slate-200 dark:border-slate-700">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        function rolesMatrix() {
            return {
                tab: @json(request('tab', 'matrix') === 'users' ? 'users' : 'matrix'),
                toast: {
                    show: false,
                    ok: true,
                    msg: ''
                },

                showToast(ok, msg) {
                    this.toast = {
                        show: true,
                        ok,
                        msg
                    };
                    setTimeout(() => this.toast.show = false, 3500);
                },

                toggle(role, permission, granted) {
                    fetch(@json(route('cms.roles.permissions.toggle')), {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                                    'content'),
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({
                                role,
                                permission,
                                granted
                            }),
                        })
                        .then(r => r.json())
                        .then(data => {
                            if (data.ok) {
                                this.showToast(true, (granted ? '✓ Granted' : '✗ Revoked') + ': ' + permission + ' → ' +
                                    role);
                            } else {
                                this.showToast(false, 'Failed to update permission.');
                            }
                        })
                        .catch(() => this.showToast(false, 'Network error. Please try again.'));
                }
            };
        }
    </script>
@endpush
