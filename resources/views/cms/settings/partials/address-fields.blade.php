{{-- Shared address form fields (used in both create and edit modals via Alpine x-data context) --}}
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Location Name <span
                class="text-red-500">*</span></label>
        <input type="text" name="name" x-model="form.name" required
            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
    </div>
    <div>
        <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Street <span
                class="text-red-500">*</span></label>
        <input type="text" name="street" x-model="form.street" required
            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
    </div>
    <div>
        <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">City <span
                class="text-red-500">*</span></label>
        <input type="text" name="city" x-model="form.city" required
            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
    </div>
    <div>
        <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">State / Province</label>
        <input type="text" name="state" x-model="form.state"
            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
    </div>
    <div>
        <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">ZIP / Postal Code</label>
        <input type="text" name="zip" x-model="form.zip"
            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
    </div>
    <div>
        <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Country</label>
        <input type="text" name="country" x-model="form.country"
            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
    </div>
    <div>
        <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Phone</label>
        <input type="text" name="phone" x-model="form.phone"
            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
    </div>
    <div>
        <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Email</label>
        <input type="email" name="email" x-model="form.email"
            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
    </div>
    <div>
        <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Latitude</label>
        <input type="number" step="any" name="latitude" x-model="form.latitude"
            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
    </div>
    <div>
        <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Longitude</label>
        <input type="number" step="any" name="longitude" x-model="form.longitude"
            class="w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
    </div>
</div>

<div class="flex items-center gap-6">
    <label class="flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300 cursor-pointer">
        <input type="hidden" name="is_primary" value="0">
        <input type="checkbox" name="is_primary" value="1" x-model="form.is_primary"
            class="w-4 h-4 text-blue-600 border-slate-300 rounded focus:ring-blue-500">
        Primary location
    </label>
    <label class="flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300 cursor-pointer">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" x-model="form.is_active"
            class="w-4 h-4 text-blue-600 border-slate-300 rounded focus:ring-blue-500">
        Active
    </label>
</div>

{{-- Opening Hours --}}
<div class="border border-slate-200 dark:border-slate-700 rounded-xl overflow-hidden">
    <div class="px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700">
        <span class="text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wide">Opening
            Hours</span>
    </div>
    <div class="p-3 space-y-1.5">
        <template x-for="day in days" :key="day">
            <div class="flex items-center gap-3">
                <span class="w-24 text-xs capitalize text-slate-600 dark:text-slate-400 font-medium"
                    x-text="dayLabel(day)"></span>
                <label class="flex items-center gap-1.5 text-xs text-slate-500">
                    <input type="checkbox" :name="'hours[' + day + '][is_closed]'" value="1"
                        x-model="form.hours[day].is_closed"
                        class="w-3.5 h-3.5 text-slate-500 border-slate-300 rounded focus:ring-0">
                    Closed
                </label>
                <template x-if="!form.hours[day].is_closed">
                    <div class="flex items-center gap-2 flex-1">
                        <input type="time" :name="'hours[' + day + '][open_time]'"
                            x-model="form.hours[day].open_time"
                            class="rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-2 py-1 text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500 transition" />
                        <span class="text-xs text-slate-400">to</span>
                        <input type="time" :name="'hours[' + day + '][close_time]'"
                            x-model="form.hours[day].close_time"
                            class="rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-2 py-1 text-xs focus:ring-1 focus:ring-blue-500 focus:border-blue-500 transition" />
                    </div>
                </template>
            </div>
        </template>
    </div>
</div>

<div class="flex justify-end gap-3 pt-2 border-t border-slate-100 dark:border-slate-800">
    <button type="button" @click="showModal = false"
        class="px-4 py-2 text-sm font-medium text-slate-600 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 rounded-xl hover:bg-slate-50 transition">
        Cancel
    </button>
    <button type="submit"
        class="px-5 py-2 bg-blue-800 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl transition">
        Save Address
    </button>
</div>
