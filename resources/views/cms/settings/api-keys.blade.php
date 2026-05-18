@extends('cms.layouts.app')
@section('title', 'API Keys')
@section('page-title', 'API Keys')
@section('breadcrumb', 'API Keys')

@section('content')
    <div class="max-w-5xl space-y-6" x-data="{
        showModal: false,
        editKey: null,
        showSecret: false,
        form: { service: '', label: '', key: '', environment: 'test', is_active: true },
        services: ['stripe', 'openai', 'google', 'onet', 'reverb', 'other'],
        open(row) {
            this.editKey = row ? row.id : null;
            this.showSecret = false;
            this.form = row ?
                { service: row.service, label: row.label ?? '', key: '', environment: row.environment, is_active: row.is_active } :
                { service: '', label: '', key: '', environment: 'test', is_active: true };
            this.showModal = true;
        }
    }">

        {{-- Flash --}}
        @if (session('success'))
            <div
                class="flex items-center gap-3 px-4 py-3 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-xl text-green-800 dark:text-green-300 text-sm">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm">

            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200 dark:border-slate-700">
                <div>
                    <h2 class="font-semibold text-slate-800 dark:text-white text-base">Third-party API Keys</h2>
                    <p class="text-xs text-slate-400 mt-0.5">All keys are AES-256 encrypted at rest. Only Super Admins can
                        manage these.</p>
                </div>
                <button @click="open(null)" type="button"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-blue-800 hover:bg-blue-700 text-white text-sm font-medium rounded-xl transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Add Key
                </button>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-50 dark:bg-slate-800/60 text-left">
                            <th
                                class="px-5 py-3 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide">
                                Service</th>
                            <th
                                class="px-5 py-3 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide">
                                Label</th>
                            <th
                                class="px-5 py-3 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide">
                                Environment</th>
                            <th
                                class="px-5 py-3 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide">
                                Status</th>
                            <th
                                class="px-5 py-3 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide">
                                Last Tested</th>
                            <th
                                class="px-5 py-3 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide w-28">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($apiKeys as $apiKey)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/30 transition">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-2">
                                        <span
                                            class="px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300 text-xs font-mono capitalize">{{ $apiKey->service }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-slate-600 dark:text-slate-300">{{ $apiKey->label ?: '—' }}</td>
                                <td class="px-5 py-3.5">
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                {{ $apiKey->environment === 'live'
                                    ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400'
                                    : 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400' }}">
                                        {{ ucfirst($apiKey->environment) }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5">
                                    @if ($apiKey->is_active)
                                        <span
                                            class="inline-flex items-center gap-1 text-xs text-green-700 dark:text-green-400">
                                            <span class="w-1.5 h-1.5 rounded-full bg-green-500 inline-block"></span>Active
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-xs text-slate-400">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400 inline-block"></span>Inactive
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-slate-400 text-xs">
                                    @if ($apiKey->last_tested_at)
                                        <span
                                            class="{{ $apiKey->last_test_passed ? 'text-green-600 dark:text-green-400' : 'text-red-500 dark:text-red-400' }}">
                                            {{ $apiKey->last_test_passed ? '✓ Passed' : '✗ Failed' }}
                                        </span>
                                        <span
                                            class="block text-slate-400">{{ $apiKey->last_tested_at->diffForHumans() }}</span>
                                    @else
                                        Never
                                    @endif
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-1.5">
                                        <button type="button"
                                            @click="open({{ json_encode(['id' => $apiKey->id, 'service' => $apiKey->service, 'label' => $apiKey->label, 'environment' => $apiKey->environment, 'is_active' => $apiKey->is_active]) }})"
                                            class="px-2.5 py-1 text-xs font-medium text-slate-600 dark:text-slate-300 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 rounded-lg transition">
                                            Edit
                                        </button>
                                        <form method="POST" action="{{ route('cms.settings.api-keys.destroy', $apiKey) }}"
                                            onsubmit="return confirm('Delete this key?')">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="px-2.5 py-1 text-xs font-medium text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-900/20 hover:bg-red-100 rounded-lg transition">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center text-slate-400 text-sm">
                                    No API keys configured yet. Click "Add Key" to add one.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Add / Edit Modal --}}
        <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50"
            @keydown.escape.window="showModal = false">
            <div class="w-full max-w-md bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-700"
                @click.stop>
                <div class="flex items-center justify-between p-5 border-b border-slate-200 dark:border-slate-700">
                    <h3 class="font-semibold text-slate-800 dark:text-white text-sm"
                        x-text="editKey ? 'Edit API Key' : 'Add API Key'"></h3>
                    <button @click="showModal = false"
                        class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="p-5">
                    {{-- Create form --}}
                    <template x-if="!editKey">
                        <form action="{{ route('cms.settings.api-keys.store') }}" method="POST" class="space-y-4">
                            @csrf
                            @include('cms.settings.partials.api-key-fields')
                        </form>
                    </template>

                    {{-- Edit forms per key id --}}
                    @foreach ($apiKeys as $apiKey)
                        <template x-if="editKey === {{ $apiKey->id }}">
                            <form action="{{ route('cms.settings.api-keys.update', $apiKey) }}" method="POST"
                                class="space-y-4">
                                @csrf @method('PUT')
                                @include('cms.settings.partials.api-key-fields', ['editing' => true])
                            </form>
                        </template>
                    @endforeach
                </div>
            </div>
        </div>

    </div>
@endsection
