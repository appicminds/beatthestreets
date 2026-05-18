@extends('cms.layouts.app')
@section('title', isset($service) ? 'Edit Service' : 'New Service')
@section('page-title', isset($service) ? 'Edit Service' : 'New Service')
@section('breadcrumb', isset($service) ? 'Edit Service' : 'New Service')

@section('content')
    <div x-data="serviceForm({{ Js::from($service?->image ?? '') }})" class="max-w-2xl space-y-6">

        <a href="{{ route('cms.services.index') }}"
            class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-white transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Back to Services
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
            action="{{ isset($service) ? route('cms.services.update', $service) : route('cms.services.store') }}"
            class="space-y-6">
            @csrf
            @if (isset($service))
                @method('PUT')
            @endif
            <input type="hidden" name="image" :value="image">

            <div
                class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 space-y-5">
                <h3 class="text-sm font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Service
                    Details</h3>

                {{-- Image --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Cover Image</label>
                    <div class="flex items-start gap-4">
                        <div
                            class="w-32 h-24 rounded-xl border-2 border-dashed border-slate-300 dark:border-slate-600 overflow-hidden flex items-center justify-center bg-slate-50 dark:bg-slate-800 shrink-0">
                            <template x-if="image">
                                <img :src="image" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!image">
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
                            <p class="text-xs text-slate-400">PNG, JPG, WEBP — max 3 MB</p>
                        </div>
                    </div>
                </div>

                {{-- Name --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Name <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $service->name ?? '') }}" required
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition @error('name') border-red-400 @enderror">
                    @error('name')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Slug --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Slug <span
                            class="text-xs text-slate-400 font-normal">(auto-generated if blank)</span></label>
                    <input type="text" name="slug" value="{{ old('slug', $service->slug ?? '') }}"
                        placeholder="e.g. after-school-program"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                </div>

                {{-- Icon --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Icon <span
                            class="text-xs text-slate-400 font-normal">(e.g. heroicon class or emoji)</span></label>
                    <input type="text" name="icon" value="{{ old('icon', $service->icon ?? '') }}"
                        placeholder="🎨 or CSS class name"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                </div>

                {{-- Description --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Description</label>
                    <textarea name="description" rows="4" placeholder="Describe this service or workshop…"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">{{ old('description', $service->description ?? '') }}</textarea>
                </div>

                {{-- Order & Active --}}
                <div class="grid grid-cols-2 gap-4 items-end">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Display
                            Order</label>
                        <input type="number" name="order" value="{{ old('order', $service->order ?? 0) }}" min="0"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                    </div>
                    <div>
                        <label class="flex items-center gap-3 cursor-pointer pt-5">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1"
                                {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }}
                                class="w-4 h-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                            <span class="text-sm text-slate-700 dark:text-slate-300">Active</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('cms.services.index') }}"
                    class="px-4 py-2 text-sm text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-700 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800 transition">Cancel</a>
                <button type="submit"
                    class="px-5 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium rounded-xl transition">
                    {{ isset($service) ? 'Update Service' : 'Create Service' }}
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        function serviceForm(initialImage) {
            return {
                image: initialImage || '',
                uploading: false,
                async uploadImage(event) {
                    const file = event.target.files[0];
                    if (!file) return;
                    this.uploading = true;
                    try {
                        const fd = new FormData();
                        fd.append('image', file);
                        fd.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                        const res = await fetch('{{ route('cms.services.upload-image') }}', {
                            method: 'POST',
                            body: fd
                        });
                        const data = await res.json();
                        if (data.url) this.image = data.url;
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
