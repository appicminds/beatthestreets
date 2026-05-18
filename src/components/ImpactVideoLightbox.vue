<template>
  <Teleport to="body">
    <Transition
      enter-active-class="transition-opacity duration-200"
      enter-from-class="opacity-0"
      enter-to-class="opacity-100"
      leave-active-class="transition-opacity duration-200"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div
        v-if="activeIndex !== null && currentItem"
        class="fixed inset-0 z-[100] flex items-center justify-center bg-black/85 p-4 sm:p-8"
        role="dialog"
        aria-modal="true"
        :aria-label="`${currentItem.title} video`"
        @click.self="close"
      >
        <button
          type="button"
          class="absolute top-5 right-5 z-10 flex size-11 items-center justify-center rounded-full bg-white/15 text-white transition-colors hover:bg-white/25 focus:outline-none focus-visible:ring-2 focus-visible:ring-white"
          aria-label="Close video"
          @click="close"
        >
          <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>

        <div class="w-full max-w-4xl" @click.stop>
          <div class="relative w-full overflow-hidden rounded-xl bg-black aspect-video shadow-2xl">
            <iframe
              v-if="youtubeEmbedUrl"
              :key="youtubeEmbedUrl"
              :src="youtubeEmbedUrl"
              :title="currentItem.title"
              class="absolute inset-0 size-full"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
              allowfullscreen
            />
            <video
              v-else-if="currentItem.videoSrc"
              :key="currentItem.videoSrc"
              :src="currentItem.videoSrc"
              :poster="currentItem.image"
              class="absolute inset-0 size-full object-contain bg-black"
              controls
              autoplay
              playsinline
            />
            <img
              v-else
              :src="currentItem.image"
              :alt="currentItem.title"
              class="absolute inset-0 size-full object-cover"
            />
          </div>

          <p class="mt-4 text-center text-lg font-semibold text-white">
            {{ currentItem.title }}
          </p>
          <p
            v-if="!youtubeEmbedUrl && !currentItem.videoSrc"
            class="mt-1 text-center text-sm text-white/70"
          >
            Video link coming soon
          </p>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup>
import { computed, onMounted, onUnmounted, watch } from 'vue'

const props = defineProps({
  items: { type: Array, required: true },
  modelValue: { type: Number, default: null },
})

const emit = defineEmits(['update:modelValue'])

const activeIndex = computed({
  get: () => props.modelValue,
  set: (value) => emit('update:modelValue', value),
})

const currentItem = computed(() =>
  activeIndex.value !== null ? props.items[activeIndex.value] : null,
)

const youtubeEmbedUrl = computed(() => {
  const url = currentItem.value?.videoUrl
  if (!url) return null
  const id = extractYoutubeId(url)
  if (!id) return null
  return `https://www.youtube.com/embed/${id}?autoplay=1&rel=0&modestbranding=1`
})

function extractYoutubeId(url) {
  try {
    const parsed = new URL(url)
    if (parsed.hostname.includes('youtu.be')) {
      return parsed.pathname.slice(1).split('/')[0]
    }
    if (parsed.hostname.includes('youtube.com')) {
      return parsed.searchParams.get('v')
    }
  } catch {
    return null
  }
  return null
}

function close() {
  activeIndex.value = null
}

function onKeydown(event) {
  if (activeIndex.value === null) return
  if (event.key === 'Escape') close()
}

watch(activeIndex, (index) => {
  document.body.style.overflow = index !== null ? 'hidden' : ''
})

onMounted(() => window.addEventListener('keydown', onKeydown))
onUnmounted(() => {
  window.removeEventListener('keydown', onKeydown)
  document.body.style.overflow = ''
})
</script>
