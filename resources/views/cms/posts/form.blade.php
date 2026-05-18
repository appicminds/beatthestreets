@extends('cms.layouts.app')
@section('title', $post ? 'Edit: ' . $post->title : 'Create Post')
@section('page-title', $post ? 'Edit Post' : 'Create Post')

@push('styles')
    <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
    <style>
        #quill-editor {
            min-height: 320px;
            font-size: 0.9rem;
        }

        .ql-toolbar.ql-snow {
            border-radius: 0.75rem 0.75rem 0 0;
            border-color: rgb(203 213 225);
            background: #fff;
        }

        .ql-container.ql-snow {
            border-radius: 0 0 0.75rem 0.75rem;
            border-color: rgb(203 213 225);
            background: #fff;
        }

        .dark .ql-toolbar.ql-snow {
            border-color: rgb(71 85 105);
            background: rgb(30 41 59);
        }

        .dark .ql-container.ql-snow {
            border-color: rgb(71 85 105);
            background: rgb(30 41 59);
        }

        .dark .ql-editor {
            color: #e2e8f0;
        }

        .dark .ql-toolbar .ql-stroke {
            stroke: #94a3b8;
        }

        .dark .ql-toolbar .ql-fill {
            fill: #94a3b8;
        }

        .dark .ql-toolbar .ql-picker {
            color: #94a3b8;
        }

        .dark .ql-toolbar .ql-picker-options {
            background: rgb(30 41 59);
            border-color: rgb(71 85 105);
        }

        .dark .ql-toolbar button:hover .ql-stroke,
        .dark .ql-toolbar button.ql-active .ql-stroke {
            stroke: #fff;
        }

        .dark .ql-toolbar button:hover .ql-fill,
        .dark .ql-toolbar button.ql-active .ql-fill {
            fill: #fff;
        }

        .dark .ql-toolbar button:hover,
        .dark .ql-toolbar button.ql-active {
            color: #fff;
        }

        .ql-editor.ql-blank::before {
            color: #94a3b8;
            font-style: normal;
        }
    </style>
@endpush

@section('breadcrumb')
    <a href="{{ route('cms.pages.index', ['tab' => 'posts']) }}"
        class="text-brand-400 hover:text-brand-300 transition">Posts</a>
    <svg class="w-3 h-3 mx-1 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
    </svg>
    {{ $post ? 'Edit' : 'Create' }}
@endsection

