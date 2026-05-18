<template>
  <section class="rounded-2xl bg-primary p-8 sm:p-10 text-center text-white">
    <h3 class="font-serif text-2xl sm:text-3xl italic">Ready to put this to work?</h3>
    <p class="mt-2 text-sm text-white/90 max-w-xl mx-auto">
      Explore careers and learning paths that align with the way your mind works.
    </p>
    <div class="mt-6 flex flex-wrap justify-center gap-3">
      <RouterLink
        :to="exploreTo"
        class="inline-flex h-10 items-center gap-2 rounded-full bg-white px-6 text-sm font-medium text-primary hover:bg-white/95"
      >
        {{ exploreLabel }}
        <ArrowRightIcon icon-class="w-4 h-4 text-primary" />
      </RouterLink>
      <button
        type="button"
        class="inline-flex h-10 items-center rounded-full border border-white/60 px-6 text-sm text-white hover:bg-white/10"
        @click="$emit('reset')"
      >
        {{ resetLabel }}
      </button>
    </div>
  </section>
</template>

<script setup>
import ArrowRightIcon from '@/components/icons/ArrowRightIcon.vue'

defineProps({
  exploreTo: { type: String, default: '/portal/careers' },
  exploreLabel: { type: String, default: 'Explore Careers' },
  resetLabel: { type: String, default: 'Reset Personality' },
})

defineEmits(['reset'])
</script>
