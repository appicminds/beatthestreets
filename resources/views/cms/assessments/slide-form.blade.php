@extends('cms.layouts.app')
@section('title', isset($slide) ? 'Edit Slide' : 'Add Slide')
@section('page-title', isset($slide) ? 'Edit Slide' : 'Add Slide')

@section('content')
    <div class="max-w-3xl mx-auto" x-data="{ cardType: '{{ old('card_type', isset($slide) ? $slide->card_type : 'multiple_choice') }}' }">
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6">
            <p class="text-xs text-slate-500 mb-4">
                <a href="{{ route('cms.assessments.decks.index') }}" class="hover:underline">Decks</a>
                &rsaquo;
                <a href="{{ route('cms.assessments.decks.slides.index', $deck) }}"
                    class="hover:underline">{{ $deck->name }}</a>
                &rsaquo; {{ isset($slide) ? 'Edit Slide' : 'New Slide' }}
            </p>

            <form method="POST" enctype="multipart/form-data"
                action="{{ isset($slide)
                    ? route('cms.assessments.decks.slides.update', [$deck, $slide])
                    : route('cms.assessments.decks.slides.store', $deck) }}">
                @csrf
                @if (isset($slide))
                    @method('PUT')
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    {{-- Card Type --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Card Type *</label>
                        <select name="card_type" x-model="cardType" required
                            class="w-full rounded-lg border border-slate-300 dark:border-slate-600 dark:bg-slate-800 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            @foreach ([
            'me_not_me' => 'Me / Not Me',
            'like_dislike' => 'Like / Dislike',
            'yes_no' => 'Yes / No',
            'swipe' => 'Swipe',
            'likert_5' => 'Likert 5',
            'frequency' => 'Frequency',
            'multiple_choice' => 'Multiple Choice',
            'image_pick' => 'Image Pick',
        ] as $val => $label)
                                <option value="{{ $val }}" @selected(old('card_type', $slide->card_type ?? '') === $val)>{{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('card_type')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Order --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Order</label>
                        <input type="number" name="order" value="{{ old('order', $slide->order ?? 0) }}" min="0"
                            class="w-full rounded-lg border border-slate-300 dark:border-slate-600 dark:bg-slate-800 dark:text-white px-3 py-2 text-sm">
                    </div>

                    {{-- Prompt --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Prompt *</label>
                        <textarea name="prompt" rows="3" required
                            class="w-full rounded-lg border border-slate-300 dark:border-slate-600 dark:bg-slate-800 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">{{ old('prompt', $slide->prompt ?? '') }}</textarea>
                        @error('prompt')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Dimension Mapping --}}
                    @php
                        $deckType = $deck->type;
                        $presetDimensions = match ($deckType) {
                            'learning_style' => ['visual', 'auditory', 'reading_writing', 'kinesthetic'],
                            'career_personality' => [
                                'realistic',
                                'investigative',
                                'artistic',
                                'social',
                                'enterprising',
                                'conventional',
                            ],
                            'big_five' => [
                                'openness',
                                'conscientiousness',
                                'extraversion',
                                'agreeableness',
                                'neuroticism',
                            ],
                            default => [],
                        };
                        $existingMapping = old('dimension_mapping_json')
                            ? json_decode(old('dimension_mapping_json'), true)
                            : $slide->dimension_mapping ?? [];
                        if (!is_array($existingMapping)) {
                            $existingMapping = [];
                        }
                        $initialRows = collect($existingMapping)
                            ->map(fn($w, $d) => ['dim' => $d, 'weight' => $w])
                            ->values()
                            ->toJson();
                    @endphp

                    <div class="md:col-span-2" x-data="{
                        rows: {{ $initialRows ?: '[]' }},
                        presets: {{ json_encode($presetDimensions) }},
                        isCustom: {{ $deckType === 'custom' ? 'true' : 'false' }},
                        addRow(dim) {
                            if (this.rows.find(r => r.dim === dim)) return;
                            this.rows.push({ dim: dim, weight: 1.0 });
                            this.sync();
                        },
                        addCustomRow() {
                            this.rows.push({ dim: '', weight: 1.0 });
                            this.sync();
                        },
                        removeRow(i) {
                            this.rows.splice(i, 1);
                            this.sync();
                        },
                        sync() {
                            const obj = {};
                            this.rows.forEach(r => { if (r.dim) obj[r.dim] = parseFloat(r.weight) || 0; });
                            this.$refs.hidden.value = JSON.stringify(obj);
                        },
                        init() {
                            if (this.rows.length === 0 && !this.isCustom) {
                                this.presets.forEach(d => this.rows.push({ dim: d, weight: 1.0 }));
                            }
                            this.sync();
                        }
                    }">

                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">
                                Dimension Mapping
                                <span class="text-slate-400 font-normal ml-1">— which trait this slide scores, and how
                                    much</span>
                            </label>
                        </div>

                        {{-- Preset dimension chips (non-custom decks) --}}
                        <template x-if="presets.length > 0">
                            <div class="flex flex-wrap gap-2 mb-3">
                                <template x-for="preset in presets" :key="preset">
                                    <button type="button" x-on:click="addRow(preset)"
                                        :class="rows.find(r => r.dim === preset) ?
                                            'bg-blue-600 text-white border-blue-600' :
                                            'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 border-slate-300 dark:border-slate-600 hover:border-blue-400'"
                                        class="px-3 py-1 text-xs rounded-full border transition font-medium capitalize">
                                        <span x-text="preset.replace(/_/g, ' ')"></span>
                                        <span x-show="rows.find(r => r.dim === preset)" class="ml-1">✓</span>
                                    </button>
                                </template>
                            </div>
                        </template>

                        {{-- Rows --}}
                        <div class="space-y-2">
                            <template x-for="(row, i) in rows" :key="i">
                                <div
                                    class="flex items-center gap-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg px-3 py-2">
                                    {{-- Dimension name --}}
                                    <template x-if="isCustom || presets.length === 0">
                                        <input type="text" x-model="row.dim" x-on:input="sync()"
                                            placeholder="dimension name (e.g. resilience)"
                                            class="flex-1 bg-transparent text-sm text-slate-800 dark:text-white focus:outline-none border-b border-slate-300 dark:border-slate-600 pb-0.5" />
                                    </template>
                                    <template x-if="!isCustom && presets.length > 0">
                                        <span
                                            class="flex-1 text-sm font-medium text-slate-700 dark:text-slate-200 capitalize"
                                            x-text="row.dim.replace(/_/g, ' ')"></span>
                                    </template>

                                    {{-- Weight label --}}
                                    <span class="text-xs text-slate-500 dark:text-slate-400 whitespace-nowrap">Weight</span>

                                    {{-- Weight slider --}}
                                    <input type="range" x-model="row.weight" x-on:input="sync()" min="0"
                                        max="2" step="0.1" class="w-24 accent-blue-600" />

                                    {{-- Weight number display --}}
                                    <span class="text-sm font-mono w-8 text-center text-blue-600 dark:text-blue-400"
                                        x-text="parseFloat(row.weight).toFixed(1)"></span>

                                    {{-- Remove button --}}
                                    <button type="button" x-on:click="removeRow(i)"
                                        class="text-red-400 hover:text-red-600 text-xs font-bold leading-none">✕</button>
                                </div>
                            </template>
                        </div>

                        {{-- Add custom row button --}}
                        <div class="mt-2" x-data="{ showCustom: false, customDim: '' }">
                            <button type="button" x-show="!showCustom"
                                x-on:click="showCustom = true; $nextTick(() => $refs.slideDimInput.focus())"
                                class="flex items-center gap-1 text-xs text-blue-600 hover:underline font-medium">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4" />
                                </svg>
                                Add custom dimension
                            </button>
                            <div x-show="showCustom" x-cloak
                                class="mt-2 p-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg">
                                <label class="block text-xs text-slate-500 dark:text-slate-400 mb-1 font-medium">Dimension
                                    name</label>
                                <div class="flex items-center gap-2">
                                    <input type="text" x-model="customDim" x-ref="slideDimInput"
                                        placeholder="e.g. resilience, creativity"
                                        x-on:keydown.enter.prevent="if(customDim.trim()){addRow(customDim.trim()); customDim=''; showCustom=false;}"
                                        class="flex-1 rounded border border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white px-2 py-1.5 text-xs focus:ring-1 focus:ring-blue-500 focus:outline-none" />
                                    <button type="button"
                                        x-on:click="if(customDim.trim()){addRow(customDim.trim()); customDim=''; showCustom=false;}"
                                        class="px-3 py-1.5 text-xs bg-blue-600 text-white rounded hover:bg-blue-700 font-medium">Add</button>
                                    <button type="button" x-on:click="showCustom = false; customDim = ''"
                                        class="text-xs text-slate-400 hover:text-slate-600">Cancel</button>
                                </div>
                            </div>
                        </div>

                        {{-- Hidden JSON field submitted with form --}}
                        <input type="hidden" name="dimension_mapping_json" x-ref="hidden" />

                        {{-- Live preview --}}
                        <p class="mt-2 text-xs text-slate-400 font-mono" x-text="$refs.hidden.value"></p>
                    </div>

                    {{-- Slide Image --}}
                    <div class="md:col-span-2" x-data="{
                        preview: '{{ isset($slide) && $slide->image ? asset('storage/' . $slide->image) : '' }}',
                        pick(e) {
                            const f = e.target.files[0];
                            if (f) this.preview = URL.createObjectURL(f);
                        }
                    }">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Slide Image
                            <span class="text-slate-400 font-normal">(shown on the left of the card — jpg/png/webp, max 2
                                MB)</span>
                        </label>
                        <div class="flex items-start gap-4">
                            {{-- Preview --}}
                            <div
                                class="shrink-0 w-36 h-28 rounded-lg border-2 border-dashed border-slate-300 dark:border-slate-600 overflow-hidden flex items-center justify-center bg-slate-50 dark:bg-slate-800">
                                <template x-if="preview">
                                    <img :src="preview" class="w-full h-full object-cover" />
                                </template>
                                <template x-if="!preview">
                                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </template>
                            </div>
                            <div class="flex-1">
                                <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                                    x-on:change="pick($event)"
                                    class="block w-full text-sm text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-blue-900 dark:file:text-blue-300" />
                                @if (isset($slide) && $slide->image)
                                    <p class="mt-1 text-xs text-slate-400">Current: {{ basename($slide->image) }} — upload
                                        a new file to replace it</p>
                                    <label class="flex items-center gap-2 mt-2 cursor-pointer">
                                        <input type="checkbox" name="remove_image" value="1"
                                            class="rounded border-slate-300 text-red-500">
                                        <span class="text-xs text-red-500">Remove current image</span>
                                    </label>
                                @endif
                                @error('image')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Time Limit --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Time Limit
                            (seconds, 0=none)</label>
                        <input type="number" name="time_limit_seconds"
                            value="{{ old('time_limit_seconds', $slide->time_limit_seconds ?? 0) }}" min="0"
                            class="w-full rounded-lg border border-slate-300 dark:border-slate-600 dark:bg-slate-800 dark:text-white px-3 py-2 text-sm">
                    </div>

                    {{-- Toggles --}}
                    <div class="flex items-center gap-6 pt-5">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="hidden" name="auto_advance" value="0">
                            <input type="checkbox" name="auto_advance" value="1"
                                class="rounded border-slate-300 text-blue-600" @checked(old('auto_advance', $slide->auto_advance ?? false))>
                            <span class="text-sm text-slate-700 dark:text-slate-300">Auto Advance</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1"
                                class="rounded border-slate-300 text-blue-600" @checked(old('is_active', $slide->is_active ?? true))>
                            <span class="text-sm text-slate-700 dark:text-slate-300">Active</span>
                        </label>
                    </div>
                </div>

                <div class="flex items-center gap-3 mt-8 pt-6 border-t border-slate-200 dark:border-slate-700">
                    <button type="submit"
                        class="px-5 py-2 text-sm font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition">
                        {{ isset($slide) ? 'Update Slide' : 'Create Slide' }}
                    </button>
                    <a href="{{ route('cms.assessments.decks.slides.index', $deck) }}"
                        class="px-4 py-2 text-sm font-medium text-slate-600 dark:text-slate-300 hover:underline">
                        Cancel
                    </a>
                </div>
            </form>
        </div>

        {{-- ============================================================
             OPTIONS PANEL — only shown when editing an existing slide
             ============================================================ --}}
        @if (isset($slide))
            @php
                $binaryTypes = ['me_not_me', 'like_dislike', 'yes_no', 'swipe'];
                $needsOptions = !in_array($slide->card_type, $binaryTypes);
                $cardTypeLabel =
                    [
                        'multiple_choice' => 'Multiple Choice',
                        'image_pick' => 'Image Pick',
                        'frequency' => 'Frequency',
                        'likert_5' => 'Likert 5',
                        'me_not_me' => 'Me / Not Me',
                        'like_dislike' => 'Like / Dislike',
                        'yes_no' => 'Yes / No',
                        'swipe' => 'Swipe',
                    ][$slide->card_type] ?? $slide->card_type;

                $existingOptions = $slide->options()->orderBy('order')->get();
                $storeOptionUrl = route('cms.assessments.decks.slides.options.store', [$deck, $slide]);
            @endphp

            <div
                class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 mt-6">

                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-slate-800 dark:text-white">
                        Answer Options
                        <span x-show="!['me_not_me','like_dislike','yes_no','swipe'].includes(cardType)"
                            class="ml-2 bg-blue-100 text-blue-700 dark:bg-blue-900 dark:text-blue-300 text-xs px-2 py-0.5 rounded-full font-normal">
                            {{ $existingOptions->count() }}
                        </span>
                    </h3>
                    <span class="text-xs px-2 py-1 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-500"
                        x-text="{'me_not_me':'Me / Not Me','like_dislike':'Like / Dislike','yes_no':'Yes / No','swipe':'Swipe','likert_5':'Likert 5','frequency':'Frequency','multiple_choice':'Multiple Choice','image_pick':'Image Pick'}[cardType] || cardType"></span>
                </div>

                {{-- Binary cards --}}
                <div x-show="['me_not_me','like_dislike','yes_no','swipe'].includes(cardType)" x-cloak
                    class="flex items-start gap-3 p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-700 rounded-lg text-sm text-amber-700 dark:text-amber-400">
                    <svg class="w-4 h-4 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>
                        <strong
                            x-text="{'me_not_me':'Me / Not Me','like_dislike':'Like / Dislike','yes_no':'Yes / No','swipe':'Swipe'}[cardType]"></strong>
                        uses automatic binary scoring — options are Yes / No (or Me / Not Me / Swipe). The
                        <em>Dimension Mapping</em> above controls which trait this slide scores when the user picks
                        the positive answer.
                    </span>
                </div>

                {{-- -------------------------------------------------- Options for choice types --}}
                <div x-show="!['me_not_me','like_dislike','yes_no','swipe'].includes(cardType)" x-cloak>
                    {{-- -------------------------------------------------- Existing options --}}
                    @if ($existingOptions->isEmpty())
                        <p class="text-sm text-slate-400 mb-4">No options yet — add at least 2 below.</p>
                    @else
                        <div class="space-y-3 mb-6">
                            @foreach ($existingOptions as $opt)
                                <div x-data="{ editing: false }"
                                    class="rounded-lg border border-slate-200 dark:border-slate-700 overflow-hidden">

                                    {{-- Row summary --}}
                                    <div class="flex items-center gap-3 px-4 py-3 bg-slate-50 dark:bg-slate-800 cursor-pointer"
                                        x-on:click="editing = !editing">
                                        <span
                                            class="text-xs font-mono text-slate-400 w-6 shrink-0">#{{ $opt->order }}</span>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-slate-800 dark:text-white truncate">
                                                {{ $opt->label }}</p>
                                            @if ($opt->text)
                                                <p class="text-xs text-slate-500 truncate">{{ $opt->text }}</p>
                                            @endif
                                            @if ($opt->dimension_weights)
                                                <p class="text-xs text-slate-400 font-mono truncate">
                                                    {{ json_encode($opt->dimension_weights) }}</p>
                                            @endif
                                        </div>
                                        @if ($opt->image)
                                            <img src="{{ asset('storage/' . $opt->image) }}"
                                                class="w-10 h-10 rounded object-cover shrink-0">
                                        @endif
                                        <div class="flex items-center gap-2 shrink-0">
                                            <button type="button"
                                                class="text-xs text-blue-600 hover:underline px-2 py-1 rounded"
                                                x-text="editing ? 'Cancel' : 'Edit'"></button>
                                            <form method="POST"
                                                action="{{ route('cms.assessments.decks.slides.options.destroy', [$deck, $slide, $opt]) }}"
                                                onsubmit="return confirm('Delete this option?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="text-xs text-red-400 hover:text-red-600 px-2 py-1 rounded">✕
                                                    Delete</button>
                                            </form>
                                        </div>
                                    </div>

                                    {{-- Inline edit form --}}
                                    <div x-show="editing" x-cloak
                                        class="px-4 py-4 border-t border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900">
                                        <form method="POST"
                                            action="{{ route('cms.assessments.decks.slides.options.update', [$deck, $slide, $opt]) }}"
                                            enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div>
                                                    <label
                                                        class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Label
                                                        *</label>
                                                    <input type="text" name="label"
                                                        value="{{ old('label', $opt->label) }}" required
                                                        class="w-full rounded-lg border border-slate-300 dark:border-slate-600 dark:bg-slate-800 dark:text-white px-3 py-2 text-sm" />
                                                </div>
                                                <div>
                                                    <label
                                                        class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Order</label>
                                                    <input type="number" name="order"
                                                        value="{{ old('order', $opt->order) }}" min="0"
                                                        class="w-full rounded-lg border border-slate-300 dark:border-slate-600 dark:bg-slate-800 dark:text-white px-3 py-2 text-sm" />
                                                </div>
                                                <div class="md:col-span-2">
                                                    <label
                                                        class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Text
                                                        (optional longer description)
                                                    </label>
                                                    <input type="text" name="text"
                                                        value="{{ old('text', $opt->text) }}"
                                                        class="w-full rounded-lg border border-slate-300 dark:border-slate-600 dark:bg-slate-800 dark:text-white px-3 py-2 text-sm" />
                                                </div>
                                                @php
                                                    $editInitRows = $opt->dimension_weights
                                                        ? collect($opt->dimension_weights)
                                                            ->map(fn($w, $d) => ['dim' => $d, 'weight' => $w])
                                                            ->values()
                                                            ->toJson()
                                                        : '[]';
                                                @endphp
                                                <div class="md:col-span-2" x-data="{
                                                    rows: {{ $editInitRows }},
                                                    presets: {{ json_encode($presetDimensions) }},
                                                    newDim: '',
                                                    showAdd: false,
                                                    toggle(dim) {
                                                        const idx = this.rows.findIndex(r => r.dim === dim);
                                                        if (idx >= 0) this.rows.splice(idx, 1);
                                                        else this.rows.push({ dim: dim, weight: 1.0 });
                                                        this.sync();
                                                    },
                                                    addCustom() {
                                                        const d = this.newDim.trim();
                                                        if (!d) return;
                                                        if (!this.rows.find(r => r.dim === d)) this.rows.push({ dim: d, weight: 1.0 });
                                                        this.newDim = '';
                                                        this.showAdd = false;
                                                        this.sync();
                                                    },
                                                    removeRow(i) {
                                                        this.rows.splice(i, 1);
                                                        this.sync();
                                                    },
                                                    sync() {
                                                        const obj = {};
                                                        this.rows.forEach(r => { if (r.dim) obj[r.dim] = parseFloat(r.weight) || 0; });
                                                        this.$refs.dwHidden.value = JSON.stringify(obj);
                                                    },
                                                    init() { this.sync(); }
                                                }">
                                                    <label
                                                        class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-2">
                                                        Dimension Weights
                                                        <span class="text-slate-400 font-normal">— which traits this answer
                                                            boosts</span>
                                                    </label>

                                                    {{-- Preset chips --}}
                                                    <template x-if="presets.length > 0">
                                                        <div class="flex flex-wrap gap-1.5 mb-2">
                                                            <template x-for="p in presets" :key="p">
                                                                <button type="button" x-on:click="toggle(p)"
                                                                    :class="rows.find(r => r.dim === p) ?
                                                                        'bg-blue-600 text-white border-blue-600' :
                                                                        'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 border-slate-300 dark:border-slate-600 hover:border-blue-400'"
                                                                    class="px-2.5 py-0.5 text-xs rounded-full border transition font-medium"
                                                                    x-text="p.replace(/_/g,' ')"></button>
                                                            </template>
                                                        </div>
                                                    </template>

                                                    {{-- Weight rows --}}
                                                    <div class="space-y-1.5 mb-2">
                                                        <template x-for="(row, i) in rows" :key="i">
                                                            <div
                                                                class="flex items-center gap-2 bg-slate-100 dark:bg-slate-700 rounded-lg px-2.5 py-1.5">
                                                                <span
                                                                    class="flex-1 text-xs font-medium text-slate-700 dark:text-slate-200 capitalize"
                                                                    x-text="row.dim.replace(/_/g,' ')"></span>
                                                                <input type="range" x-model="row.weight"
                                                                    x-on:input="sync()" min="0" max="2"
                                                                    step="0.1" class="w-20 accent-blue-600" />
                                                                <span
                                                                    class="text-xs font-mono w-7 text-center text-blue-600 dark:text-blue-400"
                                                                    x-text="parseFloat(row.weight).toFixed(1)"></span>
                                                                <button type="button" x-on:click="removeRow(i)"
                                                                    class="text-red-400 hover:text-red-600 text-xs font-bold ml-1">✕</button>
                                                            </div>
                                                        </template>
                                                    </div>

                                                    {{-- + Add custom --}}
                                                    <div>
                                                        <button type="button" x-show="!showAdd"
                                                            x-on:click="showAdd = true; $nextTick(() => $refs.newDimInputEdit{{ $opt->id }}.focus())"
                                                            class="flex items-center gap-1 text-xs text-blue-600 hover:underline font-medium">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2" d="M12 4v16m8-8H4" />
                                                            </svg>
                                                            Add custom dimension
                                                        </button>
                                                        <div x-show="showAdd" x-cloak
                                                            class="mt-2 p-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg">
                                                            <label
                                                                class="block text-xs text-slate-500 dark:text-slate-400 mb-1 font-medium">Dimension
                                                                name</label>
                                                            <div class="flex items-center gap-2">
                                                                <input type="text" x-model="newDim"
                                                                    x-ref="newDimInputEdit{{ $opt->id }}"
                                                                    placeholder="e.g. resilience, creativity"
                                                                    x-on:keydown.enter.prevent="addCustom()"
                                                                    class="flex-1 rounded border border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white px-2 py-1.5 text-xs focus:ring-1 focus:ring-blue-500 focus:outline-none" />
                                                                <button type="button" x-on:click="addCustom()"
                                                                    class="px-3 py-1.5 text-xs bg-blue-600 text-white rounded hover:bg-blue-700 font-medium">Add</button>
                                                                <button type="button"
                                                                    x-on:click="showAdd = false; newDim = ''"
                                                                    class="text-xs text-slate-400 hover:text-slate-600">Cancel</button>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <input type="hidden" name="dimension_weights_json"
                                                        x-ref="dwHidden" />
                                                </div>
                                                <div class="md:col-span-2" x-show="cardType === 'image_pick'" x-cloak
                                                    x-data="{ optPreview: '{{ $opt->image ? asset('storage/' . $opt->image) : '' }}', pickOpt(e) { const f = e.target.files[0]; if (f) this.optPreview = URL.createObjectURL(f); } }">
                                                    <label
                                                        class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Option
                                                        Image <span class="text-slate-400 font-normal">(jpg/png/webp, max 2
                                                            MB)</span></label>
                                                    <div class="flex items-start gap-3 mt-1">
                                                        <div
                                                            class="shrink-0 w-20 h-16 rounded-lg border-2 border-dashed border-slate-300 dark:border-slate-600 overflow-hidden flex items-center justify-center bg-slate-50 dark:bg-slate-800">
                                                            <template x-if="optPreview">
                                                                <img :src="optPreview"
                                                                    class="w-full h-full object-cover" />
                                                            </template>
                                                            <template x-if="!optPreview">
                                                                <svg class="w-6 h-6 text-slate-300" fill="none"
                                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="1.5"
                                                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                                </svg>
                                                            </template>
                                                        </div>
                                                        <div class="flex-1">
                                                            <input type="file" name="option_image"
                                                                accept="image/jpeg,image/png,image/webp"
                                                                x-on:change="pickOpt($event)"
                                                                class="block w-full text-sm text-slate-500 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-sm file:bg-blue-50 file:text-blue-700" />
                                                            @if ($opt->image)
                                                                <p class="mt-1 text-xs text-slate-400">Current:
                                                                    {{ basename($opt->image) }} — upload to replace</p>
                                                                <label
                                                                    class="flex items-center gap-2 mt-1.5 cursor-pointer">
                                                                    <input type="checkbox" name="remove_option_image"
                                                                        value="1"
                                                                        class="rounded border-slate-300 text-red-500">
                                                                    <span class="text-xs text-red-500">Remove current
                                                                        image</span>
                                                                </label>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex gap-2 mt-4">
                                                <button type="submit"
                                                    class="px-4 py-1.5 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700">Save
                                                    Changes</button>
                                                <button type="button" x-on:click="editing = false"
                                                    class="px-4 py-1.5 text-sm text-slate-600 dark:text-slate-300 hover:underline">Cancel</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- -------------------------------------------------- Add option --}}
                    <div x-data="{ open: {{ $existingOptions->isEmpty() ? 'true' : 'false' }} }"
                        class="rounded-lg border-2 border-dashed border-slate-200 dark:border-slate-700">
                        <button type="button" x-on:click="open = !open"
                            class="w-full flex items-center justify-between px-4 py-3 text-sm text-blue-600 dark:text-blue-400 hover:bg-slate-50 dark:hover:bg-slate-800 rounded-lg font-medium">
                            <span>+ Add Option</span>
                            <svg class="w-4 h-4 transition" :class="open && 'rotate-180'" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="open" x-cloak class="px-4 pb-4 border-t border-slate-200 dark:border-slate-700">
                            <form method="POST" action="{{ $storeOptionUrl }}" enctype="multipart/form-data"
                                class="pt-4">
                                @csrf
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label
                                            class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Label
                                            * <span class="text-slate-400 font-normal">e.g. Google, Always,
                                                Agree</span></label>
                                        <input type="text" name="label" value="{{ old('label') }}" required
                                            class="w-full rounded-lg border border-slate-300 dark:border-slate-600 dark:bg-slate-800 dark:text-white px-3 py-2 text-sm" />
                                    </div>
                                    <div>
                                        <label
                                            class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Order</label>
                                        <input type="number" name="order"
                                            value="{{ old('order', $existingOptions->count()) }}" min="0"
                                            class="w-full rounded-lg border border-slate-300 dark:border-slate-600 dark:bg-slate-800 dark:text-white px-3 py-2 text-sm" />
                                    </div>
                                    <div class="md:col-span-2">
                                        <label
                                            class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Text
                                            (optional longer description)</label>
                                        <input type="text" name="text" value="{{ old('text') }}"
                                            class="w-full rounded-lg border border-slate-300 dark:border-slate-600 dark:bg-slate-800 dark:text-white px-3 py-2 text-sm" />
                                    </div>
                                    <div class="md:col-span-2" x-data="{
                                        rows: [],
                                        presets: {{ json_encode($presetDimensions) }},
                                        newDim: '',
                                        showAdd: false,
                                        toggle(dim) {
                                            const idx = this.rows.findIndex(r => r.dim === dim);
                                            if (idx >= 0) this.rows.splice(idx, 1);
                                            else this.rows.push({ dim: dim, weight: 1.0 });
                                            this.sync();
                                        },
                                        addCustom() {
                                            const d = this.newDim.trim();
                                            if (!d) return;
                                            if (!this.rows.find(r => r.dim === d)) this.rows.push({ dim: d, weight: 1.0 });
                                            this.newDim = '';
                                            this.showAdd = false;
                                            this.sync();
                                        },
                                        removeRow(i) {
                                            this.rows.splice(i, 1);
                                            this.sync();
                                        },
                                        sync() {
                                            const obj = {};
                                            this.rows.forEach(r => { if (r.dim) obj[r.dim] = parseFloat(r.weight) || 0; });
                                            this.$refs.dwHidden.value = JSON.stringify(obj);
                                        },
                                        init() { this.sync(); }
                                    }">
                                        <label class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-2">
                                            Dimension Weights
                                            <span class="text-slate-400 font-normal">— which traits this answer
                                                boosts</span>
                                        </label>

                                        {{-- Preset chips --}}
                                        <template x-if="presets.length > 0">
                                            <div class="flex flex-wrap gap-1.5 mb-2">
                                                <template x-for="p in presets" :key="p">
                                                    <button type="button" x-on:click="toggle(p)"
                                                        :class="rows.find(r => r.dim === p) ?
                                                            'bg-blue-600 text-white border-blue-600' :
                                                            'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 border-slate-300 dark:border-slate-600 hover:border-blue-400'"
                                                        class="px-2.5 py-0.5 text-xs rounded-full border transition font-medium"
                                                        x-text="p.replace(/_/g,' ')"></button>
                                                </template>
                                            </div>
                                        </template>

                                        {{-- Weight rows --}}
                                        <div class="space-y-1.5 mb-2">
                                            <template x-for="(row, i) in rows" :key="i">
                                                <div
                                                    class="flex items-center gap-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg px-2.5 py-1.5">
                                                    <span
                                                        class="flex-1 text-xs font-medium text-slate-700 dark:text-slate-200 capitalize"
                                                        x-text="row.dim.replace(/_/g,' ')"></span>
                                                    <input type="range" x-model="row.weight" x-on:input="sync()"
                                                        min="0" max="2" step="0.1"
                                                        class="w-20 accent-blue-600" />
                                                    <span
                                                        class="text-xs font-mono w-7 text-center text-blue-600 dark:text-blue-400"
                                                        x-text="parseFloat(row.weight).toFixed(1)"></span>
                                                    <button type="button" x-on:click="removeRow(i)"
                                                        class="text-red-400 hover:text-red-600 text-xs font-bold ml-1">✕</button>
                                                </div>
                                            </template>
                                        </div>

                                        {{-- + Add custom dimension --}}
                                        <div>
                                            <button type="button" x-show="!showAdd"
                                                x-on:click="showAdd = true; $nextTick(() => $refs.newDimInputAdd.focus())"
                                                class="flex items-center gap-1 text-xs text-blue-600 hover:underline font-medium">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 4v16m8-8H4" />
                                                </svg>
                                                Add custom dimension
                                            </button>
                                            <div x-show="showAdd" x-cloak
                                                class="mt-2 p-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg">
                                                <label
                                                    class="block text-xs text-slate-500 dark:text-slate-400 mb-1 font-medium">Dimension
                                                    name</label>
                                                <div class="flex items-center gap-2">
                                                    <input type="text" x-model="newDim" x-ref="newDimInputAdd"
                                                        placeholder="e.g. resilience, creativity"
                                                        x-on:keydown.enter.prevent="addCustom()"
                                                        class="flex-1 rounded border border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white px-2 py-1.5 text-xs focus:ring-1 focus:ring-blue-500 focus:outline-none" />
                                                    <button type="button" x-on:click="addCustom()"
                                                        class="px-3 py-1.5 text-xs bg-blue-600 text-white rounded hover:bg-blue-700 font-medium">Add</button>
                                                    <button type="button" x-on:click="showAdd = false; newDim = ''"
                                                        class="text-xs text-slate-400 hover:text-slate-600">Cancel</button>
                                                </div>
                                            </div>
                                        </div>

                                        <input type="hidden" name="dimension_weights_json" x-ref="dwHidden" />
                                    </div>
                                    <div class="md:col-span-2" x-show="cardType === 'image_pick'" x-cloak
                                        x-data="{ optPreview: '', pickOpt(e) { const f = e.target.files[0]; if (f) this.optPreview = URL.createObjectURL(f); } }">
                                        <label
                                            class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Option
                                            Image
                                            <span class="text-slate-400 font-normal">(jpg/png/webp, max 2 MB)</span>
                                        </label>
                                        <div class="flex items-start gap-3 mt-1">
                                            <div
                                                class="shrink-0 w-20 h-16 rounded-lg border-2 border-dashed border-slate-300 dark:border-slate-600 overflow-hidden flex items-center justify-center bg-slate-50 dark:bg-slate-800">
                                                <template x-if="optPreview">
                                                    <img :src="optPreview" class="w-full h-full object-cover" />
                                                </template>
                                                <template x-if="!optPreview">
                                                    <svg class="w-6 h-6 text-slate-300" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="1.5"
                                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                </template>
                                            </div>
                                            <div class="flex-1">
                                                <input type="file" name="option_image"
                                                    accept="image/jpeg,image/png,image/webp" x-on:change="pickOpt($event)"
                                                    class="block w-full text-sm text-slate-500 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-sm file:bg-blue-50 file:text-blue-700" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit"
                                    class="mt-4 px-5 py-2 text-sm font-medium bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                                    Add Option
                                </button>
                            </form>
                        </div>
                    </div>
                </div>{{-- /options choice types --}}
            </div>
        @else
            {{-- New slide — options can be added after creation --}}
            <div
                class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-xl px-5 py-4 mt-4 text-sm text-blue-700 dark:text-blue-300 flex items-center gap-3">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Answer options (for Multiple Choice, Frequency, etc.) can be added after you create the slide.
            </div>
        @endif
    </div>
@endsection
