<template>
  <nav
    class="flex w-full max-w-[1376px] gap-1 rounded-full bg-[#eff1f3] p-1.5"
    aria-label="Assessment sections"
  >
    <RouterLink
      v-for="tab in assessmentTabs"
      :key="tab.id"
      :to="tab.path"
      class="flex h-11 flex-1 items-center justify-center rounded-full px-3 text-base transition-colors"
      :class="
        isActive(tab.path)
          ? 'bg-white font-semibold text-[#344054] shadow-sm'
          : 'font-normal text-[#667085] hover:text-[#344054]'
      "
    >
      {{ tab.label }}
    </RouterLink>
  </nav>
</template>

<script setup>
import { useRoute } from 'vue-router'
import { assessmentTabs } from '@/data/portalAssessments.js'

const route = useRoute()

function isActive(path) {
  return route.path === path || route.path.startsWith(`${path}/`)
}
</script>
