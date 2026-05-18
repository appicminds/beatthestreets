@extends('cms.layouts.app')
@section('title', isset($image) ? 'Edit Gallery Photo' : 'Add Gallery Photo')
@section('page-title', isset($image) ? 'Edit Gallery Photo' : 'Add Gallery Photo')
@section('breadcrumb', isset($image) ? 'Edit Photo' : 'Add Photo')

@section('content')
    <div x-data="galleryForm({{ Js::from($image?->image ?? '') }})" class="max-w-xl space-y-6">

        <a href="{{ route('cms.gallery.index') }}"
            class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-white transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Back to Gallery
        </a>

        @if ($errors->any())
            <div
                class="px-4 py-3 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl text-sm text-red-700 dark:text-red-300 space-y-1">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ isset($image) ? route('cms.gallery.update', $image) : route('cms.gallery.store') }}"
            class="space-y-6">
            @csrf
            @if (isset($image))
                @method('PUT')
            @endif
            <input type="hidden" name="image" :value="photo">

            <div
                class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 space-y-5">

                {{-- Photo Upload --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Photo <span
                            class="text-red-500">*</span></label>
                    <div class="space-y-3">
                        <div
                            class="w-full h-48 rounded-xl border-2 border-dashed border-slate-300 dark:border-slate-600 overflow-hidden flex items-center justify-center bg-slate-50 dark:bg-slate-800">
                            <template x-if="photo">
                                <img :src="photo" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!photo">
                                <div class="text-center">
                                    <svg class="w-10 h-10 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <p class="text-xs text-slate-400">Click to upload</p>
                                </div>
                            </template>
                        </div>
                        <div class="flex items-center gap-3">
                            <label
                                class="inline-flex items-center gap-2 cursor-pointer px-4 py-2 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-xl text-sm text-slate-700 dark:text-slate-300 transition"
                                :class="uploading ? 'opacity-60 pointer-events-none' : ''">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                </svg>
                                <span x-text="uploading ? 'Uploading…' : (photo ? 'Change Photo' : 'Upload Photo')"></span>
                                <input type="file" class="sr-only" accept="image/png,image/jpeg,image/webp"
                                    @change="uploadPhoto($event)">
                            </label>
                            <template x-if="photo">
                                <button type="button" @click="photo = ''"
                                    class="text-xs text-red-500 hover:text-red-700 transition">Remove</button>
                            </template>
                        </div>
                    </div>
                    @error('image')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Title --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Title <span
                            class="text-xs text-slate-400 font-normal">(optional)</span></label>
                    <input type="text" name="title" value="{{ old('title', $image->title ?? '') }}"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 transition">
                </div>

                {{-- Caption --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Caption</label>
                    <input type="text" name="caption" value="{{ old('caption', $image->caption ?? '') }}"
                        placeholder="Short description of the photo"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 transition">
                </div>

                {{-- Event --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Link to Event <span
                            class="text-xs text-slate-400 font-normal">(optional)</span></label>
                    <select name="event_id"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 transition">
                        <option value="">— Not linked —</option>
                        @foreach ($events as $ev)
                            <option value="{{ $ev->id }}"
                                {{ old('event_id', $image->event_id ?? '') == $ev->id ? 'selected' : '' }}>
                                {{ $ev->title }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Order + Active --}}
                <div class="grid grid-cols-2 gap-4 items-end">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Display
                            Order</label>
                        <input type="number" name="order" value="{{ old('order', $image->order ?? 0) }}" min="0"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 transition">
                    </div>
                    <div>
                        <label class="flex items-center gap-3 cursor-pointer pt-5">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1"
                                {{ old('is_active', $image->is_active ?? true) ? 'checked' : '' }}
                                class="w-4 h-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                            <span class="text-sm text-slate-700 dark:text-slate-300">Active</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('cms.gallery.index') }}"
                    class="px-4 py-2 text-sm text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-700 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800 transition">Cancel</a>
                <button type="submit"
                    class="px-5 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium rounded-xl transition">
                    {{ isset($image) ? 'Update Photo' : 'Add to Gallery' }}
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        function galleryForm(initialPhoto) {
            return {
                photo: initialPhoto || '',
                uploading: false,
                async uploadPhoto(event) {
                    const file = event.target.files[0];
                    if (!file) return;
                    this.uploading = true;
                    try {
                        const fd = new FormData();
                        fd.append('image', file);
                        fd.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                        const res = await fetch('{{ route('cms.gallery.upload-image') }}', {
                            method: 'POST',
                            body: fd
                        });
                        const data = await res.json();
                        if (data.url) this.photo = data.url;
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
