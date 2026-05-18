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
        v-if="activeIndex !== null"
        class="fixed inset-0 z-[100] flex items-center justify-center bg-black/90 p-4 sm:p-6"
        role="dialog"
        aria-modal="true"
        :aria-label="currentItem ? `${currentItem.title} gallery image` : 'Gallery'"
        @click.self="close"
      >
        <!-- Close -->
        <button
          type="button"
          class="absolute top-6 right-6 z-10 flex size-12 items-center justify-center rounded-full bg-white/15 text-white transition-colors hover:bg-white/25 focus:outline-none focus-visible:ring-2 focus-visible:ring-white"
          aria-label="Close gallery"
          @click="close"
        >
          <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>

        <!-- Previous -->
        <button
          v-if="items.length > 1"
          type="button"
          class="absolute left-4 sm:left-8 top-1/2 z-10 flex size-[54px] -translate-y-1/2 items-center justify-center rounded-full bg-white/15 text-white transition-colors hover:bg-white/25 focus:outline-none focus-visible:ring-2 focus-visible:ring-white"
          aria-label="Previous image"
          @click.stop="prev"
        >
          <svg class="size-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
          </svg>
        </button>

        <!-- Next -->
        <button
          v-if="items.length > 1"
          type="button"
          class="absolute right-4 sm:right-8 top-1/2 z-10 flex size-[54px] -translate-y-1/2 items-center justify-center rounded-full bg-white/15 text-white transition-colors hover:bg-white/25 focus:outline-none focus-visible:ring-2 focus-visible:ring-white"
          aria-label="Next image"
          @click.stop="next"
        >
          <svg class="size-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
          </svg>
        </button>

        <!-- Image + caption -->
        <div
          class="flex w-full max-w-[1024px] flex-col gap-4"
          @click.stop
        >
          <div
            v-if="currentItem"
            class="relative w-full max-h-[min(765px,75vh)] overflow-hidden rounded-xl aspect-[3/2] sm:aspect-[1024/683]"
          >
            <img
              :src="currentItem.image"
              :alt="currentItem.title"
              class="absolute inset-0 size-full object-cover"
            />
          </div>
          <p
            v-if="currentItem"
            class="text-center text-xl font-semibold leading-7 text-white"
          >
            {{ currentItem.title }}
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

function close() {
  activeIndex.value = null
}

function prev() {
  if (activeIndex.value === null || !props.items.length) return
  activeIndex.value =
    (activeIndex.value - 1 + props.items.length) % props.items.length
}

function next() {
  if (activeIndex.value === null || !props.items.length) return
  activeIndex.value = (activeIndex.value + 1) % props.items.length
}

function onKeydown(event) {
  if (activeIndex.value === null) return
  if (event.key === 'Escape') close()
  if (event.key === 'ArrowLeft') prev()
  if (event.key === 'ArrowRight') next()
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