@section('content')
    <div class="max-w-3xl space-y-6" x-data="{
        coverImage: '{{ old('cover_image', $post?->cover_image) }}',
        coverUploading: false,
        coverError: '',
        slugify(str) { return str.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, ''); },
        async uploadCover(file) {
            if (!file) return;
            this.coverUploading = true;
            this.coverError = '';
            const fd = new FormData();
            fd.append('image', file);
            fd.append('_token', document.querySelector('meta[name=csrf-token]').content);
            try {
                const res = await fetch('{{ route('cms.pages.upload-image') }}', { method: 'POST', body: fd });
                const json = await res.json();
                if (res.ok && json.url) { this.coverImage = json.url; } else { this.coverError = json.message || 'Upload failed.'; }
            } catch (e) { this.coverError = 'Upload error. Please try again.'; } finally { this.coverUploading = false; }
        },
    }">

        @if ($errors->any())
            <div
                class="px-4 py-3 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl text-red-700 dark:text-red-300 text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {{ $error }}
                    </div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ $post ? route('cms.pages.posts.update', $post) : route('cms.pages.posts.store') }}">
            @csrf
            @if ($post)
                @method('PUT')
            @endif

            {{-- Hidden cover image field synced from Alpine --}}
            <input type="hidden" name="cover_image" x-bind:value="coverImage">

            {{-- ── Core fields ─────────────────────────────────────────────────── --}}
            <div
                class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 space-y-5">
                <h3 class="text-base font-semibold text-slate-800 dark:text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Post Details
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Title *</label>
                        <input type="text" name="title" value="{{ old('title', $post?->title) }}" required
                            @input="if (!{{ $post ? 'true' : 'false' }}) $el.closest('form').querySelector('[name=slug]').value = slugify($el.value)"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Slug *
                            <span class="text-slate-400 font-normal text-xs">(URL-safe)</span>
                        </label>
                        <input type="text" name="slug" value="{{ old('slug', $post?->slug) }}" required
                            pattern="[a-z0-9\-]+"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Category *</label>
                        <select name="category_id" required
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                            <option value="">— Select category —</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ old('category_id', $post?->category_id) == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Excerpt
                        <span class="text-slate-400 font-normal text-xs">(short summary, max 1000 chars)</span>
                    </label>
                    <textarea name="excerpt" rows="2"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 resize-y transition">{{ old('excerpt', $post?->excerpt) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Body</label>
                    {{-- Hidden textarea synced from Quill before submit --}}
                    <textarea name="body" id="body-content" class="sr-only">{{ old('body', $post?->body) }}</textarea>
                    <div id="quill-editor"></div>
                </div>
            </div>

            {{-- ── Cover Image ──────────────────────────────────────────────────── --}}
            <div
                class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 space-y-4">
                <h3 class="text-base font-semibold text-slate-800 dark:text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Cover Image
                </h3>

                <div class="flex items-start gap-4">
                    <template x-if="coverImage">
                        <div class="relative shrink-0">
                            <img :src="coverImage" alt="Cover"
                                class="w-32 h-20 object-cover rounded-xl border border-slate-200 dark:border-slate-600">
                            <button type="button" @click="coverImage = ''"
                                class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 hover:bg-red-600 text-white rounded-full flex items-center justify-center text-sm transition">
                                ×
                            </button>
                        </div>
                    </template>
                    <div class="flex-1">
                        <label for="cover_file"
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-dashed border-slate-300 dark:border-slate-600 text-sm text-slate-500 hover:border-brand-500 hover:text-brand-600 cursor-pointer transition"
                            :class="coverUploading ? 'opacity-60 pointer-events-none' : ''">
                            <template x-if="!coverUploading">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </template>
                            <template x-if="coverUploading">
                                <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 12a8 8 0 018-8v8z" />
                                </svg>
                            </template>
                            <span
                                x-text="coverUploading ? 'Uploading…' : (coverImage ? 'Change cover' : 'Upload cover image')"></span>
                            <input id="cover_file" type="file" accept="image/png,image/jpeg,image/webp"
                                class="sr-only" @change="uploadCover($event.target.files[0]); $event.target.value = ''">
                        </label>
                        <template x-if="coverError">
                            <p class="mt-1 text-xs text-red-500" x-text="coverError"></p>
                        </template>
                        <template x-if="coverImage && !coverUploading">
                            <p class="mt-1 text-xs text-slate-400 truncate" x-text="coverImage"></p>
                        </template>
                    </div>
                </div>
            </div>

            {{-- ── Metadata ─────────────────────────────────────────────────────── --}}
            <div
                class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 space-y-5">
                <h3 class="text-base font-semibold text-slate-800 dark:text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a2 2 0 012-2h2z" />
                    </svg>
                    Metadata &amp; Publishing
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Tags
                            <span class="text-slate-400 font-normal text-xs">(comma-separated)</span>
                        </label>
                        <input type="text" name="tags"
                            value="{{ old('tags', $post?->tags ? implode(', ', $post->tags) : '') }}"
                            placeholder="music, youth, community"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Published
                            At</label>
                        <input type="datetime-local" name="published_at"
                            value="{{ old('published_at', $post?->published_at?->format('Y-m-d\TH:i')) }}"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Order</label>
                        <input type="number" name="order" min="0"
                            value="{{ old('order', $post?->order ?? 0) }}"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                    </div>
                    <div class="flex flex-col gap-3 justify-center pt-1">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <div class="relative">
                                <input type="hidden" name="is_featured" value="0">
                                <input type="checkbox" name="is_featured" value="1"
                                    {{ old('is_featured', $post?->is_featured) ? 'checked' : '' }} class="sr-only peer">
                                <div
                                    class="w-10 h-6 rounded-full bg-slate-200 dark:bg-slate-700 peer-checked:bg-accent-500 transition-colors">
                                </div>
                                <div
                                    class="absolute left-1 top-1 w-4 h-4 rounded-full bg-white shadow transition-transform peer-checked:translate-x-4">
                                </div>
                            </div>
                            <span class="text-sm text-slate-700 dark:text-slate-300">Featured</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <div class="relative">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" value="1"
                                    {{ old('is_active', $post?->is_active ?? true) ? 'checked' : '' }}
                                    class="sr-only peer">
                                <div
                                    class="w-10 h-6 rounded-full bg-slate-200 dark:bg-slate-700 peer-checked:bg-brand-600 transition-colors">
                                </div>
                                <div
                                    class="absolute left-1 top-1 w-4 h-4 rounded-full bg-white shadow transition-transform peer-checked:translate-x-4">
                                </div>
                            </div>
                            <span class="text-sm text-slate-700 dark:text-slate-300">Active</span>
                        </label>
                    </div>
                </div>
            </div>

            {{-- ── Actions ──────────────────────────────────────────────────────── --}}
            <div class="flex items-center justify-between">
                <a href="{{ route('cms.pages.index', ['tab' => 'posts']) }}"
                    class="inline-flex items-center gap-2 px-4 py-2 text-sm text-slate-600 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200 border border-slate-200 dark:border-slate-700 rounded-xl transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back to Posts
                </a>
                <button type="submit"
                    class="inline-flex items-center gap-2 px-6 py-2.5 bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold rounded-xl shadow transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ $post ? 'Save Changes' : 'Create Post' }}
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
    <script>
        (function() {
            const isDark = document.documentElement.classList.contains('dark');

            const quill = new Quill('#quill-editor', {
                theme: 'snow',
                placeholder: 'Write your post content here…',
                modules: {
                    toolbar: [
                        [{
                            header: [1, 2, 3, 4, false]
                        }],
                        ['bold', 'italic', 'underline', 'strike'],
                        ['blockquote', 'code-block'],
                        [{
                            list: 'ordered'
                        }, {
                            list: 'bullet'
                        }],
                        [{
                            indent: '-1'
                        }, {
                            indent: '+1'
                        }],
                        [{
                            align: []
                        }],
                        ['link'],
                        ['clean'],
                    ],
                },
            });

            // Load existing content
            const existing = document.getElementById('body-content').value.trim();
            if (existing) {
                quill.root.innerHTML = existing;
            }

            // Sync Quill HTML → hidden textarea before form submits
            document.querySelector('form').addEventListener('formdata', function(e) {
                e.formData.set('body', quill.root.innerHTML === '<p><br></p>' ? '' : quill.root.innerHTML);
            });
            // Fallback for browsers without formdata event
            document.querySelector('form').addEventListener('submit', function() {
                document.getElementById('body-content').value =
                    quill.root.innerHTML === '<p><br></p>' ? '' : quill.root.innerHTML;
            });

            // Keep dark-mode classes in sync when the user toggles theme
            const observer = new MutationObserver(() => {
                // Classes are applied to <html> by Alpine darkMode watcher
            });
        })();
    </script>
@endpush
