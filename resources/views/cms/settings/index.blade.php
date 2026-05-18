@extends('cms.layouts.app')
@section('title', 'Site Settings')
@section('page-title', 'Site Settings')
@section('breadcrumb', 'Settings')

@section('content')
    <div class="max-w-5xl space-y-6" x-data="{ tab: '{{ $tab }}' }">

        {{-- Flash messages --}}
        @if (session('success'))
            <div
                class="flex items-center gap-3 px-4 py-3 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-xl text-green-800 dark:text-green-300 text-sm">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        {{-- Tab Navigation --}}
        <div
            class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
            <div class="flex overflow-x-auto border-b border-slate-200 dark:border-slate-700">
                @foreach ([
            ['general', 'General', 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z'],
            ['social', 'Social Media', 'M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z'],
            ['appearance', 'Appearance', 'M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01'],
            ['seo', 'SEO', 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'],
            ['integrations', 'Integrations', 'M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z'],
            ['addresses', 'Addresses', 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z'],
        ] as [$key, $label, $icon])
                    <button @click="tab = '{{ $key }}'"
                        :class="tab === '{{ $key }}'
                            ?
                            'border-b-2 border-blue-600 text-blue-700 dark:text-blue-400 bg-blue-50/50 dark:bg-blue-900/10' :
                            'text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-300'"
                        class="flex items-center gap-2 px-5 py-3.5 text-sm font-medium whitespace-nowrap transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}" />
                        </svg>
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            {{-- ── General ───────────────────────────────────────────────────── --}}
            <div x-show="tab === 'general'" x-cloak>
                <form method="POST" action="{{ route('cms.settings.update') }}" enctype="multipart/form-data"
                    class="p-6 space-y-5">
                    @csrf
                    <input type="hidden" name="group" value="general">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Site
                                Name</label>
                            <input type="text" name="site_name" value="{{ old('site_name', $keys->get('site_name')) }}"
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Site
                                Tagline</label>
                            <input type="text" name="site_tagline"
                                value="{{ old('site_tagline', $keys->get('site_tagline')) }}"
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Contact
                                Email</label>
                            <input type="email" name="contact_email"
                                value="{{ old('contact_email', $keys->get('contact_email')) }}"
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Contact
                                Phone</label>
                            <input type="text" name="contact_phone"
                                value="{{ old('contact_phone', $keys->get('contact_phone')) }}"
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
                        </div>
                        {{-- Logo Light --}}
                        @php $logoLightUrl = old('logo_light_url', $keys->get('logo_light_url', '')); @endphp
                        <div x-data="{
                            preview: @js($logoLightUrl),
                            changed: false,
                            pick(e) {
                                const f = e.target.files[0];
                                if (f) {
                                    this.preview = URL.createObjectURL(f);
                                    this.changed = true;
                                }
                            },
                            clear() {
                                this.preview = '';
                                this.changed = false;
                                $refs.logoLightInput.value = '';
                            }
                        }">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">
                                Logo — Light / Default
                            </label>
                            {{-- Hidden URL field preserves current URL when no new file is chosen --}}
                            <input type="hidden" name="logo_light_url" :value="changed ? '' : preview">

                            <template x-if="preview">
                                <div class="mb-2 flex items-center gap-3">
                                    <img :src="preview" alt="Logo light"
                                        class="h-12 w-auto object-contain rounded-lg border border-slate-200 dark:border-slate-600 bg-slate-50 dark:bg-slate-800 p-1">
                                    <button type="button" @click="clear()"
                                        class="text-xs text-red-500 hover:text-red-700 underline underline-offset-2">Remove</button>
                                </div>
                            </template>

                            <label
                                class="flex flex-col items-center justify-center gap-1 w-full h-24 border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-xl cursor-pointer hover:bg-slate-50 dark:hover:bg-slate-800/50 transition">
                                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                </svg>
                                <span class="text-xs text-slate-400">Click to upload or drag &amp; drop</span>
                                <span class="text-xs text-slate-300 dark:text-slate-500">PNG, JPG, SVG, WEBP · max 2
                                    MB</span>
                                <input type="file" name="logo_light"
                                    accept="image/png,image/jpeg,image/svg+xml,image/webp" x-ref="logoLightInput"
                                    @change="pick($event)" class="hidden">
                            </label>
                        </div>

                        {{-- Logo Dark --}}
                        @php $logoDarkUrl = old('logo_dark_url', $keys->get('logo_dark_url', '')); @endphp
                        <div x-data="{
                            preview: @js($logoDarkUrl),
                            changed: false,
                            pick(e) {
                                const f = e.target.files[0];
                                if (f) {
                                    this.preview = URL.createObjectURL(f);
                                    this.changed = true;
                                }
                            },
                            clear() {
                                this.preview = '';
                                this.changed = false;
                                $refs.logoDarkInput.value = '';
                            }
                        }">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">
                                Logo — Dark Variant
                            </label>
                            <input type="hidden" name="logo_dark_url" :value="changed ? '' : preview">

                            <template x-if="preview">
                                <div class="mb-2 flex items-center gap-3">
                                    <img :src="preview" alt="Logo dark"
                                        class="h-12 w-auto object-contain rounded-lg border border-slate-200 dark:border-slate-600 bg-slate-800 p-1">
                                    <button type="button" @click="clear()"
                                        class="text-xs text-red-500 hover:text-red-700 underline underline-offset-2">Remove</button>
                                </div>
                            </template>

                            <label
                                class="flex flex-col items-center justify-center gap-1 w-full h-24 border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-xl cursor-pointer hover:bg-slate-50 dark:hover:bg-slate-800/50 transition">
                                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                </svg>
                                <span class="text-xs text-slate-400">Click to upload or drag &amp; drop</span>
                                <span class="text-xs text-slate-300 dark:text-slate-500">PNG, JPG, SVG, WEBP · max 2
                                    MB</span>
                                <input type="file" name="logo_dark"
                                    accept="image/png,image/jpeg,image/svg+xml,image/webp" x-ref="logoDarkInput"
                                    @change="pick($event)" class="hidden">
                            </label>
                        </div>
                    </div>

                    <div class="flex justify-end pt-2 border-t border-slate-100 dark:border-slate-800">
                        <button type="submit"
                            class="px-6 py-2 bg-blue-800 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                            Save General Settings
                        </button>
                    </div>
                </form>
            </div>

            {{-- ── Social Media ─────────────────────────────────────────────── --}}
            <div x-show="tab === 'social'" x-cloak>
                <form method="POST" action="{{ route('cms.settings.update') }}" class="p-6 space-y-5">
                    @csrf
                    <input type="hidden" name="group" value="social">

                    @foreach ([['social_facebook', 'Facebook', 'https://facebook.com/...'], ['social_twitter', 'Twitter / X', 'https://twitter.com/...'], ['social_instagram', 'Instagram', 'https://instagram.com/...'], ['social_youtube', 'YouTube', 'https://youtube.com/...'], ['social_linkedin', 'LinkedIn', 'https://linkedin.com/...']] as [$field, $label, $placeholder])
                        <div>
                            <label
                                class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">{{ $label }}</label>
                            <input type="url" name="{{ $field }}"
                                value="{{ old($field, $keys->get($field)) }}" placeholder="{{ $placeholder }}"
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
                        </div>
                    @endforeach

                    <div class="flex justify-end pt-2 border-t border-slate-100 dark:border-slate-800">
                        <button type="submit"
                            class="px-6 py-2 bg-blue-800 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                            Save Social Settings
                        </button>
                    </div>
                </form>
            </div>

            {{-- ── Appearance ───────────────────────────────────────────────── --}}
            <div x-show="tab === 'appearance'" x-cloak>
                <form method="POST" action="{{ route('cms.settings.update') }}" class="p-6 space-y-5">
                    @csrf
                    <input type="hidden" name="group" value="appearance">

                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Footer
                            Text</label>
                        <textarea name="footer_text" rows="2"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition resize-none">{{ old('footer_text', $keys->get('footer_text')) }}</textarea>
                    </div>

                    <div
                        class="p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-xl space-y-3">
                        <div class="flex items-center gap-3">
                            <input type="hidden" name="maintenance_mode" value="0">
                            <input type="checkbox" id="maintenance_mode" name="maintenance_mode" value="1"
                                {{ $keys->get('maintenance_mode') ? 'checked' : '' }}
                                class="w-4 h-4 text-amber-600 border-slate-300 rounded focus:ring-amber-500">
                            <label for="maintenance_mode" class="text-sm font-medium text-slate-700 dark:text-slate-300">
                                Maintenance Mode
                                <span class="text-xs font-normal text-slate-400 ml-1">(blocks frontend for
                                    non-admins)</span>
                            </label>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Maintenance
                                Message</label>
                            <textarea name="maintenance_message" rows="2"
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition resize-none">{{ old('maintenance_message', $keys->get('maintenance_message')) }}</textarea>
                        </div>
                    </div>

                    <div class="flex justify-end pt-2 border-t border-slate-100 dark:border-slate-800">
                        <button type="submit"
                            class="px-6 py-2 bg-blue-800 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                            Save Appearance Settings
                        </button>
                    </div>
                </form>
            </div>

            {{-- ── SEO ──────────────────────────────────────────────────────── --}}
            <div x-show="tab === 'seo'" x-cloak>
                <form method="POST" action="{{ route('cms.settings.update') }}" class="p-6 space-y-5">
                    @csrf
                    <input type="hidden" name="group" value="seo">

                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Meta Title</label>
                        <input type="text" name="meta_title"
                            value="{{ old('meta_title', $keys->get('meta_title')) }}"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Meta
                            Description</label>
                        <textarea name="meta_description" rows="3"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition resize-none">{{ old('meta_description', $keys->get('meta_description')) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Meta Keywords
                            <span class="text-xs font-normal text-slate-400">(comma-separated)</span></label>
                        <input type="text" name="meta_keywords"
                            value="{{ old('meta_keywords', $keys->get('meta_keywords')) }}"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Google Analytics
                            ID</label>
                        <input type="text" name="google_analytics_id"
                            value="{{ old('google_analytics_id', $keys->get('google_analytics_id')) }}"
                            placeholder="G-XXXXXXXXXX"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
                    </div>

                    <div class="flex justify-end pt-2 border-t border-slate-100 dark:border-slate-800">
                        <button type="submit"
                            class="px-6 py-2 bg-blue-800 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                            Save SEO Settings
                        </button>
                    </div>
                </form>
            </div>

            {{-- ── Integrations ─────────────────────────────────────────────── --}}
            <div x-show="tab === 'integrations'" x-cloak>
                <form method="POST" action="{{ route('cms.settings.update') }}" class="p-6 space-y-6">
                    @csrf
                    <input type="hidden" name="group" value="integrations">

                    <p class="text-xs text-slate-400 -mt-2">
                        Only <strong class="text-slate-600 dark:text-slate-300">public-facing</strong> keys belong here —
                        values saved here are returned by the public
                        <code class="bg-slate-100 dark:bg-slate-700 px-1 rounded text-xs">GET /api/v1/settings</code>
                        endpoint.
                        Secret keys (Stripe secret, OpenAI, O*NET) belong in
                        <a href="{{ route('cms.settings.api-keys') }}"
                            class="text-blue-600 dark:text-blue-400 underline underline-offset-2">API Keys</a>.
                    </p>

                    {{-- Stripe --}}
                    <div class="border border-slate-200 dark:border-slate-700 rounded-xl overflow-hidden">
                        <div
                            class="px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 flex items-center gap-2">
                            <svg class="w-4 h-4 text-violet-500" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M3 3h18v18H3z" opacity="0" />
                                <path
                                    d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm-7 3c1.93 0 3.5 1.57 3.5 3.5S14.93 14 13 14H9V7h4zm-2 5h2c.83 0 1.5-.67 1.5-1.5S13.83 9 13 9h-2v3z" />
                            </svg>
                            <span
                                class="text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wide">Stripe</span>
                        </div>
                        <div class="p-4">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">
                                Publishable Key
                                <span class="text-xs font-normal text-slate-400">(pk_live_... or pk_test_...)</span>
                            </label>
                            <input type="text" name="stripe_publishable_key"
                                value="{{ old('stripe_publishable_key', $keys->get('stripe_publishable_key')) }}"
                                placeholder="pk_live_..."
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
                        </div>
                    </div>

                    {{-- Google Maps --}}
                    <div class="border border-slate-200 dark:border-slate-700 rounded-xl overflow-hidden">
                        <div
                            class="px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 flex items-center gap-2">
                            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span
                                class="text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wide">Google
                                Maps</span>
                        </div>
                        <div class="p-4">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">JavaScript API
                                Key</label>
                            <input type="text" name="google_maps_api_key"
                                value="{{ old('google_maps_api_key', $keys->get('google_maps_api_key')) }}"
                                placeholder="AIzaSy..."
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
                        </div>
                    </div>

                    {{-- reCAPTCHA --}}
                    <div class="border border-slate-200 dark:border-slate-700 rounded-xl overflow-hidden">
                        <div
                            class="px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 flex items-center gap-2">
                            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            <span
                                class="text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wide">reCAPTCHA
                                v3</span>
                        </div>
                        <div class="p-4">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">
                                Site Key
                                <span class="text-xs font-normal text-slate-400">(safe to expose to frontend)</span>
                            </label>
                            <input type="text" name="recaptcha_site_key"
                                value="{{ old('recaptcha_site_key', $keys->get('recaptcha_site_key')) }}"
                                placeholder="6Lc..."
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
                        </div>
                    </div>

                    {{-- Reverb / WebSockets --}}
                    <div class="border border-slate-200 dark:border-slate-700 rounded-xl overflow-hidden">
                        <div
                            class="px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 flex items-center gap-2">
                            <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            <span
                                class="text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wide">Laravel
                                Reverb (WebSockets)</span>
                        </div>
                        <div class="p-4 grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div class="sm:col-span-1">
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">App
                                    Key</label>
                                <input type="text" name="reverb_app_key"
                                    value="{{ old('reverb_app_key', $keys->get('reverb_app_key')) }}"
                                    placeholder="your-app-key"
                                    class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
                            </div>
                            <div>
                                <label
                                    class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Host</label>
                                <input type="text" name="reverb_host"
                                    value="{{ old('reverb_host', $keys->get('reverb_host', 'localhost')) }}"
                                    class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
                            </div>
                            <div>
                                <label
                                    class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Port</label>
                                <input type="number" name="reverb_port"
                                    value="{{ old('reverb_port', $keys->get('reverb_port', 8080)) }}"
                                    class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end pt-2 border-t border-slate-100 dark:border-slate-800">
                        <button type="submit"
                            class="px-6 py-2 bg-blue-800 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                            Save Integration Settings
                        </button>
                    </div>
                </form>
            </div>

            {{-- ── Addresses ────────────────────────────────────────────────── --}}
            <div x-show="tab === 'addresses'" x-cloak x-data="{
                showModal: false,
                editId: null,
                form: { hours: { monday: { is_closed: false, open_time: '09:00', close_time: '17:00' }, tuesday: { is_closed: false, open_time: '09:00', close_time: '17:00' }, wednesday: { is_closed: false, open_time: '09:00', close_time: '17:00' }, thursday: { is_closed: false, open_time: '09:00', close_time: '17:00' }, friday: { is_closed: false, open_time: '09:00', close_time: '16:00' }, saturday: { is_closed: true, open_time: '', close_time: '' }, sunday: { is_closed: true, open_time: '', close_time: '' } } },
                days: ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'],
                open(address) {
                    this.editId = address ? address.id : null;
                    this.form = address ? JSON.parse(JSON.stringify(address)) : {
                        name: '',
                        street: '',
                        city: '',
                        state: '',
                        zip: '',
                        country: 'US',
                        phone: '',
                        email: '',
                        latitude: '',
                        longitude: '',
                        is_primary: false,
                        is_active: true,
                        hours: { monday: { is_closed: false, open_time: '09:00', close_time: '17:00' }, tuesday: { is_closed: false, open_time: '09:00', close_time: '17:00' }, wednesday: { is_closed: false, open_time: '09:00', close_time: '17:00' }, thursday: { is_closed: false, open_time: '09:00', close_time: '17:00' }, friday: { is_closed: false, open_time: '09:00', close_time: '16:00' }, saturday: { is_closed: true, open_time: '', close_time: '' }, sunday: { is_closed: true, open_time: '', close_time: '' } }
                    };
                    this.showModal = true;
                },
                dayLabel(d) { return d.charAt(0).toUpperCase() + d.slice(1); }
            }">

                <div class="p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-slate-500 dark:text-slate-400">Physical locations shown on the contact/about
                            page.</p>
                        <button @click="open(null)" type="button"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-blue-800 hover:bg-blue-700 text-white text-sm font-medium rounded-xl transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                            Add Address
                        </button>
                    </div>

                    @forelse($addresses as $address)
                        <div class="p-4 border border-slate-200 dark:border-slate-700 rounded-xl space-y-3">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span
                                            class="font-medium text-slate-800 dark:text-white text-sm">{{ $address->name }}</span>
                                        @if ($address->is_primary)
                                            <span
                                                class="px-1.5 py-0.5 rounded text-xs bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400 font-medium">Primary</span>
                                        @endif
                                        @if (!$address->is_active)
                                            <span
                                                class="px-1.5 py-0.5 rounded text-xs bg-slate-100 text-slate-500 dark:bg-slate-700 dark:text-slate-400">Inactive</span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $address->street }},
                                        {{ $address->city }}{{ $address->state ? ', ' . $address->state : '' }}
                                        {{ $address->zip }}</p>
                                    @if ($address->phone)
                                        <p class="text-xs text-slate-400 mt-0.5">{{ $address->phone }}</p>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <button type="button"
                                        @click="open({{ json_encode(array_merge($address->toArray(), ['hours' => $address->hoursGrouped()])) }})"
                                        class="px-3 py-1.5 text-xs font-medium text-slate-600 dark:text-slate-300 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 rounded-lg transition">
                                        Edit
                                    </button>
                                    <form method="POST" action="{{ route('cms.settings.addresses.destroy', $address) }}"
                                        onsubmit="return confirm('Delete this address?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                            class="px-3 py-1.5 text-xs font-medium text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-900/20 hover:bg-red-100 dark:hover:bg-red-900/40 rounded-lg transition">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>

                            {{-- Hours grid --}}
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-1.5">
                                @foreach (['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'] as $day)
                                    @php $h = $address->hours->firstWhere('day_of_week', $day); @endphp
                                    <div
                                        class="flex items-center justify-between px-2.5 py-1.5 rounded-lg bg-slate-50 dark:bg-slate-800 text-xs">
                                        <span
                                            class="capitalize text-slate-500 dark:text-slate-400">{{ substr($day, 0, 3) }}</span>
                                        @if (!$h || $h->is_closed)
                                            <span class="text-slate-400">Closed</span>
                                        @else
                                            <span
                                                class="text-slate-700 dark:text-slate-300 font-mono">{{ substr($h->open_time, 0, 5) }}–{{ substr($h->close_time, 0, 5) }}</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <div class="py-10 text-center text-sm text-slate-400">No addresses yet. Click "Add Address" to add
                            one.</div>
                    @endforelse
                </div>

                {{-- Address Modal --}}
                <div x-show="showModal" x-cloak
                    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50"
                    @keydown.escape.window="showModal = false">
                    <div class="w-full max-w-2xl bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-700 overflow-y-auto max-h-[90vh]"
                        @click.stop>
                        <div class="flex items-center justify-between p-5 border-b border-slate-200 dark:border-slate-700">
                            <h3 class="font-semibold text-slate-800 dark:text-white"
                                x-text="editId ? 'Edit Address' : 'Add Address'"></h3>
                            <button @click="showModal = false"
                                class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <div class="p-5">
                            <template x-if="editId">
                                <form :action="'{{ url('cms/settings/addresses') }}/' + editId" method="POST"
                                    class="space-y-4">
                                    @csrf @method('PUT')
                                    @include('cms.settings.partials.address-fields')
                                </form>
                            </template>
                            <template x-if="!editId">
                                <form action="{{ route('cms.settings.addresses.store') }}" method="POST"
                                    class="space-y-4">
                                    @csrf
                                    @include('cms.settings.partials.address-fields')
                                </form>
                            </template>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
