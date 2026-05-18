@extends('cms.layouts.app')

@section('title', isset($tier) ? 'Edit Tier' : 'Create Tier')
@section('page-title', 'Donation Tiers')
@section('breadcrumb', isset($tier) ? 'Edit Tier' : 'Create Tier')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700">
                <h2 class="font-semibold text-slate-900 dark:text-white">
                    {{ isset($tier) ? 'Edit Tier: ' . $tier->label : 'New Donation Tier' }}
                </h2>
            </div>
            <form method="POST"
                action="{{ isset($tier) ? route('cms.donations.tiers.update', $tier) : route('cms.donations.tiers.store') }}"
                class="p-6 space-y-5">
                @csrf
                @if (isset($tier))
                    @method('PUT')
                @endif

                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Label *</label>
                    <input type="text" name="label" value="{{ old('label', $tier->label ?? '') }}"
                        class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800
                                  text-slate-900 dark:text-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required maxlength="100" placeholder="e.g. Community Hero">
                    @error('label')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Amount (USD) *</label>
                    <input type="number" name="amount" value="{{ old('amount', $tier->amount ?? '') }}"
                        class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800
                                  text-slate-900 dark:text-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required min="1" max="100000" step="0.01">
                    @error('amount')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Description</label>
                    <textarea name="description" rows="3"
                        class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800
                                     text-slate-900 dark:text-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        maxlength="500" placeholder="Optional short description">{{ old('description', $tier->description ?? '') }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Display Order *</label>
                    <input type="number" name="order" value="{{ old('order', $tier->order ?? 0) }}"
                        class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800
                                  text-slate-900 dark:text-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required min="0">
                    @error('order')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Frequencies
                        Supported</label>
                    @php
                        $supported = old('frequency_supported', $tier->frequency_supported ?? []);
                    @endphp
                    @foreach (['one_time' => 'One-Time', 'monthly' => 'Monthly', 'quarterly' => 'Quarterly', 'annually' => 'Annually'] as $val => $label)
                        <label
                            class="flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300 mb-1 cursor-pointer">
                            <input type="checkbox" name="frequency_supported[]" value="{{ $val }}"
                                {{ in_array($val, $supported) ? 'checked' : '' }}
                                class="rounded border-slate-300 text-blue-600">
                            {{ $label }}
                        </label>
                    @endforeach
                    @error('frequency_supported')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-2">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" id="is_active" value="1"
                        {{ old('is_active', $tier->is_active ?? true) ? 'checked' : '' }}
                        class="rounded border-slate-300 text-blue-600">
                    <label for="is_active" class="text-sm text-slate-700 dark:text-slate-300 cursor-pointer">Active (visible
                        to donors)</label>
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit"
                        class="px-5 py-2 text-sm font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition">
                        {{ isset($tier) ? 'Update Tier' : 'Create Tier' }}
                    </button>
                    <a href="{{ route('cms.donations.tiers.index') }}"
                        class="px-5 py-2 text-sm font-medium rounded-lg bg-slate-100 dark:bg-slate-800
                              text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 transition">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
