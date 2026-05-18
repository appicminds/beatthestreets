<div class="flex items-center gap-2">
    <a href="{{ route('cms.assessments.decks.slides.edit', [$slide->deck_id, $slide]) }}"
        class="text-xs text-slate-600 dark:text-slate-300 hover:underline">Edit</a>
    <form method="POST" action="{{ route('cms.assessments.decks.slides.destroy', [$slide->deck_id, $slide]) }}"
        class="inline" x-on:submit.prevent="confirm('Delete this slide?') && $el.submit()">
        @csrf @method('DELETE')
        <button type="submit" class="text-xs text-red-600 hover:underline">Delete</button>
    </form>
</div>
