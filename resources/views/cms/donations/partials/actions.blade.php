<div class="flex items-center gap-2">
    @if ($d->status === 'paid')
        <form method="POST" action="{{ route('cms.donations.refund', $d) }}" class="inline"
            onsubmit="return confirm('Refund this ${{ number_format($d->amount, 2) }} donation?')">
            @csrf
            @method('PATCH')
            <button type="submit"
                class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium rounded-lg transition
                       bg-orange-100 dark:bg-orange-900/30 text-orange-700 dark:text-orange-300
                       hover:bg-orange-200 dark:hover:bg-orange-900/50">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                </svg>
                Refund
            </button>
        </form>
    @else
        <span
            class="inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-lg
                     bg-slate-100 dark:bg-slate-800 text-slate-400 dark:text-slate-500 cursor-not-allowed">
            No Action
        </span>
    @endif
</div>
