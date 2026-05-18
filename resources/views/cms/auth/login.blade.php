<!DOCTYPE html>
<html lang="en" class="h-full" x-data="{ darkMode: localStorage.getItem('theme') === 'dark' }" x-init="$watch('darkMode', v => localStorage.setItem('theme', v ? 'dark' : 'light'))" :class="{ 'dark': darkMode }">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>CMS Login — Beat the Streets</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            700: '#1d4ed8',
                            800: '#1e3a8a',
                            900: '#172554'
                        },
                        accent: {
                            400: '#facc15',
                            500: '#eab308'
                        },
                    },
                },
            },
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body
    class="h-full bg-gradient-to-br from-brand-900 via-brand-800 to-blue-700 dark:from-slate-950 dark:via-slate-900 dark:to-brand-900 flex items-center justify-center p-4">

    {{-- Dark mode toggle --}}
    <div class="absolute top-4 right-4">
        <button @click="darkMode = !darkMode" class="p-2 rounded-lg bg-white/10 hover:bg-white/20 text-white transition">
            <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
            </svg>
            <svg x-show="darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
        </button>
    </div>

    <div class="w-full max-w-md">
        {{-- Card --}}
        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-2xl overflow-hidden">

            {{-- Header stripe --}}
            <div class="bg-gradient-to-r from-brand-800 to-blue-600 px-8 py-8 text-center">
                <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-accent-400 mb-4 shadow-lg">
                    <svg class="w-7 h-7 text-brand-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <h1 class="text-white text-2xl font-bold">Welcome back</h1>
                <p class="text-blue-200 text-sm mt-1">Sign in to the CMS Panel</p>
            </div>

            {{-- Form --}}
            <div class="px-8 py-8">
                {{-- Errors --}}
                @if ($errors->any())
                    <div
                        class="mb-5 px-4 py-3 rounded-xl bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 text-sm">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('cms.login.post') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Email address
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                            autocomplete="email" required autofocus
                            class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-600
                                      bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white
                                      placeholder-slate-400 dark:placeholder-slate-500
                                      focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent
                                      transition text-sm"
                            placeholder="you@example.com" />
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Password
                        </label>
                        <div class="relative" x-data="{ show: false }">
                            <input :type="show ? 'text' : 'password'" id="password" name="password"
                                autocomplete="current-password" required
                                class="w-full px-4 py-3 pr-12 rounded-xl border border-slate-300 dark:border-slate-600
                                          bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white
                                          placeholder-slate-400 dark:placeholder-slate-500
                                          focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent
                                          transition text-sm"
                                placeholder="••••••••" />
                            <button type="button" @click="show = !show"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300">
                                <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg x-show="show" class="w-5 h-5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <label
                            class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-400 cursor-pointer">
                            <input type="checkbox" name="remember"
                                class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500" />
                            Remember me
                        </label>
                    </div>

                    <button type="submit"
                        class="w-full py-3 px-4 bg-gradient-to-r from-brand-700 to-blue-600
                                   hover:from-brand-800 hover:to-blue-700
                                   text-white font-semibold rounded-xl shadow-md
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2
                                   transition-all duration-200 text-sm">
                        Sign In to CMS
                    </button>
                </form>
            </div>
        </div>

        <p class="mt-6 text-center text-sm text-blue-200 dark:text-slate-500">
            Beat the Streets, Inc. &copy; {{ date('Y') }}
        </p>
    </div>

</body>

</html>
