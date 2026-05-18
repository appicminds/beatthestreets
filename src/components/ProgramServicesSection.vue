<template>
  <section class="bg-white py-14 lg:py-[70px]">
    <div class="max-w-[1320px] mx-auto px-6 sm:px-8 lg:px-[60px]">
      <div class="grid grid-cols-1 gap-10 lg:grid-cols-2 lg:gap-[52px] lg:items-stretch">
        <div
          class="relative min-h-[360px] sm:min-h-[400px] lg:min-h-full overflow-hidden rounded-3xl"
          :class="imageRight ? 'lg:order-2' : 'lg:order-1'"
        >
          <div class="absolute inset-0 overflow-hidden rounded-3xl pointer-events-none">
            <img
              :src="image"
              :alt="title"
              class="absolute max-w-none object-cover"
              :class="imageCrop ? '' : 'inset-0 size-full'"
              :style="imageCrop || undefined"
            />
          </div>
        </div>

        <div
          class="flex flex-col gap-6 lg:gap-8 max-w-[620px]"
          :class="imageRight ? 'lg:order-1' : 'lg:order-2'"
        >
          <div class="space-y-6">
            <h2 class="font-serif text-3xl sm:text-4xl lg:text-[46px] font-normal italic text-gray-900 capitalize tracking-[-0.92px] leading-normal">
              {{ title }}
            </h2>
            <p class="text-gray-800 font-sans text-lg leading-[26px]">
              {{ intro }}
            </p>
            <div
              class="flex flex-col gap-2.5 bg-gradient-to-r from-[#e6f5ff] from-[14%] to-transparent p-5 text-lg"
            >
              <p class="font-onest font-semibold uppercase text-gray-900 leading-[26px]">
                {{ servicesTitle }}
              </p>
              <ul class="list-disc pl-7 space-y-0 text-gray-800 font-sans leading-[26px]">
                <li v-for="(item, i) in services" :key="i">{{ item }}</li>
              </ul>
            </div>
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
  intro: { type: String, required: true },
  servicesTitle: { type: String, required: true },
  services: { type: Array, required: true },
  imageRight: { type: Boolean, default: false },
  imageCrop: { type: Object, default: null },
})
</script>
