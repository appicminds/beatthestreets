<template>
  <section class="relative py-16 lg:py-20 overflow-hidden min-h-[400px] flex items-center">
    <div class="absolute inset-0 bg-donate-blue" aria-hidden="true" />
    <div class="absolute inset-0 opacity-40 pointer-events-none overflow-hidden" aria-hidden="true">
      <img
        :src="assets.donateTexture"
        alt=""
        class="absolute h-[104%] w-[40%] max-w-none object-cover left-0 -top-[2%]"
      />
    </div>
    <div class="relative z-10 max-w-[1320px] mx-auto px-8 text-center w-full">
      <h2 class="font-serif text-5xl lg:text-[64px] italic text-white mb-6 leading-tight">Donate</h2>
      <p class="text-white text-lg lg:text-[22px] leading-9 mb-10 max-w-5xl mx-auto font-sans">
        Our work is powered from the generosity of our donors. Become a beatthestreets Advocate.
        Please Help Us Make a Difference in The Lives of At-Risk Youth
      </p>
      <div class="flex flex-wrap justify-center gap-3 lg:gap-4">
        <button
          type="button"
          class="bg-figma-yellow text-gray-900 font-onest font-semibold rounded-full px-8 py-4 text-base inline-flex items-center gap-2 h-[60px] hover:brightness-95 transition-all"
          @click="openDonationModal"
        >
          <img :src="assets.donateHeart" alt="" aria-hidden="true" class="w-5 h-5 object-contain" />
          Donate Here
        </button>
        <a
          href="https://www.paypal.com"
          target="_blank"
          rel="noopener noreferrer"
          class="bg-white text-gray-900 font-onest font-semibold rounded-full px-8 py-4 text-base inline-flex items-center gap-2 h-[60px] hover:bg-gray-100 transition-colors"
        >
          <span class="w-[22px] h-[22px] shrink-0 flex items-center justify-center overflow-hidden">
            <img :src="assets.paypalMark" alt="" class="max-w-full max-h-full object-contain" />
          </span>
          Donate via PayPal
        </a>
        <a
          href="https://www.zellepay.com"
          target="_blank"
          rel="noopener noreferrer"
          class="bg-white text-gray-900 font-onest font-semibold rounded-full px-8 py-4 text-base inline-flex items-center gap-2 h-[60px] hover:bg-gray-100 transition-colors"
        >
          <span class="w-3 h-5 shrink-0 overflow-hidden inline-block">
            <img :src="assets.zelleMark" alt="" class="w-full h-full object-cover scale-[2]" />
          </span>
          Donate via Zelle
        </a>
      </div>
      <div class="mt-6 flex items-center justify-center gap-2 text-sky-100 text-sm font-sans">
        <img :src="assets.lockIcon" alt="" class="w-4 h-4 opacity-90" />
        <span>100% Secure Transaction. Tax-deductible under 501(c)(3).</span>
      </div>
    </div>
  </section>
</template>

<script setup>
import { siteAssets } from '@/data/siteAssets.js'
import { useDonationModal } from '@/composables/useDonationModal.js'

const { open: openDonationModal } = useDonationModal()

const assets = {
  donateTexture: siteAssets.donate.texture,
  donateHeart: siteAssets.donate.heart,
  paypalMark: siteAssets.donate.paypal,
  zelleMark: siteAssets.donate.zelle,
  lockIcon: siteAssets.donate.lock,
}
</script>
