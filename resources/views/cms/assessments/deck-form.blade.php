@extends('cms.layouts.app')
@section('title', isset($deck) ? 'Edit Deck' : 'Create Deck')
@section('page-title', isset($deck) ? 'Edit Deck' : 'Create Deck')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6">
            <h2 class="text-lg font-semibold text-slate-900 dark:text-white mb-6">
                {{ isset($deck) ? 'Edit Assessment Deck' : 'New Assessment Deck' }}
            </h2>

            <form method="POST"
                action="{{ isset($deck) ? route('cms.assessments.decks.update', $deck) : route('cms.assessments.decks.store') }}">
                @csrf
                @if (isset($deck))
                    @method('PUT')
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    {{-- Name --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Name *</label>
                        <input type="text" name="name" value="{{ old('name', $deck->name ?? '') }}"
                            class="w-full rounded-lg border border-slate-300 dark:border-slate-600 dark:bg-slate-800 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required>
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Slug --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Slug</label>
                        <input type="text" name="slug" value="{{ old('slug', $deck->slug ?? '') }}"
                            class="w-full rounded-lg border border-slate-300 dark:border-slate-600 dark:bg-slate-800 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            placeholder="auto-generated from name">
                        @error('slug')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Type --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Type *</label>
                        <select name="type"
                            class="w-full rounded-lg border border-slate-300 dark:border-slate-600 dark:bg-slate-800 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required>
                            @foreach (['learning_style' => 'Learning Style', 'career_personality' => 'Career Personality', 'big_five' => 'Big Five (OCEAN)', 'custom' => 'Custom'] as $val => $label)
                                <option value="{{ $val }}" @selected(old('type', $deck->type ?? '') === $val)>{{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('type')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Estimated Minutes --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Estimated
                            Minutes</label>
                        <input type="number" name="estimated_minutes"
                            value="{{ old('estimated_minutes', $deck->estimated_minutes ?? '') }}" min="1"
                            class="w-full rounded-lg border border-slate-300 dark:border-slate-600 dark:bg-slate-800 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>

                    {{-- Order --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Display
                            Order</label>
                        <input type="number" name="order" value="{{ old('order', $deck->order ?? 0) }}" min="0"
                            class="w-full rounded-lg border border-slate-300 dark:border-slate-600 dark:bg-slate-800 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>

                    {{-- Description --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Description</label>
                        <textarea name="description" rows="3"
                            class="w-full rounded-lg border border-slate-300 dark:border-slate-600 dark:bg-slate-800 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">{{ old('description', $deck->description ?? '') }}</textarea>
                    </div>

                    {{-- Toggles --}}
                    <div class="md:col-span-2 grid grid-cols-2 sm:grid-cols-4 gap-4">
                        @foreach ([
            'is_active' => ['Active', true],
            'show_progress_bar' => ['Show Progress Bar', true],
            'is_quick_mode' => ['Quick Mode', false],
            'shuffle_slides' => ['Shuffle Slides', false],
            'allow_back_navigation' => ['Allow Back', false],
        ] as $field => [$label, $default])
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="hidden" name="{{ $field }}" value="0">
                                <input type="checkbox" name="{{ $field }}" value="1"
                                    class="rounded border-slate-300 text-blue-600" @checked(old($field, $deck->{$field} ?? $default ? '1' : '0') == '1')>
                                <span class="text-sm text-slate-700 dark:text-slate-300">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="flex items-center gap-3 mt-8 pt-6 border-t border-slate-200 dark:border-slate-700">
                    <button type="submit"
                        class="px-5 py-2 text-sm font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition">
                        {{ isset($deck) ? 'Update Deck' : 'Create Deck' }}
                    </button>
                    <a href="{{ route('cms.assessments.decks.index') }}"
                        class="px-4 py-2 text-sm font-medium text-slate-600 dark:text-slate-300 hover:underline">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
