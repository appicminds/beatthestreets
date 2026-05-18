<div class="flex items-center gap-2">
    <a href="{{ route('cms.assessments.decks.slides.index', $deck) }}"
        class="text-xs text-blue-600 hover:underline">Slides</a>
    <a href="{{ route('cms.assessments.decks.edit', $deck) }}"
        class="text-xs text-slate-600 dark:text-slate-300 hover:underline">Edit</a>
    <form method="POST" action="{{ route('cms.assessments.decks.toggle', $deck) }}" class="inline"
        x-on:submit.prevent="$el.submit()">
        @csrf @method('PATCH')
        <button type="submit" class="text-xs text-amber-600 hover:underline">
            {{ $deck->is_active ? 'Deactivate' : 'Activate' }}
        </button>
    </form>
    <form method="POST" action="{{ route('cms.assessments.decks.destroy', $deck) }}" class="inline"
        x-on:submit.prevent="confirm('Delete this deck?') && $el.submit()">
        @csrf @method('DELETE')
        <button type="submit" class="text-xs text-red-600 hover:underline">Delete</button>
    </form>
</div>
