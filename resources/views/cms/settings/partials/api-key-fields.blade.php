{{-- Shared API Key form fields --}}
<div>
    <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Service <span
            class="text-red-500">*</span></label>
    <select name="service" x-model="form.service" required
        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
        <option value="">Select service…</option>
        <template x-for="s in services" :key="s">
            <option :value="s" :selected="form.service === s"
                x-text="s.charAt(0).toUpperCase() + s.slice(1)"></option>
        </template>
    </select>
</div>

<div>
    <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Label <span
            class="text-xs font-normal text-slate-400">(optional description)</span></label>
    <input type="text" name="label" x-model="form.label" placeholder="e.g. Production Stripe Key"
        class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
</div>

<div>
    <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">
        API Key / Secret
        <span x-show="editKey" class="text-xs font-normal text-slate-400">(leave blank to keep existing)</span>
        <span x-show="!editKey" class="text-red-500">*</span>
    </label>
    <div class="relative">
        <input :type="showSecret ? 'text' : 'password'" name="key" x-model="form.key" :required="!editKey"
            placeholder="sk_live_..."
            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 pr-10 text-sm font-mono focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
        <button type="button" @click="showSecret = !showSecret"
            class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300">
            <svg x-show="!showSecret" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>
            <svg x-show="showSecret" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
            </svg>
        </button>
    </div>
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Environment <span
                class="text-red-500">*</span></label>
        <select name="environment" x-model="form.environment" required
            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
            <option value="test">Test</option>
            <option value="live">Live</option>
        </select>
    </div>
    <div class="flex items-end pb-0.5">
        <label class="flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300 cursor-pointer">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" x-model="form.is_active"
                class="w-4 h-4 text-blue-600 border-slate-300 rounded focus:ring-blue-500">
            Active
        </label>
    </div>
</div>

<div class="flex justify-end gap-3 pt-2 border-t border-slate-100 dark:border-slate-800">
    <button type="button" @click="showModal = false"
        class="px-4 py-2 text-sm font-medium text-slate-600 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 rounded-xl hover:bg-slate-50 transition">
        Cancel
    </button>
    <button type="submit"
        class="px-5 py-2 bg-blue-800 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl transition"
        x-text="editKey ? 'Update Key' : 'Add Key'">
    </button>
</div>
