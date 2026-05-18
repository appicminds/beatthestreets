<template>
  <div class="bg-white">
    <!-- Hero — Figma 46:586 -->
    <section class="px-4 sm:px-6 lg:px-8 pt-6">
      <div
        class="relative mx-auto flex max-w-[1320px] min-h-[320px] lg:min-h-[400px] flex-col justify-center overflow-hidden rounded-3xl px-8 py-16 sm:px-12 lg:px-[112px] lg:pt-20 lg:pb-[100px]"
      >
        <div aria-hidden="true" class="absolute inset-0 pointer-events-none rounded-3xl">
          <img
            :src="assets.heroBg"
            alt=""
            aria-hidden="true"
            class="absolute h-[154.6%] max-w-none object-cover left-[40.23%] top-[-27.3%] w-[66.26%]"
          />
          <div
            class="absolute inset-0 rounded-3xl bg-gradient-to-r from-primary from-[43%] to-transparent to-[91%]"
          />
        </div>
        <div class="relative z-10">
          <h1 class="font-serif text-4xl sm:text-5xl lg:text-[60px] font-normal italic text-white leading-tight lg:leading-[64px]">
            Events
          </h1>
        </div>
      </div>
    </section>

    <!-- Upcoming Events & Programs -->
    <section class="py-14 lg:py-[70px]">
      <div class="max-w-[1320px] mx-auto px-6 sm:px-8 lg:px-[70px]">
        <div class="mb-10 lg:mb-12 space-y-3.5">
          <h2 class="font-serif text-3xl sm:text-4xl lg:text-[46px] font-normal italic text-gray-900 capitalize tracking-[-0.92px]">
            Upcoming Events &amp; Programs
          </h2>
          <p class="text-lg text-gray-900 font-sans leading-[26px] max-w-[620px]">
            Empowering our community through education, health, and opportunity
          </p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <EventCard
            v-for="event in upcomingEvents"
            :key="event.title"
            :event="event"
          />
        </div>
      </div>
    </section>

    <!-- Our Impact -->
    <section class="bg-gray-50 py-14 lg:py-[70px]">
      <div class="max-w-[1320px] mx-auto px-6 sm:px-8 lg:px-[70px]">
        <h2 class="font-serif text-3xl sm:text-4xl lg:text-[46px] font-normal italic text-gray-900 capitalize tracking-[-0.92px] mb-8 lg:mb-10">
          Our impact
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          <ImpactVideoCard
            v-for="(video, index) in impactVideos"
            :key="video.title"
            :title="video.title"
            :image="video.image"
            :aria-label="`Play ${video.title}`"
            @click="openImpactVideo(index)"
          />
        </div>

        <ImpactVideoLightbox v-model="activeImpactIndex" :items="impactVideos" />
      </div>
    </section>

    <!-- Gallery -->
    <section class="bg-gray-50 py-14 lg:py-[70px] pt-0">
      <div class="max-w-[1320px] mx-auto px-6 sm:px-8 lg:px-[70px]">
        <h2 class="font-serif text-3xl sm:text-4xl lg:text-[46px] font-normal italic text-gray-900 capitalize tracking-[-0.92px] mb-8 lg:mb-10">
          Gallery
        </h2>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4">
          <button
            v-for="(item, index) in galleryItems"
            :key="item.title"
            type="button"
            class="group relative aspect-square overflow-hidden rounded-lg bg-white shadow-[0px_4px_6px_-1px_rgba(0,0,0,0.1)] cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
            :aria-label="`View ${item.title}`"
            @click="openGallery(index)"
          >
            <img
              :src="item.image"
              :alt="item.title"
              class="absolute inset-0 h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
            />
            <span
              class="absolute inset-0 flex items-center justify-center bg-black/20 opacity-0 transition-opacity group-hover:opacity-100 group-focus-visible:opacity-100"
            >
              <svg class="w-10 h-10 text-white/80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607zM10.5 7.5v6m3-3h-6" />
              </svg>
            </span>
          </button>
        </div>

        <GalleryLightbox v-model="activeGalleryIndex" :items="galleryItems" />
      </div>
    </section>

    <DonateSection />
    <ContactSection />
  </div>
</template>

<script setup>
import { ref } from 'vue'
import EventCard from '@/components/EventCard.vue'
import ImpactVideoCard from '@/components/ImpactVideoCard.vue'
import ImpactVideoLightbox from '@/components/ImpactVideoLightbox.vue'
import GalleryLightbox from '@/components/GalleryLightbox.vue'
import DonateSection from '@/components/DonateSection.vue'
import ContactSection from '@/components/ContactSection.vue'
import { eventsPageAssets as assets } from '@/data/eventsPageAssets.js'
import {
  upcomingEvents,
  impactVideos,
  galleryItems,
} from '@/data/eventsPageContent.js'

const activeGalleryIndex = ref(null)
const activeImpactIndex = ref(null)

function openGallery(index) {
  activeGalleryIndex.value = index
}

function openImpactVideo(index) {
  activeImpactIndex.value = index
}
</script>
