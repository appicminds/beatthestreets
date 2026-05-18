@extends('cms.layouts.app')
@section('title', $page ? 'Edit: ' . $page->title : 'Create Page')
@section('page-title', $page ? 'Edit Page' : 'Create Page')
@section('breadcrumb')
    <a href="{{ route('cms.pages.index') }}" class="text-brand-400 hover:text-brand-300 transition">Pages</a>
    <svg class="w-3 h-3 mx-1 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
    </svg>
    {{ $page ? 'Edit' : 'Create' }}
@endsection

@section('content')
    <div class="max-w-4xl space-y-6" x-data="pageBuilderData()">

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

        <form method="POST" action="{{ $page ? route('cms.pages.update', $page) : route('cms.pages.store') }}"
            @submit="handleSubmit($el)">
            @csrf
            @if ($page)
                @method('PUT')
            @endif
            <input type="hidden" name="sections_json" id="sections_json">

            {{-- ── Page Meta ───────────────────────────────────────────────────── --}}
            <div
                class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 space-y-5">
                <h3 class="text-base font-semibold text-slate-800 dark:text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Page Settings
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Title *</label>
                        <input type="text" name="title" value="{{ old('title', $page?->title) }}" required
                            @input="if (!{{ $page ? 'true' : 'false' }}) $el.closest('form').querySelector('[name=slug]').value = slugify($el.value)"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Slug *
                            <span class="text-slate-400 font-normal text-xs">(URL-safe, e.g. about-us)</span>
                        </label>
                        <input type="text" name="slug" value="{{ old('slug', $page?->slug) }}" required
                            pattern="[a-z0-9\-]+"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Type *</label>
                        <select name="type"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                            @foreach (['home' => 'Home', 'about' => 'About', 'contact' => 'Contact', 'custom' => 'Custom'] as $val => $lbl)
                                <option value="{{ $val }}"
                                    {{ old('type', $page?->type) === $val ? 'selected' : '' }}>{{ $lbl }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-center gap-3 pt-5">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <div class="relative">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" value="1"
                                    {{ old('is_active', $page?->is_active ?? true) ? 'checked' : '' }}
                                    class="sr-only peer">
                                <div
                                    class="w-10 h-6 rounded-full bg-slate-200 dark:bg-slate-700 peer-checked:bg-brand-600 transition-colors">
                                </div>
                                <div
                                    class="absolute left-1 top-1 w-4 h-4 rounded-full bg-white shadow transition-transform peer-checked:translate-x-4">
                                </div>
                            </div>
                            <span class="text-sm text-slate-700 dark:text-slate-300">Published (active)</span>
                        </label>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Meta Title</label>
                        <input type="text" name="meta_title" value="{{ old('meta_title', $page?->meta_title) }}"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Meta
                            Description</label>
                        <input type="text" name="meta_description"
                            value="{{ old('meta_description', $page?->meta_description) }}"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                    </div>
                </div>
            </div>

            {{-- ── Section Builder ─────────────────────────────────────────────── --}}
            <div
                class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200 dark:border-slate-700">
                    <h3 class="text-base font-semibold text-slate-800 dark:text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 10h16M4 14h16M4 18h7" />
                        </svg>
                        Page Sections
                        <span
                            class="text-xs font-normal text-slate-400 bg-slate-100 dark:bg-slate-800 px-2 py-0.5 rounded-full"
                            x-text="sections.length + ' section' + (sections.length !== 1 ? 's' : '')"></span>
                    </h3>
                </div>

                {{-- Section list --}}
                <div class="p-6 space-y-3" id="section-list">
                    <template x-if="sections.length === 0">
                        <div class="text-center py-8 text-slate-400 text-sm">
                            No sections yet. Add one below.
                        </div>
                    </template>

                    <template x-for="(section, i) in sections" :key="i">
                        <div class="rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden">
                            {{-- Section header --}}
                            <div
                                class="flex items-center gap-3 px-4 py-3 bg-slate-50 dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700">
                                <button type="button" @click="section.collapsed = !section.collapsed"
                                    class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 transition">
                                    <svg class="w-4 h-4 transition-transform" :class="section.collapsed ? '' : 'rotate-90'"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>

                                <select x-model="section.type" @change="onTypeChange(i, $event.target.value)"
                                    class="text-sm font-medium bg-transparent text-slate-700 dark:text-slate-300 border-none focus:ring-0 cursor-pointer">
                                    <template x-for="[key, label] in Object.entries(typeLabels)" :key="key">
                                        <option :value="key" :selected="section.type === key" x-text="label">
                                        </option>
                                    </template>
                                </select>

                                <div class="flex-1"></div>

                                <label class="flex items-center gap-1.5 text-xs text-slate-500 cursor-pointer">
                                    <input type="checkbox" x-model="section.is_active" class="rounded text-brand-600">
                                    Active
                                </label>

                                <div class="flex items-center gap-1">
                                    <button type="button" @click="moveUp(i)" :disabled="i === 0"
                                        class="p-1 rounded text-slate-400 hover:text-slate-600 disabled:opacity-30 disabled:cursor-not-allowed transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 15l7-7 7 7" />
                                        </svg>
                                    </button>
                                    <button type="button" @click="moveDown(i)" :disabled="i === sections.length - 1"
                                        class="p-1 rounded text-slate-400 hover:text-slate-600 disabled:opacity-30 disabled:cursor-not-allowed transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>
                                    <button type="button" @click="removeSection(i)"
                                        class="p-1 rounded text-slate-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition"
                                        onclick="return confirm('Remove this section?')">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            {{-- Section content fields --}}
                            <div x-show="!section.collapsed" x-cloak class="p-4 space-y-3">

                                {{-- HERO --}}
                                <template x-if="section.type === 'hero'">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div class="sm:col-span-2">
                                            <label
                                                class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Headline</label>
                                            <input type="text" x-model="section.content.headline"
                                                placeholder="Main headline…"
                                                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500">
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label
                                                class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Subheadline</label>
                                            <input type="text" x-model="section.content.subheadline"
                                                placeholder="Supporting text…"
                                                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500">
                                        </div>
                                        <div>
                                            <label
                                                class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">CTA
                                                Button Text</label>
                                            <input type="text" x-model="section.content.cta_text"
                                                placeholder="Learn More"
                                                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500">
                                        </div>
                                        <div>
                                            <label
                                                class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">CTA
                                                URL</label>
                                            <input type="text" x-model="section.content.cta_url" placeholder="/about"
                                                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500">
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label
                                                class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Background
                                                Image</label>
                                            <div class="flex items-start gap-3">
                                                <template x-if="section.content.image_url">
                                                    <div class="relative shrink-0">
                                                        <img :src="section.content.image_url" alt="Hero background"
                                                            class="w-24 h-16 object-cover rounded-lg border border-slate-200 dark:border-slate-600">
                                                        <button type="button" @click="clearSectionImage(i, 'image_url')"
                                                            class="absolute -top-1.5 -right-1.5 w-5 h-5 bg-red-500 hover:bg-red-600 text-white rounded-full flex items-center justify-center text-xs transition">
                                                            ×
                                                        </button>
                                                    </div>
                                                </template>
                                                <div class="flex-1">
                                                    <label :for="'hero_img_' + i"
                                                        class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-dashed border-slate-300 dark:border-slate-600 text-xs text-slate-500 hover:border-brand-500 hover:text-brand-600 cursor-pointer transition"
                                                        :class="imageUploading[i + '_image_url'] ?
                                                            'opacity-60 pointer-events-none' : ''">
                                                        <template x-if="!imageUploading[i + '_image_url']">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                            </svg>
                                                        </template>
                                                        <template x-if="imageUploading[i + '_image_url']">
                                                            <svg class="w-4 h-4 animate-spin" fill="none"
                                                                stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2" d="M4 12a8 8 0 018-8v8z" />
                                                            </svg>
                                                        </template>
                                                        <span
                                                            x-text="imageUploading[i + '_image_url'] ? 'Uploading…' : (section.content.image_url ? 'Change image' : 'Upload image')"></span>
                                                        <input :id="'hero_img_' + i" type="file"
                                                            accept="image/png,image/jpeg,image/webp" class="sr-only"
                                                            @change="uploadSectionImage(i, 'image_url', $event.target.files[0]); $event.target.value = ''">
                                                    </label>
                                                    <template x-if="imageError[i + '_image_url']">
                                                        <p class="mt-1 text-xs text-red-500"
                                                            x-text="imageError[i + '_image_url']"></p>
                                                    </template>
                                                    <template
                                                        x-if="section.content.image_url && !imageUploading[i + '_image_url']">
                                                        <p class="mt-1 text-xs text-slate-400 truncate"
                                                            x-text="section.content.image_url"></p>
                                                    </template>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </template>

                                {{-- ABOUT --}}
                                <template x-if="section.type === 'about'">
                                    <div class="space-y-3">
                                        <div>
                                            <label
                                                class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Title</label>
                                            <input type="text" x-model="section.content.title" placeholder="About Us"
                                                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500">
                                        </div>
                                        <div>
                                            <label
                                                class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Body</label>
                                            <textarea x-model="section.content.body" rows="4" placeholder="About section text…"
                                                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 resize-y"></textarea>
                                        </div>
                                        <div>
                                            <label
                                                class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Image</label>
                                            <div class="flex items-start gap-3">
                                                <template x-if="section.content.image_url">
                                                    <div class="relative shrink-0">
                                                        <img :src="section.content.image_url" alt="About image"
                                                            class="w-24 h-16 object-cover rounded-lg border border-slate-200 dark:border-slate-600">
                                                        <button type="button" @click="clearSectionImage(i, 'image_url')"
                                                            class="absolute -top-1.5 -right-1.5 w-5 h-5 bg-red-500 hover:bg-red-600 text-white rounded-full flex items-center justify-center text-xs transition">
                                                            ×
                                                        </button>
                                                    </div>
                                                </template>
                                                <div class="flex-1">
                                                    <label :for="'about_img_' + i"
                                                        class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-dashed border-slate-300 dark:border-slate-600 text-xs text-slate-500 hover:border-brand-500 hover:text-brand-600 cursor-pointer transition"
                                                        :class="imageUploading[i + '_image_url'] ?
                                                            'opacity-60 pointer-events-none' : ''">
                                                        <template x-if="!imageUploading[i + '_image_url']">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                            </svg>
                                                        </template>
                                                        <template x-if="imageUploading[i + '_image_url']">
                                                            <svg class="w-4 h-4 animate-spin" fill="none"
                                                                stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2" d="M4 12a8 8 0 018-8v8z" />
                                                            </svg>
                                                        </template>
                                                        <span
                                                            x-text="imageUploading[i + '_image_url'] ? 'Uploading…' : (section.content.image_url ? 'Change image' : 'Upload image')"></span>
                                                        <input :id="'about_img_' + i" type="file"
                                                            accept="image/png,image/jpeg,image/webp" class="sr-only"
                                                            @change="uploadSectionImage(i, 'image_url', $event.target.files[0]); $event.target.value = ''">
                                                    </label>
                                                    <template x-if="imageError[i + '_image_url']">
                                                        <p class="mt-1 text-xs text-red-500"
                                                            x-text="imageError[i + '_image_url']"></p>
                                                    </template>
                                                    <template
                                                        x-if="section.content.image_url && !imageUploading[i + '_image_url']">
                                                        <p class="mt-1 text-xs text-slate-400 truncate"
                                                            x-text="section.content.image_url"></p>
                                                    </template>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </template>

                                {{-- MISSION --}}
                                <template x-if="section.type === 'mission'">
                                    <div class="space-y-3">
                                        <div>
                                            <label
                                                class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Title</label>
                                            <input type="text" x-model="section.content.title"
                                                placeholder="Our Mission"
                                                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500">
                                        </div>
                                        <div>
                                            <label
                                                class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Body</label>
                                            <textarea x-model="section.content.body" rows="3" placeholder="Mission statement…"
                                                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 resize-y"></textarea>
                                        </div>
                                        <div>
                                            <label
                                                class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Pull
                                                Quote</label>
                                            <input type="text" x-model="section.content.quote"
                                                placeholder="Inspiring quote…"
                                                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500">
                                        </div>
                                        <div>
                                            <label
                                                class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Image</label>
                                            <div class="flex items-start gap-3">
                                                <template x-if="section.content.image_url">
                                                    <div class="relative shrink-0">
                                                        <img :src="section.content.image_url" alt="Mission image"
                                                            class="w-24 h-16 object-cover rounded-lg border border-slate-200 dark:border-slate-600">
                                                        <button type="button" @click="clearSectionImage(i, 'image_url')"
                                                            class="absolute -top-1.5 -right-1.5 w-5 h-5 bg-red-500 hover:bg-red-600 text-white rounded-full flex items-center justify-center text-xs transition">
                                                            ×
                                                        </button>
                                                    </div>
                                                </template>
                                                <div class="flex-1">
                                                    <label :for="'mission_img_' + i"
                                                        class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-dashed border-slate-300 dark:border-slate-600 text-xs text-slate-500 hover:border-brand-500 hover:text-brand-600 cursor-pointer transition"
                                                        :class="imageUploading[i + '_image_url'] ?
                                                            'opacity-60 pointer-events-none' : ''">
                                                        <template x-if="!imageUploading[i + '_image_url']">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                            </svg>
                                                        </template>
                                                        <template x-if="imageUploading[i + '_image_url']">
                                                            <svg class="w-4 h-4 animate-spin" fill="none"
                                                                stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2" d="M4 12a8 8 0 018-8v8z" />
                                                            </svg>
                                                        </template>
                                                        <span
                                                            x-text="imageUploading[i + '_image_url'] ? 'Uploading…' : (section.content.image_url ? 'Change image' : 'Upload image')"></span>
                                                        <input :id="'mission_img_' + i" type="file"
                                                            accept="image/png,image/jpeg,image/webp" class="sr-only"
                                                            @change="uploadSectionImage(i, 'image_url', $event.target.files[0]); $event.target.value = ''">
                                                    </label>
                                                    <template x-if="imageError[i + '_image_url']">
                                                        <p class="mt-1 text-xs text-red-500"
                                                            x-text="imageError[i + '_image_url']"></p>
                                                    </template>
                                                    <template
                                                        x-if="section.content.image_url && !imageUploading[i + '_image_url']">
                                                        <p class="mt-1 text-xs text-slate-400 truncate"
                                                            x-text="section.content.image_url"></p>
                                                    </template>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </template>

                                {{-- BLOG --}}
                                <template x-if="section.type === 'blog'">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <label
                                                class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Section
                                                Title</label>
                                            <input type="text" x-model="section.content.title" placeholder="Our Blog"
                                                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500">
                                        </div>
                                        <div>
                                            <label
                                                class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Subtitle</label>
                                            <input type="text" x-model="section.content.subtitle"
                                                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500">
                                        </div>
                                        <div>
                                            <label
                                                class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Category
                                                <span class="text-slate-400 font-normal">(filter posts)</span></label>
                                            <select x-model="section.content.category_slug"
                                                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500">
                                                <option value="">— All posts —</option>
                                                <template x-for="cat in postCategories" :key="cat.slug">
                                                    <option :value="cat.slug"
                                                        :selected="section.content.category_slug === cat.slug"
                                                        x-text="cat.name"></option>
                                                </template>
                                            </select>
                                        </div>
                                        <div>
                                            <label
                                                class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Post
                                                Limit</label>
                                            <input type="number" x-model.number="section.content.limit" min="1"
                                                max="50"
                                                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500">
                                        </div>
                                        <p class="sm:col-span-2 text-xs text-slate-400">
                                            Posts for the selected category are automatically embedded by the API.
                                        </p>
                                    </div>
                                </template>

                                {{-- TESTIMONIALS / LOCATION (title + subtitle only) --}}
                                <template x-if="['testimonials','location'].includes(section.type)">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <label
                                                class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Section
                                                Title</label>
                                            <input type="text" x-model="section.content.title"
                                                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500">
                                        </div>
                                        <div>
                                            <label
                                                class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Subtitle</label>
                                            <input type="text" x-model="section.content.subtitle"
                                                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500">
                                        </div>
                                        <p class="sm:col-span-2 text-xs text-slate-400">
                                            Content is pulled dynamically from the database.
                                        </p>
                                    </div>
                                </template>

                                {{-- CTA --}}
                                <template x-if="section.type === 'cta'">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div class="sm:col-span-2">
                                            <label
                                                class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Title</label>
                                            <input type="text" x-model="section.content.title"
                                                placeholder="Ready to get started?"
                                                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500">
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label
                                                class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Body</label>
                                            <textarea x-model="section.content.body" rows="2"
                                                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 resize-none"></textarea>
                                        </div>
                                        <div>
                                            <label
                                                class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Button
                                                Text</label>
                                            <input type="text" x-model="section.content.button_text"
                                                placeholder="Get in Touch"
                                                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500">
                                        </div>
                                        <div>
                                            <label
                                                class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Button
                                                URL</label>
                                            <input type="text" x-model="section.content.button_url"
                                                placeholder="/contact"
                                                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500">
                                        </div>
                                    </div>
                                </template>

                                {{-- TEAM MEMBERS --}}
                                <template x-if="section.type === 'team'">
                                    <div class="space-y-3">
                                        <p class="text-xs text-slate-500 dark:text-slate-400">Displays team members from
                                            the <strong>Team Members</strong> CMS section. Manage members there.</p>
                                        <div>
                                            <label
                                                class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Section
                                                Title</label>
                                            <input type="text" x-model="section.content.title" placeholder="Our Team"
                                                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500">
                                        </div>
                                        <div>
                                            <label
                                                class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Subtitle</label>
                                            <input type="text" x-model="section.content.subtitle"
                                                placeholder="Meet the people behind the mission"
                                                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500">
                                        </div>
                                    </div>
                                </template>

                                {{-- SERVICES & WORKSHOPS --}}
                                <template x-if="section.type === 'services'">
                                    <div class="space-y-3">
                                        <p class="text-xs text-slate-500 dark:text-slate-400">Displays services from the
                                            <strong>Services &amp; Workshops</strong> CMS section. Manage services there.
                                        </p>
                                        <div>
                                            <label
                                                class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Section
                                                Title</label>
                                            <input type="text" x-model="section.content.title"
                                                placeholder="Services &amp; Workshops"
                                                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500">
                                        </div>
                                        <div>
                                            <label
                                                class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Subtitle</label>
                                            <input type="text" x-model="section.content.subtitle"
                                                placeholder="What we offer"
                                                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500">
                                        </div>
                                    </div>
                                </template>

                                {{-- RESOURCES --}}
                                <template x-if="section.type === 'resources'">
                                    <div class="space-y-3">
                                        <p class="text-xs text-slate-500 dark:text-slate-400">Displays resources from the
                                            <strong>Resources</strong> CMS section. Manage resources there.</p>
                                        <div>
                                            <label
                                                class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Section
                                                Title</label>
                                            <input type="text" x-model="section.content.title" placeholder="Resources"
                                                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500">
                                        </div>
                                        <div>
                                            <label
                                                class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Subtitle</label>
                                            <input type="text" x-model="section.content.subtitle"
                                                placeholder="Helpful links and downloads"
                                                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500">
                                        </div>
                                    </div>
                                </template>

                                {{-- CUSTOM HTML --}}
                                <template x-if="section.type === 'custom_html'">
                                    <div>
                                        <label
                                            class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">HTML
                                            Content</label>
                                        <textarea x-model="section.content.html" rows="6" placeholder="<div>Custom HTML here…</div>"
                                            class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-brand-500 resize-y"></textarea>
                                    </div>
                                </template>

                            </div>
                        </div>
                    </template>
                </div>

                {{-- Add section picker --}}
                <div class="px-6 pb-6" x-data="{ open: false }">
                    <div class="relative">
                        <button type="button" @click="open = !open"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border-2 border-dashed border-slate-300 dark:border-slate-600 text-slate-500 dark:text-slate-400 hover:border-brand-500 hover:text-brand-600 dark:hover:text-brand-400 text-sm font-medium transition w-full justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                            Add Section
                        </button>
                        <div x-show="open" @click.away="open = false" x-cloak x-transition
                            class="absolute bottom-full mb-2 left-0 right-0 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl shadow-lg z-10 p-3 grid grid-cols-2 sm:grid-cols-4 gap-2">
                            @foreach ([
            'hero' => ['Hero Banner', 'M15 10l4.553-2.069A1 1 0 0121 8.82V15a1 1 0 01-.553.894L16 18M5 8.82a1 1 0 01.553-.89L10 6l5 2.82V15l-5 2.82L5 15V8.82z'],
            'about' => ['About', 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
            'mission' => ['Mission', 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z'],
            'blog' => ['Blog / Posts', 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
            'testimonials' => ['Testimonials', 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z'],
            'location' => ['Location', 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z'],
            'cta' => ['Call to Action', 'M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z'],
            'custom_html' => ['Custom HTML', 'M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4'],
            'team' => ['Team Members', 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
            'services' => ['Services', 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01'],
            'resources' => ['Resources', 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
        ] as $type => [$label, $icon])
                                <button type="button" @click="addSection('{{ $type }}'); open = false"
                                    class="flex flex-col items-center gap-1 p-3 rounded-lg hover:bg-brand-50 dark:hover:bg-brand-900/20 hover:text-brand-700 dark:hover:text-brand-300 text-slate-600 dark:text-slate-400 text-xs font-medium transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="{{ $icon }}" />
                                    </svg>
                                    {{ $label }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── Form actions ────────────────────────────────────────────────── --}}
            <div class="flex items-center justify-between">
                <a href="{{ route('cms.pages.index') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 text-sm text-slate-600 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200 border border-slate-200 dark:border-slate-700 rounded-xl transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back to Pages
                </a>
                <button type="submit"
                    class="inline-flex items-center gap-2 px-6 py-2.5 bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold rounded-xl shadow transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ $page ? 'Save Changes' : 'Create Page' }}
                </button>
            </div>

        </form>
    </div>
@endsection

@php
    $sectionsJson = json_encode(
        $sections
            ->map(
                fn($s) => [
                    'id' => $s->id,
                    'type' => $s->type,
                    'content' => $s->content ?? [],
                    'is_active' => (bool) $s->is_active,
                    'collapsed' => true,
                ],
            )
            ->values(),
    );
    $categoriesJson = json_encode(
        $categories->map(fn($c) => ['id' => $c->id, 'name' => $c->name, 'slug' => $c->slug])->values(),
    );
    $uploadImageUrl = route('cms.pages.upload-image');
@endphp

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('pageBuilderData', () => ({
                sections: {!! $sectionsJson !!},
                postCategories: {!! $categoriesJson !!},
                uploadUrl: '{!! $uploadImageUrl !!}',
                imageUploading: {},
                imageError: {},

                typeLabels: {
                    hero: 'Hero Banner',
                    about: 'About',
                    mission: 'Mission',
                    blog: 'Blog / Posts',
                    testimonials: 'Testimonials',
                    location: 'Location',
                    cta: 'Call to Action',
                    custom_html: 'Custom HTML',
                    team: 'Team Members',
                    services: 'Services & Workshops',
                    resources: 'Resources',
                },

                defaultContent(type) {
                    const d = {
                        hero: {
                            headline: '',
                            subheadline: '',
                            cta_text: '',
                            cta_url: '',
                            image_url: ''
                        },
                        about: {
                            title: '',
                            body: '',
                            image_url: ''
                        },
                        mission: {
                            title: '',
                            body: '',
                            quote: '',
                            image_url: ''
                        },
                        blog: {
                            category_slug: '',
                            title: 'Our Blog',
                            subtitle: '',
                            limit: 6
                        },
                        testimonials: {
                            title: 'What People Say',
                            subtitle: ''
                        },
                        location: {
                            title: 'Find Us',
                            subtitle: ''
                        },
                        cta: {
                            title: '',
                            body: '',
                            button_text: '',
                            button_url: ''
                        },
                        custom_html: {
                            html: ''
                        },
                        team: {
                            title: 'Our Team',
                            subtitle: ''
                        },
                        services: {
                            title: 'Services & Workshops',
                            subtitle: ''
                        },
                        resources: {
                            title: 'Resources',
                            subtitle: ''
                        },
                    };
                    return d[type] || {};
                },

                addSection(type) {
                    this.sections.push({
                        id: null,
                        type,
                        content: this.defaultContent(type),
                        is_active: true,
                        collapsed: false
                    });
                },

                removeSection(i) {
                    this.sections.splice(i, 1);
                },

                moveUp(i) {
                    if (i > 0) {
                        [this.sections[i], this.sections[i - 1]] = [this.sections[i - 1], this.sections[
                            i]];
                    }
                },

                moveDown(i) {
                    if (i < this.sections.length - 1) {
                        [this.sections[i], this.sections[i + 1]] = [this.sections[i + 1], this.sections[
                            i]];
                    }
                },

                onTypeChange(i, newType) {
                    this.sections[i].type = newType;
                    this.sections[i].content = this.defaultContent(newType);
                },

                slugify(str) {
                    return str.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
                },

                async uploadSectionImage(i, field, file) {
                    if (!file) return;
                    const key = i + '_' + field;
                    this.imageUploading[key] = true;
                    this.imageError[key] = '';
                    const fd = new FormData();
                    fd.append('image', file);
                    fd.append('_token', document.querySelector('meta[name=csrf-token]').content);
                    try {
                        const res = await fetch(this.uploadUrl, {
                            method: 'POST',
                            body: fd
                        });
                        const json = await res.json();
                        if (res.ok && json.url) {
                            this.sections[i].content[field] = json.url;
                        } else {
                            this.imageError[key] = json.message || 'Upload failed.';
                        }
                    } catch (e) {
                        this.imageError[key] = 'Upload error. Please try again.';
                    } finally {
                        this.imageUploading[key] = false;
                    }
                },

                clearSectionImage(i, field) {
                    this.sections[i].content[field] = '';
                },

                handleSubmit(form) {
                    const payload = this.sections.map(s => ({
                        type: s.type,
                        content: s.content,
                        is_active: s.is_active,
                    }));
                    form.querySelector('#sections_json').value = JSON.stringify(payload);
                },
            }));
        });
    </script>
@endpush
