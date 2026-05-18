@extends('cms.layouts.app')
@section('title', isset($program) ? 'Edit Program' : 'Create Program')
@section('page-title', isset($program) ? 'Edit Program' : 'New Program')
@section('breadcrumb', isset($program) ? 'Edit Program' : 'Create Program')

@php
    $sectionsData = is_array($sections)
        ? array_values(
            array_map(
                fn($s) => [
                    'title' => $s['title'] ?? '',
                    'content' => $s['content'] ?? '',
                    'image' => $s['image'] ?? '',
                    'layout' => $s['layout'] ?? 'image-right',
                    'is_active' => (bool) ($s['is_active'] ?? true),
                ],
                $sections,
            ),
        )
        : [];
@endphp

@section('content')
    <div x-data="programForm({{ Js::from($sectionsData) }}, {{ Js::from($program?->cover_image ?? '') }}, {{ Js::from($program?->video_url ?? '') }})" class="max-w-3xl space-y-6">

        {{-- Back --}}
        <a href="{{ route('cms.programs.index') }}"
            class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-white transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Back to Programs
        </a>

        {{-- Errors --}}
        @if ($errors->any())
            <div
                class="px-4 py-3 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl text-sm text-red-700 dark:text-red-300 space-y-1">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST"
            action="{{ isset($program) ? route('cms.programs.update', $program) : route('cms.programs.store') }}"
            @submit.prevent="prepareSubmit(); $el.submit()" class="space-y-6">
            @csrf
            @if (isset($program))
                @method('PUT')
            @endif

            {{-- Hidden fields populated by Alpine --}}
            <input type="hidden" name="cover_image" :value="coverImage">
            <input type="hidden" name="sections_json" id="sections_json">

            {{-- ─── Basic Info ──────────────────────────────────────────────────── --}}
            <div
                class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 space-y-5">
                <h3 class="text-sm font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Basic Info
                </h3>

                {{-- Title --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Program Title <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $program->title ?? '') }}" required
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition @error('title') border-red-400 @enderror">
                    @error('title')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Category --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Category</label>
                    <input type="text" name="category" value="{{ old('category', $program->category ?? '') }}"
                        placeholder="e.g. Arts, Sports, Tech"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                </div>

                {{-- Short Description --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Short
                        Description</label>
                    <textarea name="description" rows="3"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">{{ old('description', $program->description ?? '') }}</textarea>
                </div>

                {{-- Full Description --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Full
                        Description</label>
                    <textarea name="long_description" rows="5"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">{{ old('long_description', $program->long_description ?? '') }}</textarea>
                </div>
            </div>

            {{-- ─── Media ───────────────────────────────────────────────────────── --}}
            <div
                class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 space-y-5">
                <h3 class="text-sm font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Media</h3>

                {{-- Cover Image --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Cover Image</label>
                    <div class="flex items-start gap-4">
                        <div
                            class="w-36 h-24 rounded-xl border-2 border-dashed border-slate-300 dark:border-slate-600 overflow-hidden flex items-center justify-center bg-slate-50 dark:bg-slate-800 shrink-0">
                            <template x-if="coverImage">
                                <img :src="coverImage" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!coverImage">
                                <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </template>
                        </div>
                        <div class="flex-1 space-y-2">
                            <label
                                class="inline-flex items-center gap-2 cursor-pointer px-4 py-2 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-xl text-sm text-slate-700 dark:text-slate-300 transition"
                                :class="coverUploading ? 'opacity-60 pointer-events-none' : ''">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                </svg>
                                <span x-text="coverUploading ? 'Uploading…' : 'Upload Image'"></span>
                                <input type="file" class="sr-only" accept="image/png,image/jpeg,image/webp"
                                    @change="uploadCoverImage($event)">
                            </label>
                            <template x-if="coverImage">
                                <button type="button" @click="coverImage = ''"
                                    class="text-xs text-red-500 hover:text-red-700 transition">Remove</button>
                            </template>
                            <p class="text-xs text-slate-400">PNG, JPG, WEBP — max 3 MB</p>
                        </div>
                    </div>
                </div>

                {{-- Video URL --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Video URL</label>
                    <input type="url" name="video_url" x-model="videoUrl"
                        placeholder="https://www.youtube.com/watch?v=..."
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition @error('video_url') border-red-400 @enderror">
                    @error('video_url')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror

                    {{-- Embed preview --}}
                    <template x-if="videoEmbedUrl()">
                        <div
                            class="mt-3 rounded-xl overflow-hidden border border-slate-200 dark:border-slate-700 aspect-video">
                            <iframe :src="videoEmbedUrl()" class="w-full h-full" frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen></iframe>
                        </div>
                    </template>
                </div>
            </div>

            {{-- ─── Program Details ─────────────────────────────────────────────── --}}
            <div
                class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 space-y-5">
                <h3 class="text-sm font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Program
                    Details</h3>

                {{-- Schedule & Duration --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Schedule</label>
                        <input type="text" name="schedule" value="{{ old('schedule', $program->schedule ?? '') }}"
                            placeholder="e.g. Mon / Wed 4–6 PM"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Duration</label>
                        <input type="text" name="duration" value="{{ old('duration', $program->duration ?? '') }}"
                            placeholder="e.g. 12 weeks"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                    </div>
                </div>

                {{-- Location --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Location</label>
                    <input type="text" name="location" value="{{ old('location', $program->location ?? '') }}"
                        placeholder="e.g. 123 Main St, Brooklyn NY"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition @error('location') border-red-400 @enderror">
                    @error('location')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Age & Order --}}
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Min Age</label>
                        <input type="number" name="age_min" value="{{ old('age_min', $program->age_min ?? '') }}"
                            min="0"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                        @error('age_min')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Max Age</label>
                        <input type="number" name="age_max" value="{{ old('age_max', $program->age_max ?? '') }}"
                            min="0"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                        @error('age_max')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Display
                            Order</label>
                        <input type="number" name="order" value="{{ old('order', $program->order ?? 0) }}"
                            min="0"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                    </div>
                </div>

                {{-- Active --}}
                <div>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1"
                            {{ old('is_active', $program->is_active ?? true) ? 'checked' : '' }}
                            class="w-4 h-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                        <span class="text-sm text-slate-700 dark:text-slate-300">Active (visible on frontend)</span>
                    </label>
                </div>
            </div>

            {{-- ─── Content Sections ────────────────────────────────────────────── --}}
            <div
                class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                            Content Sections</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Repeatable blocks displayed on the program detail page</p>
                    </div>
                    <button type="button" @click="addSection()"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium rounded-xl transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Add Section
                    </button>
                </div>

                {{-- Empty state --}}
                <template x-if="sections.length === 0">
                    <div
                        class="text-center py-10 text-sm text-slate-400 border-2 border-dashed border-slate-200 dark:border-slate-700 rounded-xl">
                        No sections yet. Click "Add Section" to start building the page content.
                    </div>
                </template>

                {{-- Section cards --}}
                <div class="space-y-4">
                    <template x-for="(section, index) in sections" :key="index">
                        <div class="border border-slate-200 dark:border-slate-700 rounded-xl overflow-hidden">
                            {{-- Header --}}
                            <div
                                class="flex items-center justify-between px-4 py-3 bg-slate-50 dark:bg-slate-800/60 border-b border-slate-200 dark:border-slate-700">
                                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider"
                                    x-text="'Section ' + (index + 1)"></span>
                                <div class="flex items-center gap-3">
                                    <label class="flex items-center gap-1.5 text-xs text-slate-500 cursor-pointer">
                                        <input type="checkbox" x-model="section.is_active"
                                            class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                                        Active
                                    </label>
                                    <button type="button" @click="removeSection(index)"
                                        class="p-1 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            {{-- Body --}}
                            <div class="p-4 space-y-4">
                                {{-- Title --}}
                                <div>
                                    <label
                                        class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Section
                                        Title</label>
                                    <input type="text" x-model="section.title" placeholder="Heading (optional)"
                                        class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                                </div>

                                {{-- Content --}}
                                <div>
                                    <label
                                        class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Content</label>
                                    <textarea x-model="section.content" rows="4" placeholder="Section body text…"
                                        class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition"></textarea>
                                </div>

                                {{-- Layout + Image row --}}
                                <div class="grid grid-cols-2 gap-4 items-start">
                                    <div>
                                        <label
                                            class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Image
                                            Layout</label>
                                        <select x-model="section.layout"
                                            class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                                            <option value="image-right">Image Right</option>
                                            <option value="image-left">Image Left</option>
                                            <option value="text-only">Text Only</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label
                                            class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Section
                                            Image</label>
                                        <div class="flex items-center gap-2">
                                            <label
                                                class="inline-flex items-center gap-1.5 cursor-pointer px-3 py-2 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-lg text-xs text-slate-600 dark:text-slate-300 transition"
                                                :class="section._uploading ? 'opacity-60 pointer-events-none' : ''">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                                </svg>
                                                <span x-text="section._uploading ? 'Uploading…' : 'Upload'"></span>
                                                <input type="file" class="sr-only"
                                                    accept="image/png,image/jpeg,image/webp"
                                                    @change="uploadSectionImage($event, index)">
                                            </label>
                                            <template x-if="section.image">
                                                <button type="button" @click="section.image = ''"
                                                    class="text-xs text-red-400 hover:text-red-600 transition">✕</button>
                                            </template>
                                        </div>
                                    </div>
                                </div>

                                {{-- Image preview --}}
                                <template x-if="section.image">
                                    <div
                                        class="relative w-full h-36 rounded-lg overflow-hidden border border-slate-200 dark:border-slate-700">
                                        <img :src="section.image" class="w-full h-full object-cover">
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- ─── Submit ──────────────────────────────────────────────────────── --}}
            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('cms.programs.index') }}"
                    class="px-4 py-2 text-sm text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-700 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                    Cancel
                </a>
                <button type="submit"
                    class="px-5 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium rounded-xl transition">
                    {{ isset($program) ? 'Update Program' : 'Create Program' }}
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        function programForm(initialSections, initialCover, initialVideoUrl) {
            return {
                coverImage: initialCover || '',
                coverUploading: false,
                videoUrl: initialVideoUrl || '',

                videoEmbedUrl() {
                    const url = this.videoUrl.trim();
                    if (!url) return '';
                    const yt = url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([A-Za-z0-9_-]{11})/);
                    if (yt) return 'https://www.youtube.com/embed/' + yt[1];
                    const vm = url.match(/vimeo\.com\/(\d+)/);
                    if (vm) return 'https://player.vimeo.com/video/' + vm[1];
                    return '';
                },

                sections: (initialSections || []).map(s => ({
                    title: s.title || '',
                    content: s.content || '',
                    image: s.image || '',
                    layout: s.layout || 'image-right',
                    is_active: s.is_active !== false,
                    _uploading: false,
                })),

                async uploadCoverImage(event) {
                    const file = event.target.files[0];
                    if (!file) return;
                    this.coverUploading = true;
                    try {
                        const fd = new FormData();
                        fd.append('image', file);
                        fd.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                        const res = await fetch('{{ route('cms.programs.upload-image') }}', {
                            method: 'POST',
                            body: fd
                        });
                        const data = await res.json();
                        if (data.url) this.coverImage = data.url;
                    } catch (e) {
                        alert('Image upload failed. Please try again.');
                    } finally {
                        this.coverUploading = false;
                        event.target.value = '';
                    }
                },

                addSection() {
                    this.sections.push({
                        title: '',
                        content: '',
                        image: '',
                        layout: 'image-right',
                        is_active: true,
                        _uploading: false,
                    });
                },

                removeSection(i) {
                    this.sections.splice(i, 1);
                },

                async uploadSectionImage(event, index) {
                    const file = event.target.files[0];
                    if (!file) return;
                    this.sections[index]._uploading = true;
                    try {
                        const fd = new FormData();
                        fd.append('image', file);
                        fd.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                        const res = await fetch('{{ route('cms.programs.upload-image') }}', {
                            method: 'POST',
                            body: fd
                        });
                        const data = await res.json();
                        if (data.url) this.sections[index].image = data.url;
                    } catch (e) {
                        alert('Image upload failed. Please try again.');
                    } finally {
                        this.sections[index]._uploading = false;
                        event.target.value = '';
                    }
                },

                prepareSubmit() {
                    const clean = this.sections.map(({
                        _uploading,
                        ...s
                    }) => s);
                    document.getElementById('sections_json').value = JSON.stringify(clean);
                },
            };
        }
    </script>
@endpush
