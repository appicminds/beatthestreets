@extends('cms.layouts.app')
@section('title', isset($event) ? 'Edit Event' : 'New Event')
@section('page-title', isset($event) ? 'Edit Event' : 'New Event')
@section('breadcrumb', isset($event) ? 'Edit Event' : 'New Event')

@push('styles')
    <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
    <style>
        .ql-container {
            border-bottom-left-radius: .75rem;
            border-bottom-right-radius: .75rem;
            font-size: .875rem;
        }

        .ql-toolbar {
            border-top-left-radius: .75rem;
            border-top-right-radius: .75rem;
            background: #f8fafc;
        }

        .dark .ql-toolbar {
            background: #1e293b;
            border-color: #475569;
        }

        .dark .ql-container {
            background: #1e293b;
            border-color: #475569;
            color: #f1f5f9;
        }

        .dark .ql-editor.ql-blank::before {
            color: #94a3b8;
        }

        .dark .ql-toolbar .ql-stroke {
            stroke: #cbd5e1;
        }

        .dark .ql-toolbar .ql-fill {
            fill: #cbd5e1;
        }

        .dark .ql-toolbar .ql-picker {
            color: #cbd5e1;
        }

        .ql-editor {
            min-height: 140px;
        }
    </style>
@endpush

@section('content')
    <div x-data="eventForm(
        {{ Js::from(old('image', $event?->image ?? '')) }},
        {{ Js::from(old('title', $event?->title ?? '')) }},
        {{ Js::from(old('slug', $event?->slug ?? '')) }},
        {{ Js::from($categories->map(fn($c) => ['id' => $c->id, 'name' => $c->name])) }},
        {{ Js::from(old('category_id', $event?->category_id ?? '')) }}
    )" class="max-w-3xl space-y-6">

        <a href="{{ route('cms.events.index') }}"
            class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-white transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Back to Events
        </a>

        @if ($errors->any())
            <div
                class="px-4 py-3 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl text-sm text-red-700 dark:text-red-300 space-y-1">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ isset($event) ? route('cms.events.update', $event) : route('cms.events.store') }}"
            class="space-y-6" id="event-form">
            @csrf
            @if (isset($event))
                @method('PUT')
            @endif
            <input type="hidden" name="image" :value="image">
            <input type="hidden" name="description" id="description-hidden"
                value="{{ old('description', $event->description ?? '') }}">

            {{-- Basic Info --}}
            <div
                class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 space-y-5">
                <h3 class="text-sm font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Event Details
                </h3>

                {{-- Cover Image --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Cover Image</label>
                    <div class="flex items-start gap-4">
                        <div
                            class="w-36 h-24 rounded-xl border-2 border-dashed border-slate-300 dark:border-slate-600 overflow-hidden flex items-center justify-center bg-slate-50 dark:bg-slate-800 shrink-0">
                            <template x-if="image">
                                <img :src="image" class="w-full h-full object-cover" x-on:error="image = ''">
                            </template>
                            <template x-if="!image">
                                <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </template>
                        </div>
                        <div class="flex-1 space-y-2">
                            <label
                                class="inline-flex items-center gap-2 cursor-pointer px-4 py-2 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-xl text-sm text-slate-700 dark:text-slate-300 transition"
                                :class="uploading ? 'opacity-60 pointer-events-none' : ''">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                </svg>
                                <span x-text="uploading ? 'Uploading…' : 'Upload Image'"></span>
                                <input type="file" class="sr-only" accept="image/png,image/jpeg,image/webp"
                                    @change="uploadImage($event)">
                            </label>
                            <template x-if="image">
                                <button type="button" @click="image = ''"
                                    class="text-xs text-red-500 hover:text-red-700 transition">Remove</button>
                            </template>
                        </div>
                    </div>
                </div>

                {{-- Title + Slug --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Title <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="title" x-model="title" @input="onTitleInput" required
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">
                            Slug
                            <span class="text-xs font-normal ml-1" :class="slugLinked ? 'text-brand-400' : 'text-slate-400'"
                                x-text="slugLinked ? '(auto)' : '(manual)'"></span>
                        </label>
                        <input type="text" name="slug" x-model="slug" @input="slugLinked = false"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-brand-500 transition">
                    </div>
                </div>

                {{-- Category + Location --}}
                <div class="grid grid-cols-2 gap-4 items-end">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Category</label>
                        <div class="flex gap-2">
                            <select name="category_id" x-model="selectedCat"
                                class="flex-1 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 transition">
                                <option value="">— None —</option>
                                <template x-for="cat in categories" :key="cat.id">
                                    <option :value="cat.id" x-text="cat.name"
                                        :selected="String(cat.id) === String(selectedCat)"></option>
                                </template>
                            </select>
                            <button type="button" @click="showCatModal = true" title="Add new category"
                                class="shrink-0 w-9 h-9 flex items-center justify-center rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-brand-50 hover:text-brand-600 hover:border-brand-400 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Location</label>
                        <input type="text" name="location" value="{{ old('location', $event->location ?? '') }}"
                            placeholder="e.g. Community Center"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 transition">
                    </div>
                </div>

                {{-- Add Category Modal --}}
                <div x-show="showCatModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4"
                    @keydown.escape.window="showCatModal = false">
                    <div class="absolute inset-0 bg-black/40" @click="showCatModal = false"></div>
                    <div class="relative bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700 w-full max-w-sm p-6 space-y-4"
                        @click.stop>
                        <h4 class="font-semibold text-slate-800 dark:text-white">Add Category</h4>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Name <span
                                    class="text-red-500">*</span></label>
                            <input type="text" x-model="newCatName" @keydown.enter.prevent="saveCategory"
                                placeholder="e.g. Workshop"
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Color</label>
                            <div class="flex items-center gap-3">
                                <input type="color" x-model="newCatColor"
                                    class="w-10 h-9 rounded-lg cursor-pointer border border-slate-300">
                                <input type="text" x-model="newCatColor" maxlength="7"
                                    class="flex-1 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-brand-500 transition">
                            </div>
                        </div>
                        <p x-show="catError" x-text="catError" class="text-xs text-red-500"></p>
                        <div class="flex justify-end gap-2 pt-1">
                            <button type="button" @click="showCatModal = false; newCatName = ''; catError = ''"
                                class="px-4 py-2 text-sm text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-700 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800 transition">Cancel</button>
                            <button type="button" @click="saveCategory" :disabled="addingCat || !newCatName.trim()"
                                :class="(addingCat || !newCatName.trim()) ? 'opacity-60 cursor-not-allowed' : ''"
                                class="px-4 py-2 text-sm font-medium bg-brand-600 hover:bg-brand-700 text-white rounded-xl transition">
                                <span x-text="addingCat ? 'Saving…' : 'Add Category'"></span>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Address --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Full Address</label>
                    <input type="text" name="address" value="{{ old('address', $event->address ?? '') }}"
                        placeholder="123 Main St, City, State"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 transition">
                </div>

                {{-- Dates --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Start Date & Time
                            <span class="text-red-500">*</span></label>
                        <input type="datetime-local" name="start_date"
                            value="{{ old('start_date', isset($event) ? $event->start_date?->format('Y-m-d\TH:i') : '') }}"
                            required
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">End Date &
                            Time</label>
                        <input type="datetime-local" name="end_date"
                            value="{{ old('end_date', isset($event) ? $event->end_date?->format('Y-m-d\TH:i') : '') }}"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 transition">
                    </div>
                </div>

                {{-- Description (rich text) --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Description</label>
                    <div class="rounded-xl border border-slate-300 dark:border-slate-600 overflow-hidden">
                        <div id="description-editor"></div>
                    </div>
                </div>
            </div>

            {{-- Registration Settings --}}
            <div x-data="{ regType: '{{ old('registration_type', $event->registration_type ?? 'internal') }}' }"
                class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 space-y-5">
                <h3 class="text-sm font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Registration
                </h3>

                {{-- Capacity & Paid --}}
                <div class="grid grid-cols-3 gap-4 items-end">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Capacity <span
                                class="text-xs text-slate-400 font-normal">(blank = unlimited)</span></label>
                        <input type="number" name="capacity" value="{{ old('capacity', $event->capacity ?? '') }}"
                            min="1"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 transition">
                    </div>
                    <div x-data="{ paid: {{ old('is_paid', $event->is_paid ?? false) ? 'true' : 'false' }} }">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Paid
                            Event?</label>
                        <label class="flex items-center gap-2 cursor-pointer pt-1">
                            <input type="hidden" name="is_paid" value="0">
                            <input type="checkbox" name="is_paid" value="1" x-model="paid"
                                {{ old('is_paid', $event->is_paid ?? false) ? 'checked' : '' }}
                                class="w-4 h-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                            <span class="text-sm text-slate-700 dark:text-slate-300">Charge attendees</span>
                        </label>
                        <div x-show="paid" class="mt-2">
                            <input type="number" name="price" value="{{ old('price', $event->price ?? '') }}"
                                min="0" step="0.01" placeholder="Price (USD)"
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 transition">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Registration
                            Type</label>
                        <select name="registration_type" x-model="regType"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 transition">
                            <option value="internal">Internal (built-in form)</option>
                            <option value="google_form">Google Form</option>
                            <option value="external">External Link</option>
                        </select>
                    </div>
                </div>

                {{-- Google Form URL --}}
                <div x-show="regType === 'google_form'">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Google Form
                        URL</label>
                    <input type="url" name="google_form_url"
                        value="{{ old('google_form_url', $event->google_form_url ?? '') }}"
                        placeholder="https://forms.google.com/…"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 transition">
                    <p class="mt-1 text-xs text-slate-400">Users will be redirected to this Google Form to register.</p>
                </div>

                {{-- External URL --}}
                <div x-show="regType === 'external'">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">External Registration
                        URL</label>
                    <input type="url" name="external_registration_url"
                        value="{{ old('external_registration_url', $event->external_registration_url ?? '') }}"
                        placeholder="https://eventbrite.com/…"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 transition">
                </div>
            </div>

            {{-- Publishing --}}
            <div
                class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 space-y-4">
                <h3 class="text-sm font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Publishing
                </h3>
                <div class="grid grid-cols-3 gap-4">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1"
                            {{ old('is_active', $event->is_active ?? true) ? 'checked' : '' }}
                            class="w-4 h-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                        <span class="text-sm text-slate-700 dark:text-slate-300">Active</span>
                    </label>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="hidden" name="is_featured" value="0">
                        <input type="checkbox" name="is_featured" value="1"
                            {{ old('is_featured', $event->is_featured ?? false) ? 'checked' : '' }}
                            class="w-4 h-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                        <span class="text-sm text-slate-700 dark:text-slate-300">Featured</span>
                    </label>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="hidden" name="is_cancelled" value="0">
                        <input type="checkbox" name="is_cancelled" value="1"
                            {{ old('is_cancelled', $event->is_cancelled ?? false) ? 'checked' : '' }}
                            class="w-4 h-4 rounded border-slate-300 text-red-500 focus:ring-red-400">
                        <span class="text-sm text-red-600 dark:text-red-400">Mark as Cancelled</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('cms.events.index') }}"
                    class="px-4 py-2 text-sm text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-700 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800 transition">Cancel</a>
                <button type="submit"
                    class="px-5 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium rounded-xl transition">
                    {{ isset($event) ? 'Update Event' : 'Create Event' }}
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
    <script>
        // ── Quill rich text ────────────────────────────────────────────────────────
        document.addEventListener('DOMContentLoaded', function() {
            const quill = new Quill('#description-editor', {
                theme: 'snow',
                placeholder: 'Write a description…',
                modules: {
                    toolbar: [
                        [{
                            header: [2, 3, false]
                        }],
                        ['bold', 'italic', 'underline'],
                        [{
                            list: 'ordered'
                        }, {
                            list: 'bullet'
                        }],
                        ['link'],
                        ['clean'],
                    ],
                },
            });
            const existing = document.getElementById('description-hidden').value;
            if (existing) quill.root.innerHTML = existing;

            document.getElementById('event-form').addEventListener('submit', function() {
                const html = quill.root.innerHTML;
                document.getElementById('description-hidden').value =
                    (html === '<p><br></p>' || html === '') ? '' : html;
            });
        });

        // ── Alpine eventForm ───────────────────────────────────────────────────────
        function eventForm(initialImage, initialTitle, initialSlug, initialCategories, initialCat) {
            return {
                image: initialImage || '',
                uploading: false,
                title: initialTitle || '',
                slug: initialSlug || '',
                slugLinked: !initialSlug,
                categories: initialCategories || [],
                selectedCat: String(initialCat || ''),
                showCatModal: false,
                addingCat: false,
                newCatName: '',
                newCatColor: '#3B82F6',
                catError: '',

                onTitleInput() {
                    if (this.slugLinked) {
                        this.slug = this.title
                            .toLowerCase()
                            .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
                            .replace(/[^a-z0-9\s-]/g, '')
                            .trim()
                            .replace(/\s+/g, '-')
                            .replace(/-+/g, '-');
                    }
                },

                async uploadImage(e) {
                    const file = e.target.files[0];
                    if (!file) return;
                    this.uploading = true;
                    try {
                        const fd = new FormData();
                        fd.append('image', file);
                        fd.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                        const res = await fetch('{{ route('cms.events.upload-image') }}', {
                            method: 'POST',
                            body: fd
                        });
                        if (!res.ok) throw new Error(res.statusText);
                        const data = await res.json();
                        if (data.url) this.image = data.url;
                    } catch (err) {
                        alert('Image upload failed. Please try again.');
                    } finally {
                        this.uploading = false;
                        e.target.value = '';
                    }
                },

                async saveCategory() {
                    if (!this.newCatName.trim() || this.addingCat) return;
                    this.addingCat = true;
                    this.catError = '';
                    try {
                        const fd = new FormData();
                        fd.append('name', this.newCatName.trim());
                        fd.append('color', this.newCatColor);
                        fd.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                        const res = await fetch('{{ route('cms.events.categories.store') }}', {
                            method: 'POST',
                            body: fd
                        });
                        const data = await res.json();
                        if (!res.ok) {
                            this.catError = data.message || 'Failed to save.';
                            return;
                        }
                        this.categories.push({
                            id: data.id,
                            name: data.name
                        });
                        this.selectedCat = String(data.id);
                        this.showCatModal = false;
                        this.newCatName = '';
                        this.newCatColor = '#3B82F6';
                    } catch {
                        this.catError = 'Network error. Please try again.';
                    } finally {
                        this.addingCat = false;
                    }
                },
            };
        }
    </script>
@endpush
