<template>
  <section
    class="bg-white py-12 lg:py-20 overflow-hidden"
    aria-label="Partner organizations"
  >
    <div class="max-w-[1320px] mx-auto px-6 sm:px-8">
      <div
        ref="trackRef"
        :class="[
          isMarquee && prefersReducedMotion ? 'overflow-x-auto' : 'overflow-hidden',
        ]"
      >
        <div
          ref="rowRef"
          class="flex w-max items-center flex-nowrap gap-10 sm:gap-12 lg:gap-[83px]"
          :class="[
            isMarquee && !prefersReducedMotion
              ? 'partner-marquee'
              : 'justify-center mx-auto',
          ]"
        >
          <div
            v-for="(logo, i) in displayLogos"
            :key="`${i}-${logo.src}`"
            :class="[
              'relative shrink-0 flex items-center justify-center overflow-hidden',
              logo.frameClass,
            ]"
            :aria-hidden="isMarquee && i >= partnerLogos.length ? 'true' : undefined"
          >
            <img
              :src="logo.src"
              :alt="isMarquee && i >= partnerLogos.length ? '' : logo.alt"
              :class="['max-w-none pointer-events-none', logo.imgClass]"
            />
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, nextTick } from 'vue'
import { partnerLogos } from '@/data/partnerLogos.js'

const trackRef = ref(null)
const rowRef = ref(null)
const isMarquee = ref(false)
const prefersReducedMotion = ref(false)

const displayLogos = computed(() =>
  isMarquee.value && !prefersReducedMotion.value
    ? [...partnerLogos, ...partnerLogos]
    : partnerLogos,
)

let resizeObserver = null
let motionMediaQuery = null

function measureOverflow() {
  const track = trackRef.value
  const row = rowRef.value
  if (!track || !row) return false
  return row.scrollWidth > track.clientWidth + 1
}

async function updateLayout() {
  const track = trackRef.value
  const row = rowRef.value
  if (!track || !row) return

  if (isMarquee.value) {
    isMarquee.value = false
    await nextTick()
  }

  const needsScroll = measureOverflow()
  if (needsScroll !== isMarquee.value) {
    isMarquee.value = needsScroll
  }
}

onMounted(() => {
  motionMediaQuery = window.matchMedia('(prefers-reduced-motion: reduce)')
  prefersReducedMotion.value = motionMediaQuery.matches
  motionMediaQuery.addEventListener('change', onMotionPreferenceChange)

  updateLayout()

  resizeObserver = new ResizeObserver(() => {
    requestAnimationFrame(() => {
      updateLayout()
    })
  })
  if (trackRef.value) resizeObserver.observe(trackRef.value)
})

onUnmounted(() => {
  resizeObserver?.disconnect()
  motionMediaQuery?.removeEventListener('change', onMotionPreferenceChange)
})

function onMotionPreferenceChange(event) {
  prefersReducedMotion.value = event.matches
}
</script>

<style scoped>
.partner-marquee {
  animation: partner-marquee 90s linear infinite;
}

.partner-marquee:hover,
.partner-marquee:focus-within {
  animation-play-state: paused;
}

@keyframes partner-marquee {
  from {
    transform: translateX(0);
  }
  to {
    transform: translateX(-50%);
  }
}

@media (prefers-reduced-motion: reduce) {
  .partner-marquee {
    animation: none;
  }
}
</style>
