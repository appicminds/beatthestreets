<template>
  <div class="bg-white">
    <!-- Hero — Figma 33:1864 -->
    <section class="px-4 sm:px-6 lg:px-8 pt-6">
      <div
        class="relative mx-auto flex max-w-[1320px] min-h-[320px] lg:min-h-[400px] flex-col justify-center overflow-hidden rounded-3xl px-8 py-16 sm:px-12 lg:px-[112px] lg:pt-20 lg:pb-[100px]"
      >
        <div aria-hidden="true" class="absolute inset-0 pointer-events-none rounded-3xl">
          <img
            :src="assets.heroBg"
            alt=""
            aria-hidden="true"
            class="absolute h-[102.94%] max-w-none object-cover left-[40.4%] top-[-1.47%] w-[70.5%]"
          />
          <div
            class="absolute inset-0 rounded-3xl bg-gradient-to-r from-primary from-[43%] to-transparent to-[91%]"
          />
        </div>
        <div class="relative z-10">
          <h1 class="font-serif text-4xl sm:text-5xl lg:text-[60px] font-normal italic text-white leading-tight lg:leading-[64px]">
            <span class="block">Life Skill</span>
            <span class="block">Program</span>
          </h1>
        </div>
      </div>
    </section>

    <ProgramServicesSection
      title="Life Skill Program"
      :image="assets.lifeSkillProgram"
      :intro="lifeSkillProgramIntro"
      services-title="Support Services"
      :services="lifeSkillSupportServices"
    />

    <ProgramServicesSection
      title="Mentore Services"
      :image="assets.mentorServices"
      :intro="mentorServicesIntro"
      services-title="Benefits of Having a Mentor"
      :services="mentorBenefits"
      image-right
    />

    <DonateSection />
    <ContactSection />
  </div>
</template>

<script setup>
import ProgramServicesSection from '@/components/ProgramServicesSection.vue'
import DonateSection from '@/components/DonateSection.vue'
import ContactSection from '@/components/ContactSection.vue'
import { lifeSkillsProgramAssets as assets } from '@/data/lifeSkillsProgramAssets.js'
import {
  lifeSkillProgramIntro,
  lifeSkillSupportServices,
  mentorServicesIntro,
  mentorBenefits,
} from '@/data/lifeSkillsProgramContent.js'
</script>
