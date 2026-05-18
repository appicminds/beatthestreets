@extends('cms.layouts.app')
@section('title', isset($career) ? 'Edit Career' : 'New Career')
@section('page-title', isset($career) ? 'Edit Career' : 'Add Career')
@section('breadcrumb')
    <a href="{{ route('cms.careers.index') }}" class="hover:text-brand-600 transition">Careers</a>
    <span class="mx-2 text-slate-400">/</span>
    {{ isset($career) ? 'Edit' : 'Add' }}
@endsection

@section('content')
    <div class="max-w-3xl mx-auto">
        <form method="POST" action="{{ isset($career) ? route('cms.careers.update', $career) : route('cms.careers.store') }}"
            enctype="multipart/form-data"
            class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 space-y-5">
            @csrf
            @if (isset($career))
                @method('PUT')
            @endif

            {{-- Name --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">
                    Career Name <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name" value="{{ old('name', $career->name ?? '') }}" required
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 transition @error('name') ring-1 ring-red-400 @enderror"
                    placeholder="e.g. Software Developer">
                @error('name')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Description --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Description</label>
                <textarea name="description" rows="4"
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 transition @error('description') ring-1 ring-red-400 @enderror"
                    placeholder="Brief description of what this career entails…">{{ old('description', $career->description ?? '') }}</textarea>
                @error('description')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Education + Location --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Education Level</label>
                    <select name="education_level"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 transition">
                        <option value="">Select level</option>
                        @foreach (['high_school' => 'High School', 'associate' => 'Associate', 'bachelor' => "Bachelor's", 'master' => "Master's", 'doctorate' => 'Doctorate', 'certificate' => 'Certificate', 'vocational' => 'Vocational'] as $v => $l)
                            <option value="{{ $v }}"
                                {{ old('education_level', $career->education_level ?? '') === $v ? 'selected' : '' }}>
                                {{ $l }}
                            </option>
                        @endforeach
                    </select>
                    @error('education_level')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Typical
                        Location</label>
                    <select name="location"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 transition">
                        <option value="">— Select Location —</option>
                        @foreach (['onsite' => 'Onsite', 'remote' => 'Remote', 'hybrid' => 'Hybrid'] as $v => $l)
                            <option value="{{ $v }}"
                                {{ old('location', $career->location ?? '') === $v ? 'selected' : '' }}>
                                {{ $l }}
                            </option>
                        @endforeach
                    </select>
                    @error('location')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- O*NET Code --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">
                    O*NET Code
                    <span class="text-xs font-normal text-slate-400 ml-1">(e.g. 15-1252.00)</span>
                </label>
                <input type="text" name="onet_code" value="{{ old('onet_code', $career->onet_code ?? '') }}"
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-brand-500 transition @error('onet_code') ring-1 ring-red-400 @enderror"
                    placeholder="XX-XXXX.XX">
                @error('onet_code')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Cover Image --}}
            <div x-data="{
                preview: '{{ isset($career) && $career->image ? asset('storage/' . $career->image) : '' }}',
                onChange(e) {
                    const file = e.target.files[0];
                    if (file) this.preview = URL.createObjectURL(file);
                },
                remove() {
                    this.preview = '';
                    $refs.imageInput.value = '';
                    $refs.removeFlag.value = '1';
                }
            }">
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">
                    Career Image
                    <span class="text-xs font-normal text-slate-400 ml-1">(JPEG, PNG, WebP — max 2 MB)</span>
                </label>
                <template x-if="preview">
                    <div class="relative inline-block mb-2">
                        <img :src="preview"
                            class="h-32 w-48 object-cover rounded-xl border border-slate-200 dark:border-slate-700">
                        <button type="button" x-on:click="remove()"
                            class="absolute -top-2 -right-2 w-6 h-6 rounded-full bg-red-500 text-white text-xs flex items-center justify-center hover:bg-red-600 transition">
                            ✕
                        </button>
                    </div>
                </template>
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp" x-ref="imageInput"
                    x-on:change="onChange($event)"
                    class="block text-sm text-slate-600 dark:text-slate-400 file:mr-3 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100 transition @error('image') ring-1 ring-red-400 rounded-lg @enderror">
                <input type="hidden" name="remove_image" value="0" x-ref="removeFlag">
                @error('image')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Active toggle --}}
            <div class="flex items-center gap-3 py-1">
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" class="sr-only peer"
                        {{ old('is_active', isset($career) ? $career->is_active : true) ? 'checked' : '' }}>
                    <div
                        class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-brand-500 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-brand-600">
                    </div>
                </label>
                <span class="text-sm text-slate-700 dark:text-slate-300">Active (visible to users)</span>
            </div>

            {{-- Submit --}}
            <div class="flex items-center justify-end gap-3 pt-2 border-t border-slate-100 dark:border-slate-800">
                <a href="{{ route('cms.careers.index') }}"
                    class="px-4 py-2 text-sm text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-700 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                    Cancel
                </a>
                <button type="submit"
                    class="px-5 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium rounded-xl transition">
                    {{ isset($career) ? 'Update Career' : 'Create Career' }}
                </button>
            </div>
        </form>
    </div>
@endsection
