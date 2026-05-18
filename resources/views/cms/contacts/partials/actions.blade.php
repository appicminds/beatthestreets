<div class="flex items-center justify-center gap-2">
    <form method="POST" action="{{ route('cms.contacts.status', $contact) }}">
        @csrf @method('PATCH')
        <div class="flex items-center gap-1.5">
            <select name="status"
                class="rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 px-2 py-1 text-xs focus:ring-2 focus:ring-brand-500 transition">
                @foreach (['new', 'read', 'replied', 'archived'] as $s)
                    <option value="{{ $s }}" {{ $contact->status === $s ? 'selected' : '' }}>
                        {{ ucfirst($s) }}</option>
                @endforeach
            </select>
            <button type="submit"
                class="px-2 py-1 bg-brand-600 hover:bg-brand-700 text-white text-xs rounded-lg transition">
                Save
            </button>
        </div>
    </form>
    <form method="POST" action="{{ route('cms.contacts.destroy', $contact) }}"
        onsubmit="return confirm('Delete this submission?')" class="inline">
        @csrf @method('DELETE')
        <button type="submit"
            class="p-1.5 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
        </button>
    </form>
</div>
