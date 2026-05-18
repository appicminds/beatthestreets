@extends('cms.layouts.app')
@section('title', isset($video) ? 'Edit Impact Video' : 'Add Impact Video')
@section('page-title', isset($video) ? 'Edit Impact Video' : 'Add Impact Video')
@section('breadcrumb', isset($video) ? 'Edit Video' : 'Add Video')

@section('content')
    <div x-data="impactForm({{ Js::from($video?->thumbnail ?? '') }}, {{ Js::from($video?->video_url ?? '') }})" class="max-w-2xl space-y-6">

        <a href="{{ route('cms.impact.index') }}"
            class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-white transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Back to Impact Videos
        </a>

        @if ($errors->any())
            <div
                class="px-4 py-3 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl text-sm text-red-700 dark:text-red-300 space-y-1">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ isset($video) ? route('cms.impact.update', $video) : route('cms.impact.store') }}"
            class="space-y-6">
            @csrf
            @if (isset($video))
                @method('PUT')
            @endif
            <input type="hidden" name="thumbnail" :value="thumbnail">

            <div
                class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 space-y-5">

                {{-- Video URL --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Video URL <span
                            class="text-red-500">*</span></label>
                    <input type="url" name="video_url" x-model="videoUrl" required
                        placeholder="https://youtube.com/watch?v=… or https://vimeo.com/…"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 transition @error('video_url') border-red-400 @enderror">
                    @error('video_url')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-slate-400">YouTube and Vimeo URLs supported. Thumbnail is auto-fetched from
                        YouTube.</p>
                </div>

                {{-- Embed preview --}}
                <template x-if="embedUrl">
                    <div class="rounded-xl overflow-hidden bg-black aspect-video">
                        <iframe :src="embedUrl" class="w-full h-full" frameborder="0" allowfullscreen></iframe>
                    </div>
                </template>

                {{-- Manual Thumbnail --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Custom Thumbnail <span
                            class="text-xs text-slate-400 font-normal">(optional — YouTube auto-fetches)</span></label>
                    <div class="flex items-start gap-4">
                        <div
                            class="w-32 h-20 rounded-xl border-2 border-dashed border-slate-300 dark:border-slate-600 overflow-hidden flex items-center justify-center bg-slate-50 dark:bg-slate-800 shrink-0">
                            <template x-if="thumbnail">
                                <img :src="thumbnail" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!thumbnail && ytAutoThumb">
                                <img :src="ytAutoThumb" class="w-full h-full object-cover opacity-60">
                            </template>
                            <template x-if="!thumbnail && !ytAutoThumb">
                                <svg class="w-6 h-6 text-slate-300" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" />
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
                                <span x-text="uploading ? 'Uploading…' : 'Upload Thumbnail'"></span>
                                <input type="file" class="sr-only" accept="image/png,image/jpeg,image/webp"
                                    @change="uploadThumbnail($event)">
                            </label>
                            <template x-if="thumbnail">
                                <button type="button" @click="thumbnail = ''"
                                    class="text-xs text-red-500 hover:text-red-700 transition">Remove custom</button>
                            </template>
                        </div>
                    </div>
                </div>

                {{-- Title --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Title <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $video->title ?? '') }}" required
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 transition">
                </div>

                {{-- Description --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Description</label>
                    <textarea name="description" rows="3"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 transition">{{ old('description', $video->description ?? '') }}</textarea>
                </div>

                {{-- Order + Active --}}
                <div class="grid grid-cols-2 gap-4 items-end">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Display
                            Order</label>
                        <input type="number" name="order" value="{{ old('order', $video->order ?? 0) }}" min="0"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 transition">
                    </div>
                    <div>
                        <label class="flex items-center gap-3 cursor-pointer pt-5">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1"
                                {{ old('is_active', $video->is_active ?? true) ? 'checked' : '' }}
                                class="w-4 h-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                            <span class="text-sm text-slate-700 dark:text-slate-300">Active</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('cms.impact.index') }}"
                    class="px-4 py-2 text-sm text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-700 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800 transition">Cancel</a>
                <button type="submit"
                    class="px-5 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium rounded-xl transition">
                    {{ isset($video) ? 'Update Video' : 'Add Video' }}
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        function impactForm(initialThumb, initialUrl) {
            return {
                thumbnail: initialThumb || '',
                videoUrl: initialUrl || '',
                uploading: false,
                get embedUrl() {
                    const url = this.videoUrl.trim();
                    let id;
                    // YouTube
                    let m = url.match(/youtube\.com\/watch\?v=([a-zA-Z0-9_-]{11})/);
                    if (m) return `https://www.youtube.com/embed/${m[1]}`;
                    m = url.match(/youtu\.be\/([a-zA-Z0-9_-]{11})/);
                    if (m) return `https://www.youtube.com/embed/${m[1]}`;
                    // Vimeo
                    m = url.match(/vimeo\.com\/(\d+)/);
                    if (m) return `https://player.vimeo.com/video/${m[1]}`;
                    return null;
                },
                get ytAutoThumb() {
                    const url = this.videoUrl.trim();
                    let m = url.match(/youtube\.com\/watch\?v=([a-zA-Z0-9_-]{11})/) || url.match(
                        /youtu\.be\/([a-zA-Z0-9_-]{11})/);
                    if (m) return `https://img.youtube.com/vi/${m[1]}/hqdefault.jpg`;
                    return null;
                },
                async uploadThumbnail(event) {
                    const file = event.target.files[0];
                    if (!file) return;
                    this.uploading = true;
                    try {
                        const fd = new FormData();
                        fd.append('image', file);
                        fd.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                        const res = await fetch('{{ route('cms.impact.upload-thumbnail') }}', {
                            method: 'POST',
                            body: fd
                        });
                        const data = await res.json();
                        if (data.url) this.thumbnail = data.url;
                    } catch (e) {
                        alert('Upload failed.');
                    } finally {
                        this.uploading = false;
                        event.target.value = '';
                    }
                },
            };
        }
    </script>
@endpush
