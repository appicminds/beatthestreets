<template>
  <article
    class="flex flex-col overflow-hidden rounded-xl border border-[#eaeaea] bg-white shadow-[0px_10px_15px_-3px_rgba(0,0,0,0.07)]"
  >
    <div class="relative h-56 overflow-hidden">
      <img
        :src="event.image"
        :alt="event.title"
        class="absolute inset-0 h-[114%] w-full max-w-none object-cover top-[-7%]"
      />
      <span
        class="absolute top-4 right-4 rounded-full bg-figma-yellow px-3 py-1 text-xs font-semibold text-black"
      >
        {{ event.badge }}
      </span>
    </div>
    <div class="flex flex-col gap-2 p-6">
      <h3 class="font-serif text-[26px] font-normal italic text-gray-900 leading-8">
        {{ event.title }}
      </h3>
      <p class="text-base italic text-gray-600 leading-6">
        <template v-for="(line, i) in event.description" :key="i">
          <span v-if="i > 0"><br /></span>{{ line }}
        </template>
      </p>
      <div class="flex flex-col gap-3 py-2 text-gray-700">
        <div class="flex gap-3 items-start">
          <svg class="w-5 h-5 text-primary shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
            <line x1="16" y1="2" x2="16" y2="6" />
            <line x1="8" y1="2" x2="8" y2="6" />
            <line x1="3" y1="10" x2="21" y2="10" />
          </svg>
          <span class="text-base leading-6">{{ event.date }}</span>
        </div>
        <div class="flex gap-3 items-start">
          <svg class="w-5 h-5 text-primary shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <circle cx="12" cy="12" r="10" />
            <polyline points="12 6 12 12 16 14" />
          </svg>
          <span class="text-base leading-6">{{ event.time }}</span>
        </div>
        <div class="flex gap-3 items-start">
          <svg class="w-5 h-5 text-primary shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
            <circle cx="12" cy="10" r="3" />
          </svg>
          <span class="text-sm leading-5">
            <template v-for="(line, i) in event.location" :key="i">
              <span v-if="i > 0"><br /></span>{{ line }}
            </template>
          </span>
        </div>
      </div>
      <button
        type="button"
        class="mt-2 flex h-12 w-full items-center justify-center gap-2 rounded-full bg-primary px-8 text-base font-semibold text-white capitalize hover:bg-primary-dark transition-colors"
      >
        Register Now
        <ArrowRightIcon icon-class="w-5 h-5 shrink-0 text-white" />
      </button>
    </div>
  </article>
</template>

<script setup>
import ArrowRightIcon from '@/components/icons/ArrowRightIcon.vue'

defineProps({
  event: { type: Object, required: true },
})
</script>
