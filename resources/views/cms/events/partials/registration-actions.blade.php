<div class="flex items-center justify-end gap-2">
    <form method="POST" action="{{ route('cms.events.registrations.status', $registration) }}"
        class="flex items-center gap-1">
        @csrf @method('PATCH')
        <select name="status" onchange="this.form.submit()"
            class="text-xs rounded-lg border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 px-2 py-1 focus:ring-1 focus:ring-brand-500">
            @foreach (['pending', 'confirmed', 'cancelled', 'waitlisted'] as $s)
                <option value="{{ $s }}" {{ $registration->status === $s ? 'selected' : '' }}>
                    {{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </form>
</div>
