@extends('cms.layouts.app')

@section('title', $user->name)
@section('page-title', 'Users')
@section('breadcrumb')
    <a href="{{ route('cms.users.index') }}" class="hover:underline">All Users</a>
    <span class="mx-1">/</span>
    <span>{{ $user->name }}</span>
@endsection

@section('content')
    <div class="max-w-3xl space-y-5">

        {{-- Back --}}
        <a href="{{ route('cms.users.index') }}"
            class="inline-flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Users
        </a>

        {{-- Profile card --}}
        <div
            class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
            {{-- Header --}}
            <div class="bg-gradient-to-r from-brand-800 to-blue-600 px-6 py-6 flex items-center gap-5">
                <div
                    class="w-16 h-16 rounded-2xl bg-accent-400 flex items-center justify-center text-brand-900 font-bold text-2xl flex-shrink-0 shadow-lg">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <h1 class="text-white text-xl font-bold">{{ $user->name }}</h1>
                    <p class="text-blue-200 text-sm">{{ $user->email }}</p>
                    <div class="flex items-center gap-2 mt-2">
                        @foreach ($user->roles as $role)
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-accent-400 text-brand-900">
                                {{ $role->name }}
                            </span>
                        @endforeach
                        <span
                            class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $user->is_active ? 'bg-green-500 text-white' : 'bg-red-500 text-white' }}">
                            {{ $user->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Details --}}
            <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                @php
                    $fields = [
                        ['label' => 'User ID', 'value' => $user->id],
                        ['label' => 'Sign-up Source', 'value' => $user->signup_source ?? 'email'],
                        [
                            'label' => 'Email Verified',
                            'value' => $user->email_verified_at
                                ? $user->email_verified_at->format('M d, Y')
                                : 'Not verified',
                        ],
                        ['label' => 'Joined', 'value' => $user->created_at->format('M d, Y')],
                        ['label' => 'Last Updated', 'value' => $user->updated_at->diffForHumans()],
                    ];
                @endphp

                @foreach ($fields as $field)
                    <div class="bg-slate-50 dark:bg-slate-800 rounded-xl p-4">
                        <dt class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                            {{ $field['label'] }}</dt>
                        <dd class="mt-1 text-slate-900 dark:text-white font-medium">{{ $field['value'] }}</dd>
                    </div>
                @endforeach
            </div>

            {{-- Actions --}}
            <div class="px-6 pb-6 flex gap-3">
                <form method="POST" action="{{ route('cms.users.toggle-status', $user) }}">
                    @csrf
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-medium transition
                               {{ $user->is_active
                                   ? 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 hover:bg-red-200'
                                   : 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 hover:bg-green-200' }}">
                        {{ $user->is_active ? 'Deactivate Account' : 'Activate Account' }}
                    </button>
                </form>
            </div>
        </div>

    </div>
@endsection
