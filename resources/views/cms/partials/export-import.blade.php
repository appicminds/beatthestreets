{{--
  Export/Import toolbar partial
  Usage:
    @include('cms.partials.export-import', [
        'exportRoute'  => 'cms.users.export',
        'importRoute'  => 'cms.users.import',       // omit or null to hide Import
        'importFields' => 'name*, email*, status',   // column hints for import modal
    ])
--}}
@php
    $importRoute  = $importRoute  ?? null;
    $importFields = $importFields ?? '';
@endphp

<div x-data="{ importOpen: false }" class="flex items-center gap-2">

    {{-- Export: direct anchor links, no JavaScript --}}
    <div class="flex items-stretch rounded-xl border border-slate-200 dark:border-slate-700 divide-x divide-slate-200 dark:divide-slate-700">
        <a href="{{ route($exportRoute, ['format' => 'csv']) }}"
           class="inline-flex items-center gap-1.5 px-3 py-2 text-sm text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 rounded-l-xl transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
            </svg>
            CSV
        </a>
        <a href="{{ route($exportRoute, ['format' => 'xlsx']) }}"
           class="inline-flex items-center gap-1.5 px-3 py-2 text-sm text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 rounded-r-xl transition">
            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Excel
        </a>
    </div>

    @if ($importRoute)
        {{-- Import toggle button --}}
        <button type="button" @click="importOpen = true"
            class="inline-flex items-center gap-1.5 px-3 py-2 text-sm text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-700 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
            </svg>
            Import
        </button>

        {{-- Import modal --}}
        <div x-show="importOpen" x-cloak @keydown.escape.window="importOpen = false"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40">
            <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-2xl w-full max-w-md p-6" @click.stop>

                <div class="flex items-center justify-between mb-5">
                    <h3 class="font-semibold text-slate-900 dark:text-white">Import from Excel / CSV</h3>
                    <button type="button" @click="importOpen = false"
                        class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                @if (session('import_errors'))
                    <div class="mb-4 p-3 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl text-xs text-red-700 dark:text-red-300 max-h-40 overflow-y-auto space-y-1">
                        <p class="font-semibold mb-1">Row validation failures:</p>
                        @foreach (session('import_errors') as $err)
                            <p>• {{ $err }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route($importRoute) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">
                                File (Excel or CSV, max 5 MB)
                            </label>
                            <input type="file" name="file" accept=".xlsx,.xls,.csv" required
                                class="block w-full text-sm text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 dark:file:bg-blue-900/30 dark:file:text-blue-300 hover:file:bg-blue-100" />
                            @error('file')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        @if ($importFields)
                            <div class="p-3 bg-slate-50 dark:bg-slate-800 rounded-xl text-xs text-slate-500 dark:text-slate-400">
                                <p class="font-medium text-slate-700 dark:text-slate-300 mb-1">Expected columns (first row = heading):</p>
                                <p class="font-mono">{{ $importFields }}</p>
                                <p class="mt-1 text-slate-400">* = required</p>
                            </div>
                        @endif
                    </div>
                    <div class="mt-5 flex justify-end gap-3">
                        <button type="button" @click="importOpen = false"
                            class="px-4 py-2 text-sm text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-700 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                            Cancel
                        </button>
                        <button type="submit"
                            class="px-4 py-2 text-sm font-medium bg-blue-600 hover:bg-blue-700 text-white rounded-xl transition">
                            Upload &amp; Import
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

</div>
