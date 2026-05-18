{{--
    Coming Soon placeholder. Usage:
    @include('cms.partials.coming-soon', ['phase' => 'Phase 6', 'module' => 'Jobs & Applicants', 'description' => '...'])
--}}
<div class="min-h-[60vh] flex items-center justify-center p-8">
    <div class="max-w-lg w-full text-center space-y-6">

        {{-- Icon --}}
        <div
            class="inline-flex items-center justify-center w-20 h-20 rounded-2xl bg-brand-800/10 dark:bg-brand-900/30 border border-brand-700/20 dark:border-brand-700/30 mx-auto">
            <svg class="w-10 h-10 text-brand-600 dark:text-brand-400" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>

        {{-- Badge --}}
        @if (isset($phase))
            <span
                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-accent-400/20 dark:bg-accent-400/10 text-amber-700 dark:text-accent-300 border border-accent-400/30">
                {{ $phase }}
            </span>
        @endif

        {{-- Title --}}
        <div>
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">{{ $module ?? 'Coming Soon' }}</h2>
            <p class="mt-2 text-slate-500 dark:text-slate-400 text-sm leading-relaxed">
                {{ $description ?? 'This module is planned and will be implemented in an upcoming phase.' }}
            </p>
        </div>

        {{-- Feature list --}}
        @if (isset($features))
            <ul class="inline-block text-left space-y-2">
                @foreach ($features as $feature)
                    <li class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-400">
                        <svg class="w-4 h-4 text-brand-500 dark:text-brand-400 flex-shrink-0" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {{ $feature }}
                    </li>
                @endforeach
            </ul>
        @endif

        {{-- Back link --}}
        <div>
            <a href="{{ route('cms.dashboard') }}"
                class="inline-flex items-center gap-2 text-sm font-medium text-brand-600 dark:text-brand-400 hover:underline">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Dashboard
            </a>
        </div>
    </div>
</div>
