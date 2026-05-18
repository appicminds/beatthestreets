<div class="flex items-center justify-end gap-1">
    <button
        onclick="window.__openEditC({{ Js::from(['id' => $cat->id, 'name' => $cat->name, 'slug' => $cat->slug, 'description' => $cat->description, 'color' => $cat->color, 'order' => $cat->order, 'is_active' => $cat->is_active]) }})"
        class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium rounded-lg bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 hover:bg-blue-200 transition">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
        </svg>
        Edit
    </button>
    <form method="POST" action="{{ route('cms.pages.post-categories.destroy', $cat) }}"
        onsubmit="return confirm('Delete category &quot;{{ addslashes($cat->name) }}&quot;?')" class="inline">
        @csrf @method('DELETE')
        <button type="submit"
            class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium rounded-lg bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 hover:bg-red-200 transition">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
            Delete
        </button>
    </form>
</div>
