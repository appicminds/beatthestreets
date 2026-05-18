<template>
  <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
    <div>
      <h1 class="font-serif text-[28px] italic text-[#121212] leading-8 flex items-center gap-2">
        {{ title }}
        <span class="text-[#94a3b8] text-lg not-italic" aria-hidden="true">ⓘ</span>
      </h1>
      <p v-if="subtitle" class="mt-1 text-sm text-[#64748b]">{{ subtitle }}</p>
    </div>
    <div class="flex items-center gap-2 shrink-0">
      <button
        v-for="action in iconActions"
        :key="action.label"
        type="button"
        class="flex size-[34px] items-center justify-center rounded-lg border border-[#e5e7eb] bg-white text-[#64748b] hover:bg-gray-50"
        :aria-label="action.label"
      >
        <span class="text-sm">{{ action.icon }}</span>
      </button>
      <button
        type="button"
        class="h-[34px] rounded-lg border border-[#e5e7eb] bg-white px-3 text-sm text-[#374151] hover:bg-gray-50"
        @click="$emit('retake')"
      >
        Retake
      </button>
    </div>
  </div>
</template>

<script setup>
defineProps({
  title: { type: String, required: true },
  subtitle: { type: String, default: '' },
})

defineEmits(['retake'])

const iconActions = [
  { label: 'Share', icon: '↗' },
  { label: 'Bookmark', icon: '☆' },
  { label: 'Print', icon: '⎙' },
]
</script>
