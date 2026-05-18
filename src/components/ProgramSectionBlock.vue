<template>
  <section class="bg-white py-14 lg:py-[70px]">
    <div class="max-w-[1320px] mx-auto px-6 sm:px-8 lg:px-[60px]">
      <div
        class="grid grid-cols-1 gap-10 lg:grid-cols-2 lg:gap-[52px]"
        :class="stretchImage ? 'lg:items-stretch' : 'lg:items-center'"
      >
        <div
          class="relative overflow-hidden rounded-3xl"
          :class="[
            imageRight ? 'lg:order-2' : 'lg:order-1',
            stretchImage
              ? 'min-h-[360px] sm:min-h-[400px] lg:min-h-full lg:h-full'
              : 'min-h-[280px] lg:min-h-[420px]',
          ]"
        >
          <img
            v-if="!imageCrop"
            :src="image"
            :alt="title"
            class="w-full h-full min-h-[280px] lg:min-h-[420px] object-cover"
          />
          <div
            v-else
            class="absolute inset-0 overflow-hidden rounded-3xl pointer-events-none"
          >
            <img
              :src="image"
              :alt="title"
              class="absolute max-w-none object-cover"
              :style="{
                height: imageCrop.height,
                width: imageCrop.width,
                top: imageCrop.top,
                left: imageCrop.left,
              }"
            />
          </div>
        </div>

        <div
          class="flex flex-col gap-6 lg:gap-8 max-w-[620px]"
          :class="imageRight ? 'lg:order-1' : 'lg:order-2'"
        >
          <div class="space-y-6 lg:space-y-6">
            <h2 class="font-serif text-3xl sm:text-4xl lg:text-[46px] font-normal italic text-gray-900 capitalize tracking-[-0.92px] leading-normal">
              {{ title }}
            </h2>
            <p v-if="subtitle" class="text-gray-800 font-sans text-lg leading-[26px]">
              {{ subtitle }}
            </p>
            <ul
              v-if="bullets?.length"
              class="space-y-1 text-gray-800 font-sans text-lg leading-[26px] list-none"
            >
              <li v-for="(line, i) in bullets" :key="i">{{ line }}</li>
            </ul>
            <p
              v-for="(text, i) in paragraphs"
              :key="`p-${i}`"
              class="text-gray-800 font-sans text-lg leading-[26px]"
            >
              {{ text }}
            </p>
          </div>
          <RouterLink
            to="/#contact"
            class="inline-flex items-center justify-center gap-2 self-start min-h-[60px] rounded-full bg-primary px-8 py-4 text-base font-onest font-semibold text-white capitalize hover:bg-primary-dark transition-colors"
          >
            schedule an appointment
            <ArrowRightIcon icon-class="w-5 h-5 shrink-0 text-white" />
          </RouterLink>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import ArrowRightIcon from '@/components/icons/ArrowRightIcon.vue'

defineProps({
  title: { type: String, required: true },
  image: { type: String, required: true },
  imageRight: { type: Boolean, default: false },
  stretchImage: { type: Boolean, default: false },
  imageCrop: { type: Object, default: null },
  subtitle: { type: String, default: '' },
  bullets: { type: Array, default: () => [] },
  paragraphs: { type: Array, default: () => [] },
})
</script>
