<template>
  <svg
    :class="props.iconClass"
    fill="none"
    viewBox="0 0 20 20"
    aria-hidden="true"
  >
    <path
      d="M4 10h12M12 6l4 4-4 4"
      stroke="currentColor"
      :stroke-width="strokeWidth"
      stroke-linecap="round"
      stroke-linejoin="round"
    />
  </svg>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  iconClass: { type: String, default: 'w-5 h-5 shrink-0' },
  /** Thinner stroke for pill CTAs (matches design comps). */
  thin: { type: Boolean, default: true },
})

const strokeWidth = computed(() => (props.thin ? '1.5' : '2'))
</script>
