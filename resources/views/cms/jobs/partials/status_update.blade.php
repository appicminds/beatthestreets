<form method="POST" action="{{ route('cms.jobs.applications.status', $app) }}">
    @csrf @method('PATCH')
    <div class="flex items-center justify-center gap-2">
        <select name="status"
            class="rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 px-2 py-1 text-xs focus:ring-2 focus:ring-brand-500 transition">
            @foreach (['pending', 'reviewed', 'shortlisted', 'interviewed', 'accepted', 'rejected'] as $s)
                <option value="{{ $s }}" {{ $app->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="px-2 py-1 bg-brand-600 hover:bg-brand-700 text-white text-xs rounded-lg transition">
            Save
        </button>
    </div>
</form>
