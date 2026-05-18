<template>
  <section class="rounded-2xl border border-[#e5e7eb] bg-white shadow-sm overflow-hidden">
    <div class="flex items-center justify-between border-b border-[#e5e7eb] px-6 py-5">
      <div>
        <h3 class="font-serif text-xl italic text-[#121212]">{{ title }}</h3>
        <p v-if="subtitle" class="text-sm text-[#64748b] mt-1">{{ subtitle }}</p>
      </div>
      <span v-if="count" class="text-xs text-[#64748b] border border-[#e5e7eb] rounded-full px-2 py-1">
        {{ count }} traits
      </span>
    </div>
    <ul class="divide-y divide-[#e5e7eb]">
      <li v-for="trait in visibleTraits" :key="trait.name" class="px-6 py-4">
        <div class="flex justify-between gap-4 mb-2">
          <div>
            <p class="text-sm font-medium text-[#121212]">{{ trait.name }}</p>
            <p v-if="trait.subtitle" class="text-xs text-[#64748b]">{{ trait.subtitle }}</p>
          </div>
          <span class="text-sm font-semibold text-[#121212]">{{ trait.percent }}%</span>
        </div>
        <div class="h-2 rounded-full bg-[#eff1f3] overflow-hidden">
          <div
            class="h-full rounded-full"
            :style="{
              width: `${trait.percent}%`,
              backgroundColor: trait.color || '#1b99e8',
            }"
          />
        </div>
      </li>
    </ul>
    <button
      v-if="traits.length > limit && !expanded"
      type="button"
      class="w-full py-4 text-sm text-[#64748b] hover:bg-gray-50 border-t border-[#e5e7eb]"
      @click="expanded = true"
    >
      Show More Traits ↓
    </button>
  </section>
</template>

<script setup>
import { computed, ref } from 'vue'

const props = defineProps({
  title: { type: String, default: 'Personality Traits' },
  subtitle: { type: String, default: 'Your top traits measured on a scale of 0% to 100%' },
  traits: { type: Array, required: true },
  count: { type: String, default: '20' },
  limit: { type: Number, default: 5 },
})

const expanded = ref(false)

const visibleTraits = computed(() =>
  expanded.value ? props.traits : props.traits.slice(0, props.limit),
)
</script>
