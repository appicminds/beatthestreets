@extends('cms.layouts.app')
@section('title', 'Create Notification Template')
@section('page-title', 'New Template')
@section('breadcrumb', 'Create Template')

@section('content')
    <div class="max-w-4xl space-y-6">

        {{-- Back link --}}
        <div>
            <a href="{{ route('cms.notifications.templates.index') }}"
                class="inline-flex items-center gap-1 text-sm text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Back to Templates
            </a>
        </div>

        <form method="POST" action="{{ route('cms.notifications.templates.store') }}" id="template-form">
            @csrf

            <div class="space-y-6">

                {{-- Basic Info --}}
                <div
                    class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 space-y-5">
                    <h2 class="font-semibold text-slate-900 dark:text-white text-base flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Basic Information
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        {{-- Name --}}
                        <div>
                            <label for="name" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">
                                Display Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}"
                                placeholder="e.g. Welcome Email"
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition
                                       @error('name') border-red-500 @enderror" />
                            @error('name')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Key (auto-generated from name) --}}
                        <div>
                            <label for="key" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">
                                Template Key <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="key" name="key" value="{{ old('key') }}"
                                placeholder="e.g. welcome_email"
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition font-mono
                                       @error('key') border-red-500 @enderror" />
                            <p class="mt-1 text-xs text-slate-400">Auto-generated from name. Lowercase, numbers, underscores
                                only. Cannot be changed after creation.</p>
                            @error('key')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Subject --}}
                    <div>
                        <label for="subject" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">
                            Email Subject
                        </label>
                        <input type="text" id="subject" name="subject" value="{{ old('subject') }}"
                            placeholder="e.g. Welcome to Beat the Streets, @{{ user_name }}!"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition
                                   @error('subject') border-red-500 @enderror" />
                        @error('subject')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div class="flex items-center gap-3">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" id="is_active" name="is_active" value="1"
                            {{ old('is_active', '1') == '1' ? 'checked' : '' }}
                            class="w-4 h-4 text-blue-600 border-slate-300 rounded focus:ring-blue-500">
                        <label for="is_active" class="text-sm font-medium text-slate-700 dark:text-slate-300">
                            Active (template will be used in notifications)
                        </label>
                    </div>
                </div>

                {{-- Body HTML --}}
                <div
                    class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 space-y-4">
                    <h2 class="font-semibold text-slate-900 dark:text-white text-base flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                        </svg>
                        HTML Body <span class="text-red-500 ml-1">*</span>
                    </h2>
                    <div>
                        <textarea id="body_html" name="body_html" rows="14"
                            placeholder="Enter HTML content. Use @{{ variable_name }} for placeholders."
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2.5 text-sm font-mono focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition resize-y
                                   @error('body_html') border-red-500 @enderror">{{ old('body_html') }}</textarea>
                        @error('body_html')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Body Text --}}
                <div
                    class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 space-y-4">
                    <h2 class="font-semibold text-slate-900 dark:text-white text-base flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h7" />
                        </svg>
                        Plain Text Body
                        <span class="text-xs font-normal text-slate-400">(optional fallback for email clients that don't
                            support HTML)</span>
                    </h2>
                    <textarea id="body_text" name="body_text" rows="7" placeholder="Plain text version of the email..."
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2.5 text-sm font-mono focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition resize-y">{{ old('body_text') }}</textarea>
                </div>

                {{-- Variables --}}
                <div
                    class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 space-y-4">
                    <h2 class="font-semibold text-slate-900 dark:text-white text-base flex items-center gap-2">
                        <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        Available Variables
                        <span class="text-xs font-normal text-slate-400">(placeholders used in this template)</span>
                    </h2>
                    <div x-data="variableEditor()" class="space-y-3">
                        {{-- Suggested variables --}}
                        <div>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mb-1.5">Common variables — click to add:
                            </p>
                            <div class="flex flex-wrap gap-1.5">
                                <template x-for="s in suggestions" :key="s">
                                    <button type="button" @click="addSuggested(s)"
                                        :class="vars.includes(s) ? 'opacity-40 cursor-default' :
                                            'hover:bg-slate-200 dark:hover:bg-slate-600 cursor-pointer'"
                                        class="px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 text-xs font-mono transition"
                                        x-text="s"></button>
                                </template>
                            </div>
                        </div>
                        {{-- Custom variable input --}}
                        <div class="flex gap-2">
                            <input type="text" x-model="newVar" @keydown.enter.prevent="addVar()"
                                placeholder="or type a custom variable name"
                                class="flex-1 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
                            <button type="button" @click="addVar()"
                                class="px-4 py-2 bg-blue-800 hover:bg-blue-700 text-white text-sm font-medium rounded-xl transition">
                                Add
                            </button>
                        </div>
                        {{-- Added variables --}}
                        <div class="flex flex-wrap gap-2 min-h-[36px]">
                            <template x-for="(v, i) in vars" :key="i">
                                <span
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 text-amber-800 dark:text-amber-300 text-xs font-mono">
                                    <span x-text="display(v)"></span>
                                    <button type="button" @click="removeVar(i)"
                                        class="text-amber-500 hover:text-red-500 transition">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </span>
                            </template>
                            <span x-show="vars.length === 0" class="text-xs text-slate-400 italic self-center">No
                                variables added yet.</span>
                        </div>
                        <textarea name="variables" class="hidden" x-bind:value="vars.join('\n')"></textarea>
                    </div>
                </div>

                {{-- Submit --}}
                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('cms.notifications.templates.index') }}"
                        class="px-5 py-2 text-sm font-medium text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-6 py-2 bg-blue-800 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                        Create Template
                    </button>
                </div>

            </div>
        </form>
    </div>
@endsection

@php
    $initialVariables = old('variables')
        ? array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', old('variables')))))
        : [];
@endphp

@push('scripts')
    <script>
        function variableEditor() {
            return {
                vars: @js($initialVariables),
                newVar: '',
                suggestions: ['user_name', 'user_email', 'app_name', 'action_url', 'event_name', 'donation_amount',
                    'message', 'reset_url', 'first_name', 'last_name'
                ],
                display(v) {
                    return '{' + '{ ' + v + ' }' + '}';
                },
                addVar() {
                    const v = this.newVar.trim().replace(/[^a-z0-9_]/g, '_').toLowerCase();
                    if (v && !this.vars.includes(v)) {
                        this.vars.push(v);
                    }
                    this.newVar = '';
                },
                addSuggested(v) {
                    if (!this.vars.includes(v)) {
                        this.vars.push(v);
                    }
                },
                removeVar(i) {
                    this.vars.splice(i, 1);
                }
            };
        }

        // Auto-generate slug key from name unless user has manually edited the key field
        (function() {
            const nameEl = document.getElementById('name');
            const keyEl = document.getElementById('key');
            let userEditedKey = keyEl.value.length > 0; // pre-filled on validation error

            function toSlug(str) {
                return str.toLowerCase()
                    .replace(/[^a-z0-9]+/g, '_')
                    .replace(/^_+|_+$/g, '');
            }

            nameEl.addEventListener('input', function() {
                if (!userEditedKey) {
                    keyEl.value = toSlug(this.value);
                }
            });

            keyEl.addEventListener('input', function() {
                userEditedKey = this.value.length > 0;
            });
        })();
    </script>
@endpush
