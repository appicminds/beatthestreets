<template>
  <div class="flex flex-col items-center gap-8 w-full max-w-[400px] mx-auto text-center">
    <div class="flex size-[88px] items-center justify-center">
      <img
        v-if="iconSrc"
        :src="iconSrc"
        alt=""
        aria-hidden="true"
        class="size-[88px] object-contain"
      />
      <div
        v-else
        class="flex size-[88px] items-center justify-center rounded-full bg-primary/10 text-primary"
      >
        <svg class="size-10" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path
            d="M12 3v18M3 12h18"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
          />
        </svg>
      </div>
    </div>

    <div class="space-y-1.5">
      <h2 class="text-xl font-semibold text-[#0f172a]">{{ title }}</h2>
      <p class="text-sm leading-5 text-[#64748b]">{{ description }}</p>
    </div>

    <RouterLink
      :to="ctaTo"
      class="flex h-[42px] w-full items-center justify-center gap-2 rounded-full bg-primary text-lg text-white tracking-tight hover:bg-primary-dark transition-colors"
    >
      {{ cta }}
      <ArrowRightIcon icon-class="w-5 h-5 text-white" />
    </RouterLink>
  </div>
</template>

<script setup>
import ArrowRightIcon from '@/components/icons/ArrowRightIcon.vue'
import { siteAssets } from '@/data/siteAssets.js'

defineProps({
  title: { type: String, required: true },
  description: { type: String, required: true },
  cta: { type: String, required: true },
  ctaTo: { type: String, required: true },
  iconSrc: { type: String, default: siteAssets.portal.careersIcon },
})
</script>
