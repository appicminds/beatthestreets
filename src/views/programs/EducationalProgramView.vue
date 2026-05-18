<template>
  <div class="bg-white">
    <!-- Hero -->
    <section class="px-4 sm:px-6 lg:px-8 pt-6">
      <div
        class="relative mx-auto flex max-w-[1320px] min-h-[320px] sm:min-h-[400px] flex-col justify-center overflow-hidden rounded-3xl px-8 py-16 sm:px-12 lg:px-[112px] lg:py-20"
      >
        <div aria-hidden="true" class="absolute inset-0 pointer-events-none rounded-3xl">
          <img
            :src="assets.heroBg"
            alt=""
            aria-hidden="true"
            class="absolute h-[103%] max-w-none object-cover left-[40%] top-[-1.5%] w-[71%]"
          />
          <div
            class="absolute inset-0 rounded-3xl bg-gradient-to-r from-primary from-[43%] to-transparent to-[91%]"
          />
        </div>
        <div class="relative z-10">
          <h1 class="font-serif text-4xl sm:text-5xl lg:text-[60px] font-normal italic text-white leading-tight lg:leading-[64px]">
            <span class="block">Educational</span>
            <span class="block">Program</span>
          </h1>
        </div>
      </div>
    </section>

    <ProgramSectionBlock
      v-for="section in sectionsBeforeVideo"
      :key="section.title"
      v-bind="section"
    />

    <!-- Video -->
    <section class="bg-white py-14 lg:py-20 px-4 sm:px-6 lg:px-8">
      <div class="max-w-[1320px] mx-auto">
        <a
          href="https://www.youtube.com"
          target="_blank"
          rel="noopener noreferrer"
          class="group relative block rounded-3xl overflow-hidden aspect-video lg:aspect-auto lg:min-h-[520px]"
        >
          <img
            :src="assets.video"
            alt="Beat the Streets with Caedra video"
            class="absolute inset-0 w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]"
          />
          <span
            class="absolute inset-0 flex items-center justify-center bg-black/20 group-hover:bg-black/30 transition-colors"
          >
            <span
              class="flex size-16 items-center justify-center rounded-full bg-white/90 text-primary shadow-lg group-hover:bg-white transition-colors"
            >
              <svg class="w-8 h-8 ml-1" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <polygon points="5,3 19,12 5,21" />
              </svg>
            </span>
          </span>
        </a>
      </div>
    </section>

    <ProgramSectionBlock
      v-for="section in sectionsAfterVideo"
      :key="section.title"
      v-bind="section"
    />

    <DonateSection />
    <ContactSection />
  </div>
</template>

<script setup>
import { computed } from 'vue'
import ProgramSectionBlock from '@/components/ProgramSectionBlock.vue'
import DonateSection from '@/components/DonateSection.vue'
import ContactSection from '@/components/ContactSection.vue'
import { educationalProgramAssets as assets } from '@/data/educationalProgramAssets.js'
import { educationalProgramSections } from '@/data/educationalProgramContent.js'

const sectionsBeforeVideo = computed(() => educationalProgramSections.slice(0, 3))
const sectionsAfterVideo = computed(() => educationalProgramSections.slice(3))
</script>
