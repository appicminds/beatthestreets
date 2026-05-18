@extends('cms.layouts.app')
@section('title', isset($resource) ? 'Edit Resource' : 'New Resource')
@section('page-title', isset($resource) ? 'Edit Resource' : 'New Resource')
@section('breadcrumb', isset($resource) ? 'Edit Resource' : 'New Resource')

@section('content')
    <div x-data="resourceForm({{ Js::from($resource?->thumbnail ?? '') }})" class="max-w-2xl space-y-6">

        <a href="{{ route('cms.resources.index') }}"
            class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-white transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Back to Resources
        </a>

        @if ($errors->any())
            <div
                class="px-4 py-3 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl text-sm text-red-700 dark:text-red-300 space-y-1">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST"
            action="{{ isset($resource) ? route('cms.resources.update', $resource) : route('cms.resources.store') }}"
            class="space-y-6">
            @csrf
            @if (isset($resource))
                @method('PUT')
            @endif
            <input type="hidden" name="thumbnail" :value="thumbnail">

            <div
                class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 space-y-5">
                <h3 class="text-sm font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Resource
                    Details</h3>

                {{-- Thumbnail --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Thumbnail Image</label>
                    <div class="flex items-start gap-4">
                        <div
                            class="w-32 h-24 rounded-xl border-2 border-dashed border-slate-300 dark:border-slate-600 overflow-hidden flex items-center justify-center bg-slate-50 dark:bg-slate-800 shrink-0">
                            <template x-if="thumbnail">
                                <img :src="thumbnail" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!thumbnail">
                                <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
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
                                    class="text-xs text-red-500 hover:text-red-700 transition">Remove</button>
                            </template>
                            <p class="text-xs text-slate-400">PNG, JPG, WEBP — max 3 MB</p>
                        </div>
                    </div>
                </div>

                {{-- Title --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Title <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $resource->title ?? '') }}" required
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition @error('title') border-red-400 @enderror">
                    @error('title')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Type --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Type <span
                            class="text-red-500">*</span></label>
                    <select name="type"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                        @foreach (['link' => 'Link', 'pdf' => 'PDF', 'video' => 'Video', 'document' => 'Document'] as $val => $lbl)
                            <option value="{{ $val }}"
                                {{ old('type', $resource->type ?? 'link') === $val ? 'selected' : '' }}>{{ $lbl }}
                            </option>
                        @endforeach
                    </select>
                    @error('type')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- URL --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">URL / Link</label>
                    <input type="url" name="url" value="{{ old('url', $resource->url ?? '') }}"
                        placeholder="https://…"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition @error('url') border-red-400 @enderror">
                    @error('url')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Description --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Description</label>
                    <textarea name="description" rows="3" placeholder="Brief description of this resource…"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">{{ old('description', $resource->description ?? '') }}</textarea>
                </div>

                {{-- Order & Active --}}
                <div class="grid grid-cols-2 gap-4 items-end">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Display
                            Order</label>
                        <input type="number" name="order" value="{{ old('order', $resource->order ?? 0) }}"
                            min="0"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                    </div>
                    <div>
                        <label class="flex items-center gap-3 cursor-pointer pt-5">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1"
                                {{ old('is_active', $resource->is_active ?? true) ? 'checked' : '' }}
                                class="w-4 h-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                            <span class="text-sm text-slate-700 dark:text-slate-300">Active</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('cms.resources.index') }}"
                    class="px-4 py-2 text-sm text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-700 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800 transition">Cancel</a>
                <button type="submit"
                    class="px-5 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium rounded-xl transition">
                    {{ isset($resource) ? 'Update Resource' : 'Create Resource' }}
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        function resourceForm(initialThumbnail) {
            return {
                thumbnail: initialThumbnail || '',
                uploading: false,
                async uploadThumbnail(event) {
                    const file = event.target.files[0];
                    if (!file) return;
                    this.uploading = true;
                    try {
                        const fd = new FormData();
                        fd.append('image', file);
                        fd.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                        const res = await fetch('{{ route('cms.resources.upload-thumbnail') }}', {
                            method: 'POST',
                            body: fd
                        });
                        const data = await res.json();
                        if (data.url) this.thumbnail = data.url;
                    } catch (e) {
                        alert('Upload failed. Please try again.');
                    } finally {
                        this.uploading = false;
                        event.target.value = '';
                    }
                },
            };
        }
    </script>
@endpush
