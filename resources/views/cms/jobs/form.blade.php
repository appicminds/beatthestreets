@extends('cms.layouts.app')
@section('title', isset($job) ? 'Edit Job' : 'Create Job')
@section('page-title', isset($job) ? 'Edit Job' : 'New Job')
@section('breadcrumb', isset($job) ? 'Edit Job' : 'Create Job')

@push('styles')
    <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
    <style>
        #quill-description {
            min-height: 220px;
            font-size: 0.875rem;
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
        }
    </style>
@endpush

@section('content')
    <div class="max-w-2xl space-y-6">

        {{-- Back --}}
        <a href="{{ route('cms.jobs.index') }}"
            class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-white transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Back to Jobs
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

        <form id="job-form" method="POST"
            action="{{ isset($job) ? route('cms.jobs.update', $job) : route('cms.jobs.store') }}"
            enctype="multipart/form-data"
            class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 space-y-5">
            @csrf
            @if (isset($job))
                @method('PUT')
            @endif

            {{-- Title --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Job Title <span
                        class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $job->title ?? '') }}" required
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition @error('title') border-red-400 @enderror">
                @error('title')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Description (Quill rich text) --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Description <span
                        class="text-red-500">*</span></label>
                {{-- Hidden textarea holds the HTML value submitted with the form --}}
                <textarea id="description-content" name="description" class="hidden">{{ old('description', $job->description ?? '') }}</textarea>
                <div id="quill-description" class="@error('description') ring-2 ring-red-400 rounded-xl @enderror"></div>
                @error('description')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Type & Location row --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Type <span
                            class="text-red-500">*</span></label>
                    <select name="type" required
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition @error('type') border-red-400 @enderror">
                        @foreach (['full-time' => 'Full-time', 'part-time' => 'Part-time', 'internship' => 'Internship', 'contract' => 'Contract'] as $v => $l)
                            <option value="{{ $v }}"
                                {{ old('type', $job->type ?? '') === $v ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                    @error('type')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Location</label>
                    <select name="location"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition @error('location') border-red-400 @enderror">
                        <option value="">— Select Location —</option>
                        @foreach (['onsite' => 'Onsite', 'remote' => 'Remote', 'hybrid' => 'Hybrid'] as $v => $l)
                            <option value="{{ $v }}"
                                {{ old('location', $job->location ?? '') === $v ? 'selected' : '' }}>{{ $l }}
                            </option>
                        @endforeach
                    </select>
                    @error('location')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Department --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Department</label>
                <select name="department_id"
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                    <option value="">— No Department —</option>
                    @foreach ($departments as $dept)
                        <option value="{{ $dept->id }}"
                            {{ old('department_id', $job->department_id ?? '') == $dept->id ? 'selected' : '' }}>
                            {{ $dept->name }}</option>
                    @endforeach
                </select>
                @error('department_id')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Google Form URL --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Google Form URL
                    <span class="text-xs font-normal text-slate-400 ml-1">(optional — overrides the built-in apply form on
                        frontend)</span>
                </label>
                <input type="url" name="google_form_url"
                    value="{{ old('google_form_url', $job->google_form_url ?? '') }}"
                    placeholder="https://docs.google.com/forms/d/…"
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition @error('google_form_url') border-red-400 @enderror">
                @error('google_form_url')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Toggles --}}
            <div class="flex items-center gap-8">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="hidden" name="is_paid" value="0">
                    <input type="checkbox" name="is_paid" value="1"
                        {{ old('is_paid', $job->is_paid ?? false) ? 'checked' : '' }}
                        class="w-4 h-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                    <span class="text-sm text-slate-700 dark:text-slate-300">Paid position</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1"
                        {{ old('is_active', $job->is_active ?? true) ? 'checked' : '' }}
                        class="w-4 h-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                    <span class="text-sm text-slate-700 dark:text-slate-300">Active (visible to applicants)</span>
                </label>
            </div>

            {{-- Cover Image --}}
            <div x-data="{
                preview: '{{ $job->cover_image ? asset('storage/' . $job->cover_image) : '' }}',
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
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Cover Image
                    <span class="text-xs font-normal text-slate-400 ml-1">(JPEG, PNG, WebP — max 2 MB)</span>
                </label>

                {{-- Current / preview image --}}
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

                <input type="file" name="cover_image" accept="image/jpeg,image/png,image/webp" x-ref="imageInput"
                    x-on:change="onChange($event)"
                    class="block text-sm text-slate-600 dark:text-slate-400 file:mr-3 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100 transition @error('cover_image') ring-1 ring-red-400 rounded-lg @enderror">
                <input type="hidden" name="remove_cover_image" value="0" x-ref="removeFlag">
                @error('cover_image')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit --}}
            <div class="flex items-center justify-end gap-3 pt-2 border-t border-slate-100 dark:border-slate-800">
                <a href="{{ route('cms.jobs.index') }}"
                    class="px-4 py-2 text-sm text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-700 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                    Cancel
                </a>
                <button type="submit"
                    class="px-5 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium rounded-xl transition">
                    {{ isset($job) ? 'Update Job' : 'Create Job' }}
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
    <script>
        (function() {
            const quill = new Quill('#quill-description', {
                theme: 'snow',
                placeholder: 'Write the full job description here…',
                modules: {
                    toolbar: [
                        [{
                            header: [1, 2, 3, false]
                        }],
                        ['bold', 'italic', 'underline', 'strike'],
                        ['blockquote'],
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
                        ['link'],
                        ['clean'],
                    ],
                },
            });

            // Load existing content
            const existing = document.getElementById('description-content').value.trim();
            if (existing) {
                quill.root.innerHTML = existing;
            }

            const form = document.getElementById('job-form');
            const getContent = () => {
                const html = quill.root.innerHTML;
                return (html === '<p><br></p>' || html.trim() === '') ? '' : html;
            };

            form.addEventListener('formdata', function(e) {
                e.formData.set('description', getContent());
            });
            form.addEventListener('submit', function() {
                document.getElementById('description-content').value = getContent();
            });
        })();
    </script>
@endpush
