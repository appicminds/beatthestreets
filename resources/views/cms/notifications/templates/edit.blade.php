@extends('cms.layouts.app')
@section('title', 'Edit Template — ' . $template->name)
@section('page-title', 'Edit Template')
@section('breadcrumb', $template->name)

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

        <form method="POST" action="{{ route('cms.notifications.templates.update', $template) }}" id="template-form">
            @csrf
            @method('PUT')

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
                        {{-- Key (read-only) --}}
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">
                                Template Key
                            </label>
                            <div
                                class="flex items-center gap-2 px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50">
                                <code
                                    class="text-sm text-slate-600 dark:text-slate-400 font-mono">{{ $template->key }}</code>
                                <span class="ml-auto text-xs text-slate-400 italic">read-only</span>
                            </div>
                        </div>

                        {{-- Name --}}
                        <div>
                            <label for="name" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">
                                Display Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="name" name="name" value="{{ old('name', $template->name) }}"
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition
                                       @error('name') border-red-500 @enderror" />
                            @error('name')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Subject --}}
                    <div>
                        <label for="subject" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">
                            Email Subject
                        </label>
                        <input type="text" id="subject" name="subject" value="{{ old('subject', $template->subject) }}"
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
                            {{ old('is_active', $template->is_active ? '1' : '0') == '1' ? 'checked' : '' }}
                            class="w-4 h-4 text-blue-600 border-slate-300 rounded focus:ring-blue-500">
                        <label for="is_active" class="text-sm font-medium text-slate-700 dark:text-slate-300">
                            Active (template will be used in notifications)
                        </label>
                    </div>
                </div>

                {{-- Body HTML --}}
                <div
                    class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <h2 class="font-semibold text-slate-900 dark:text-white text-base flex items-center gap-2">
                            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                            </svg>
                            HTML Body <span class="text-red-500 ml-1">*</span>
                        </h2>
                        <button type="button" id="preview-btn"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium rounded-lg
                                   bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300
                                   hover:bg-slate-200 dark:hover:bg-slate-600 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            Preview
                        </button>
                    </div>
                    <div>
                        <textarea id="body_html" name="body_html" rows="14"
                            placeholder="Enter HTML content. Use @{{ variable_name }} for placeholders."
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2.5 text-sm font-mono focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition resize-y
                                   @error('body_html') border-red-500 @enderror">{{ old('body_html', $template->body_html) }}</textarea>
                        @error('body_html')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Live preview pane (hidden by default) --}}
                    <div id="preview-pane" class="hidden">
                        <div class="border border-slate-200 dark:border-slate-700 rounded-xl overflow-hidden">
                            <div
                                class="bg-slate-50 dark:bg-slate-800 px-4 py-2 text-xs text-slate-500 dark:text-slate-400 font-medium border-b border-slate-200 dark:border-slate-700">
                                Rendered Preview (sample data)
                            </div>
                            <iframe id="preview-frame" class="w-full bg-white"
                                style="min-height:300px; border:none;"></iframe>
                        </div>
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
                        <span class="text-xs font-normal text-slate-400">(optional fallback)</span>
                    </h2>
                    <textarea id="body_text" name="body_text" rows="7"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2.5 text-sm font-mono focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition resize-y">{{ old('body_text', $template->body_text) }}</textarea>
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

            </div>
        </form>

        {{-- Submit + Delete (outside main form to avoid nested-form _method conflict) --}}
        <div class="flex items-center justify-between gap-3">
            <form method="POST" action="{{ route('cms.notifications.templates.destroy', $template) }}"
                id="delete-template-form">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Delete this template permanently?')"
                    class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl hover:bg-red-100 dark:hover:bg-red-900/40 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    Delete Template
                </button>
            </form>

            <div class="flex items-center gap-3">
                <a href="{{ route('cms.notifications.templates.index') }}"
                    class="px-5 py-2 text-sm font-medium text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition">
                    Cancel
                </a>
                <button type="submit" form="template-form"
                    class="px-6 py-2 bg-blue-800 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                    Save Changes
                </button>
            </div>
        </div>
    </div>
@endsection

@php
    $initialVariables = old('variables')
        ? array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', old('variables')))))
        : $template->variables ?? [];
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

        // Preview button: renders HTML in an iframe with placeholder tokens replaced by sample data
        document.getElementById('preview-btn').addEventListener('click', function() {
            const pane = document.getElementById('preview-pane');
            const frame = document.getElementById('preview-frame');
            const html = document.getElementById('body_html').value;
            const rendered = html.replace(new RegExp('\\{\\{(\\w+)\\}\\}', 'g'), (_, k) => '<mark title="' + k +
                '">[' + k + ']</mark>');
            pane.classList.toggle('hidden');
            if (!pane.classList.contains('hidden')) {
                frame.srcdoc = rendered;
                frame.style.height = '400px';
                this.textContent = 'Hide Preview';
            } else {
                this.textContent = 'Preview';
            }
        });
    </script>
@endpush
