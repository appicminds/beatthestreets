<template>
  <section class="rounded-2xl border border-[#e5e7eb] bg-white shadow-sm overflow-hidden">
    <div class="border-b border-[#e5e7eb] px-6 py-6">
      <h3 class="font-serif text-xl italic text-[#121212]">{{ title }}</h3>
      <p v-if="subtitle" class="text-sm text-[#64748b] mt-1">{{ subtitle }}</p>
    </div>
    <div class="p-6">
      <div class="grid gap-4 items-end min-h-[240px]" :style="{ gridTemplateColumns: `repeat(${items.length}, minmax(0, 1fr))` }">
        <div
          v-for="item in items"
          :key="item.name"
          class="flex flex-col items-center gap-2"
        >
          <span class="text-xs font-semibold text-[#121212]">{{ formatScore(item) }}</span>
          <div
            class="w-full max-w-[80px] rounded-t-xl transition-all"
            :style="{
              height: `${barHeight(item)}px`,
              backgroundColor: item.color || '#1b99e8',
            }"
          />
          <span class="text-[10px] text-center text-[#64748b] leading-tight px-1">{{ item.name }}</span>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
const props = defineProps({
  title: { type: String, default: 'Personality Breakdown' },
  subtitle: { type: String, default: '' },
  items: { type: Array, required: true },
  maxScore: { type: Number, default: 100 },
  scale: { type: String, default: 'percent' },
})

function formatScore(item) {
  if (props.scale === 'decimal') return item.score.toFixed(1)
  return item.score
}

function barHeight(item) {
  const ratio = item.score / props.maxScore
  return Math.max(ratio * 200, 24)
}
</script>
