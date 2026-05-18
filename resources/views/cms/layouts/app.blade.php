<!DOCTYPE html>
<html lang="en" class="h-full" x-data="{ darkMode: localStorage.getItem('theme') === 'dark', sidebarOpen: false }" x-init="$watch('darkMode', v => localStorage.setItem('theme', v ? 'dark' : 'light'))" :class="{ 'dark': darkMode }">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'CMS') — Beat the Streets</title>

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#1d4ed8',
                            700: '#1e40af',
                            800: '#1e3a8a',
                            900: '#172554',
                        },
                        accent: {
                            300: '#fde047',
                            400: '#facc15',
                            500: '#eab308',
                            600: '#ca8a04',
                        },
                    },
                },
            },
        }
    </script>

    {{-- Alpine.js --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- jQuery --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    {{-- DataTables --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.tailwindcss.css" />
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.tailwindcss.js"></script>

    {{-- DataTables Buttons --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.0.2/css/buttons.tailwindcss.css" />
    <script src="https://cdn.datatables.net/buttons/3.0.2/js/dataTables.buttons.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.0.2/js/buttons.html5.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.0.2/js/buttons.print.js"></script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #3b82f6;
            border-radius: 3px;
        }

        /* DataTable dark overrides */
        .dark table.dataTable thead th,
        .dark table.dataTable thead td {
            background-color: #1e293b;
            color: #e2e8f0;
            border-color: #334155;
        }

        .dark table.dataTable tbody tr {
            background-color: #0f172a;
            color: #cbd5e1;
        }

        .dark table.dataTable tbody tr:hover {
            background-color: #1e293b !important;
        }

        .dark table.dataTable tbody td {
            border-color: #1e293b;
        }

        .dark .dt-paging .dt-paging-button {
            color: #94a3b8 !important;
        }

        .dark .dt-paging .dt-paging-button.current {
            background: #1d4ed8 !important;
            color: #fff !important;
        }

        .dark .dt-search input,
        .dark .dt-length select {
            background-color: #1e293b;
            border-color: #334155;
            color: #e2e8f0;
        }

        /* Badge helpers */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 2px 10px;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-success {
            background-color: #dcfce7;
            color: #166534;
        }

        .badge-warning {
            background-color: #fef9c3;
            color: #854d0e;
        }

        .badge-danger {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .dark .badge-success {
            background-color: #14532d;
            color: #86efac;
        }

        .dark .badge-warning {
            background-color: #713f12;
            color: #fde047;
        }

        .dark .badge-danger {
            background-color: #7f1d1d;
            color: #fca5a5;
        }
    </style>

    @stack('styles')
</head>

<body
    class="h-full bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-200 antialiased transition-colors duration-200">

    {{-- ── Mobile overlay ─────────────────────────────────────────────────────────── --}}
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-20 bg-black/50 lg:hidden">
    </div>

    <div class="flex h-full min-h-screen">

        {{-- ── Sidebar ──────────────────────────────────────────────────────────────── --}}
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-30 w-64 flex flex-col
                  bg-brand-900 dark:bg-slate-900
                  shadow-2xl transition-transform duration-300 ease-in-out
                  lg:relative lg:translate-x-0 lg:flex">

            {{-- Logo --}}
            <div class="flex items-center gap-3 px-6 py-5 border-b border-brand-800 dark:border-slate-700">
                <div class="w-9 h-9 bg-accent-400 rounded-lg flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-brand-900" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 12l-3-3 1.4-1.4L9 9.2l5.6-5.6L16 5l-7 7z" />
                    </svg>
                </div>
                <div>
                    <div class="font-bold text-white text-sm leading-tight">Beat the Streets</div>
                    <div class="text-brand-300 text-xs">CMS Panel</div>
                </div>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-0.5 text-sm">

                {{-- ── Overview ────────────────────────────────────────────── --}}
                <x-cms-nav-link route="cms.dashboard" label="Dashboard" active-pattern="cms.dashboard*">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </x-cms-nav-link>

                {{-- ── Users & Access ───────────────────────────────────────── --}}
                <p
                    class="px-3 pt-5 pb-1.5 text-brand-400 dark:text-slate-500 text-xs font-semibold uppercase tracking-wider">
                    Users &amp; Access</p>

                <x-cms-nav-link route="cms.users.index" label="Users" active-pattern="cms.users*">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </x-cms-nav-link>

                <x-cms-nav-link route="cms.roles.index" label="Roles &amp; Permissions" active-pattern="cms.roles*">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </x-cms-nav-link>

                {{-- ── Content ────────────────────────────────────────────── --}}
                <p
                    class="px-3 pt-5 pb-1.5 text-brand-400 dark:text-slate-500 text-xs font-semibold uppercase tracking-wider">
                    Content</p>

                <x-cms-nav-link route="cms.pages.index" label="Pages / Builder" active-pattern="cms.pages.index">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </x-cms-nav-link>

                <x-cms-nav-link href="{{ route('cms.pages.index', ['tab' => 'posts']) }}" label="Posts"
                    active-pattern="cms.pages.posts*">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                </x-cms-nav-link>

                <x-cms-nav-link href="{{ route('cms.pages.index', ['tab' => 'categories']) }}" label="Post Categories"
                    active-pattern="cms.pages.post-categories*">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                </x-cms-nav-link>

                <x-cms-nav-link route="cms.programs.index" label="Programs" active-pattern="cms.programs*">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </x-cms-nav-link>

                <x-cms-nav-link route="cms.contacts.index" label="Contact Submissions" active-pattern="cms.contacts*">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </x-cms-nav-link>

                {{-- ── About Page ──────────────────────────────────────────── --}}
                <p
                    class="px-3 pt-5 pb-1.5 text-brand-400 dark:text-slate-500 text-xs font-semibold uppercase tracking-wider">
                    About Page</p>

                <x-cms-nav-link route="cms.team.index" label="Team Members" active-pattern="cms.team*">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </x-cms-nav-link>

                <x-cms-nav-link route="cms.services.index" label="Services &amp; Workshops"
                    active-pattern="cms.services*">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </x-cms-nav-link>

                <x-cms-nav-link route="cms.resources.index" label="Resources" active-pattern="cms.resources*">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </x-cms-nav-link>

                {{-- ── Jobs ────────────────────────────────────────────────── --}}
                <p
                    class="px-3 pt-5 pb-1.5 text-brand-400 dark:text-slate-500 text-xs font-semibold uppercase tracking-wider">
                    Jobs</p>

                <x-cms-nav-link route="cms.jobs.index" label="Job Listings" active-pattern="cms.jobs.index">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </x-cms-nav-link>

                <x-cms-nav-link route="cms.jobs.applications" label="Applications"
                    active-pattern="cms.jobs.applications">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </x-cms-nav-link>

                {{-- ── Events ──────────────────────────────────────────────── --}}
                <p
                    class="px-3 pt-5 pb-1.5 text-brand-400 dark:text-slate-500 text-xs font-semibold uppercase tracking-wider">
                    Events</p>

                <x-cms-nav-link route="cms.events.index" label="Events" active-pattern="cms.events.index">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </x-cms-nav-link>

                <x-cms-nav-link route="cms.events.registrations" label="Registrations"
                    active-pattern="cms.events.registrations">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </x-cms-nav-link>

                <x-cms-nav-link route="cms.impact.index" label="Impact Videos" active-pattern="cms.impact.*">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </x-cms-nav-link>

                <x-cms-nav-link route="cms.gallery.index" label="Gallery" active-pattern="cms.gallery.*">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </x-cms-nav-link>

                {{-- ── Finance ─────────────────────────────────────────────── --}}
                <p
                    class="px-3 pt-5 pb-1.5 text-brand-400 dark:text-slate-500 text-xs font-semibold uppercase tracking-wider">
                    Finance</p>

                <x-cms-nav-link route="cms.donations.index" label="Donations" active-pattern="cms.donations.index">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                </x-cms-nav-link>

                <x-cms-nav-link route="cms.donations.tiers.index" label="Donation Tiers"
                    active-pattern="cms.donations.tiers">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                </x-cms-nav-link>

                {{-- ── Assessments & Careers ───────────────────────────────── --}}
                <p
                    class="px-3 pt-5 pb-1.5 text-brand-400 dark:text-slate-500 text-xs font-semibold uppercase tracking-wider">
                    Assessments</p>

                <x-cms-nav-link route="cms.assessments.decks.index" label="Decks"
                    active-pattern="cms.assessments.decks*">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </x-cms-nav-link>

                <x-cms-nav-link route="cms.assessments.attempts.index" label="Attempts &amp; Results"
                    active-pattern="cms.assessments.attempts*">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </x-cms-nav-link>

                <x-cms-nav-link route="cms.careers.index" label="Careers &amp; O*NET" active-pattern="cms.careers*">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </x-cms-nav-link>

                {{-- ── Notifications ───────────────────────────────────────── --}}
                <p
                    class="px-3 pt-5 pb-1.5 text-brand-400 dark:text-slate-500 text-xs font-semibold uppercase tracking-wider">
                    Notifications</p>

                <x-cms-nav-link route="cms.notifications.index" label="Notification Center"
                    active-pattern="cms.notifications.index">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </x-cms-nav-link>

                <x-cms-nav-link route="cms.notifications.templates.index" label="Templates"
                    active-pattern="cms.notifications.templates.*">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" />
                </x-cms-nav-link>

                {{-- ── System ───────────────────────────────────────────────── --}}
                <p
                    class="px-3 pt-5 pb-1.5 text-brand-400 dark:text-slate-500 text-xs font-semibold uppercase tracking-wider">
                    System</p>

                <x-cms-nav-link route="cms.settings.index" label="Site Settings" active-pattern="cms.settings.index">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </x-cms-nav-link>

                @if (auth()->user()?->hasRole('Super Admin'))
                    <x-cms-nav-link route="cms.settings.api-keys" label="API Keys"
                        active-pattern="cms.settings.api-keys">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                    </x-cms-nav-link>
                @endif

                <x-cms-nav-link route="cms.settings.activity" label="Activity Log"
                    active-pattern="cms.settings.activity">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </x-cms-nav-link>

            </nav>

            {{-- Logout --}}
            <div class="p-3 border-t border-brand-800 dark:border-slate-700">
                <form method="POST" action="{{ route('cms.logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium
                               text-brand-300 hover:bg-red-600/20 hover:text-red-400 transition-all dark:text-slate-400 dark:hover:text-red-400">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        {{-- ── Main ──────────────────────────────────────────────────────────────────── --}}
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

            {{-- Top bar --}}
            <header
                class="flex items-center justify-between px-4 lg:px-6 h-16 bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-700 shadow-sm flex-shrink-0 z-10">

                {{-- Mobile sidebar toggle --}}
                <button @click="sidebarOpen = !sidebarOpen"
                    class="lg:hidden p-2 rounded-lg text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                {{-- Breadcrumb --}}
                <div class="flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400">
                    <span class="font-medium text-slate-800 dark:text-white">@yield('page-title', 'Dashboard')</span>
                    @hasSection('breadcrumb')
                        <span>/</span>
                        @yield('breadcrumb')
                    @endif
                </div>

                {{-- Right side --}}
                <div class="flex items-center gap-3">
                    {{-- Dark/Light toggle --}}
                    <button @click="darkMode = !darkMode"
                        class="p-2 rounded-lg text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition"
                        :title="darkMode ? 'Switch to light mode' : 'Switch to dark mode'">
                        <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                        <svg x-show="darkMode" x-cloak class="w-5 h-5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </button>

                    {{-- User avatar dropdown --}}
                    <div x-data="{ open: false }" class="relative" @keydown.escape.window="open = false">
                        <button @click="open = !open"
                            class="flex items-center gap-2.5 pl-1 pr-3 py-1 rounded-full
                                   hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors group">
                            {{-- Avatar --}}
                            <div
                                class="w-8 h-8 rounded-full bg-accent-400 flex items-center justify-center
                                        text-brand-900 font-bold text-sm flex-shrink-0 ring-2 ring-offset-1
                                        ring-accent-400/50 dark:ring-offset-slate-900">
                                {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                            </div>
                            {{-- Name + role --}}
                            <div class="hidden sm:block text-left leading-tight">
                                <div
                                    class="text-xs font-semibold text-slate-800 dark:text-white truncate max-w-[120px]">
                                    {{ auth()->user()->name ?? '' }}
                                </div>
                                <div class="text-[10px] text-slate-500 dark:text-slate-400 truncate max-w-[120px]">
                                    {{ auth()->user()->getRoleNames()->first() ?? '' }}
                                </div>
                            </div>
                            {{-- Chevron --}}
                            <svg class="w-3.5 h-3.5 text-slate-400 dark:text-slate-500 transition-transform duration-200"
                                :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        {{-- Dropdown --}}
                        <div x-show="open" x-cloak @click.outside="open = false"
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95"
                            class="absolute right-0 top-full mt-2 w-56 z-50
                                    bg-white dark:bg-slate-800
                                    border border-slate-200 dark:border-slate-700
                                    rounded-xl shadow-xl overflow-hidden">

                            {{-- Header --}}
                            <div
                                class="px-4 py-3 border-b border-slate-100 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50">
                                <p class="text-xs font-semibold text-slate-800 dark:text-white truncate">
                                    {{ auth()->user()->name ?? '' }}</p>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">
                                    {{ auth()->user()->email ?? '' }}</p>
                            </div>

                            <div class="py-1">
                                {{-- Notifications --}}
                                <a href="{{ route('cms.notifications.index') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors"
                                    @click="open = false">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                    </svg>
                                    Notifications
                                </a>

                                {{-- Super Admin Filament link --}}
                                @if (auth()->user()?->hasRole('Super Admin'))
                                    <a href="/admin" target="_blank"
                                        class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors"
                                        @click="open = false">
                                        <svg class="w-4 h-4 text-accent-500" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                                        </svg>
                                        Super Admin Panel
                                        <svg class="w-3 h-3 ml-auto text-slate-400" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                        </svg>
                                    </a>
                                @endif
                            </div>

                            <div class="border-t border-slate-100 dark:border-slate-700 py-1">
                                {{-- Logout --}}
                                <form method="POST" action="{{ route('cms.logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                        </svg>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Flash messages --}}
            <div class="px-4 lg:px-6 pt-4 space-y-2">
                @if (session('success'))
                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-800 dark:text-green-300 text-sm">
                        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-800 dark:text-red-300 text-sm">
                        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                clip-rule="evenodd" />
                        </svg>
                        {{ session('error') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div
                        class="px-4 py-3 rounded-xl bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-800 dark:text-red-300 text-sm">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            {{-- Page content --}}
            <main class="flex-1 overflow-y-auto px-4 lg:px-6 py-6">
                @yield('content')
            </main>

            {{-- Footer --}}
            <footer
                class="px-6 py-4 border-t border-slate-200 dark:border-slate-700 text-center text-xs text-slate-400 dark:text-slate-600">
                Beat the Streets CMS &copy; {{ date('Y') }} — v1.0
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>

</html>
