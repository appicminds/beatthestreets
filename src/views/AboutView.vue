<template>
  <div class="bg-white">
    <!-- Hero — Figma 64:11821 -->
    <section class="px-4 sm:px-6 lg:px-8 pt-6">
      <div
        class="relative mx-auto flex max-w-[1320px] min-h-[320px] lg:min-h-[400px] flex-col justify-center overflow-hidden rounded-3xl px-8 py-16 sm:px-12 lg:px-[112px] lg:pt-20 lg:pb-[100px]"
      >
        <div aria-hidden="true" class="absolute inset-0 pointer-events-none rounded-3xl">
          <img
            :src="assets.heroBg"
            alt=""
            aria-hidden="true"
            class="absolute h-[110.4%] max-w-none object-cover left-[40.86%] top-[-5.2%] w-[59.14%]"
          />
          <div
            class="absolute inset-0 rounded-3xl bg-gradient-to-r from-primary from-[43%] to-transparent to-[91%]"
          />
        </div>
        <h1 class="relative z-10 font-serif text-4xl sm:text-5xl lg:text-[60px] font-normal italic text-white leading-tight lg:leading-[64px]">
          Who We Are
        </h1>
      </div>
    </section>

    <!-- Beat the Streets, Inc. — Figma 64:11823 -->
    <section class="py-14 lg:py-[70px]">
      <div class="max-w-[1320px] mx-auto px-6 sm:px-8 lg:px-[70px]">
        <div class="grid grid-cols-1 gap-10 lg:grid-cols-2 lg:gap-[52px] lg:items-center">
          <div class="relative min-h-[360px] overflow-hidden rounded-3xl lg:min-h-[612px]">
            <img
              :src="assets.introImage"
              alt="Beat the Streets community"
              class="absolute inset-0 size-full object-cover"
            />
          </div>
          <div class="max-w-[620px] space-y-6">
            <h2 class="font-serif text-3xl sm:text-4xl lg:text-[46px] font-normal italic text-gray-900 capitalize tracking-[-0.92px]">
              Beat the Streets, Inc.
            </h2>
            <div class="space-y-4 text-lg text-gray-800 font-sans leading-[26px]">
              <p>
                Beat the Streets, Inc. is a nonprofit resource center founded in 2005 by a single mother in an effort to motivate the young adults in her neighborhood to achieve a high school diploma, seek higher education, and gain willful employment.
              </p>
              <p>
                The organization is governed by the Board of Directors and has been certified by the Internal Revenue Service as exempt under section 501(c)(3) and classified as a public charity. Classification under the 2002 NAICS definitions includes:
              </p>
            </div>
            <div
              v-for="item in introNaics"
              :key="item.code"
              class="space-y-2.5"
            >
              <p class="font-onest font-semibold uppercase text-lg text-gray-900 leading-[26px]">
                {{ item.code }}
              </p>
              <p class="text-lg text-gray-800 font-sans leading-[26px]">
                {{ item.description }}
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Services and workshops — Figma 64:11835 -->
    <section class="py-14 lg:py-[70px] bg-white">
      <div class="max-w-[1320px] mx-auto px-6 sm:px-8 lg:px-[70px]">
        <div class="grid grid-cols-1 gap-10 lg:grid-cols-2 lg:gap-[52px] lg:items-center">
          <div class="max-w-[620px] space-y-6 order-2 lg:order-1">
            <h2 class="font-serif text-3xl sm:text-4xl lg:text-[46px] font-normal italic text-gray-900 capitalize tracking-[-0.92px]">
              Services And Workshops
            </h2>
            <p
              v-for="(paragraph, i) in servicesWorkshopsParagraphs"
              :key="i"
              class="text-lg text-gray-800 font-sans leading-[26px]"
            >
              {{ paragraph }}
            </p>
          </div>
          <div class="relative min-h-[280px] overflow-hidden rounded-3xl lg:min-h-[310px] order-1 lg:order-2">
            <img
              :src="assets.servicesImage"
              alt="Services and workshops"
              class="absolute inset-0 size-full object-cover"
            />
          </div>
        </div>
      </div>
    </section>

    <!-- Life Skill Program — Figma 345:1996 -->
    <ProgramServicesSection
      :title="lifeSkillsSection.title"
      :image="lifeSkillsSection.image"
      :intro="lifeSkillsSection.intro"
      :services="lifeSkillsSection.services"
      services-title="Support Services"
    />

    <!-- Video spotlight — Figma 64:11841 -->
    <section class="py-14 lg:py-[70px]">
      <div class="max-w-[1320px] mx-auto px-6 sm:px-8 lg:px-[70px]">
        <div class="relative overflow-hidden rounded-3xl aspect-[16/9] lg:aspect-auto lg:min-h-[520px]">
          <img
            :src="assets.videoPoster"
            alt="Business Spotlight with Tracy Tate Jones"
            class="absolute inset-0 size-full object-cover"
          />
          <a
            :href="videoSpotlightUrl"
            target="_blank"
            rel="noopener noreferrer"
            class="absolute inset-0 flex items-center justify-center bg-black/20 transition-colors hover:bg-black/30"
            aria-label="Play Business Spotlight video on YouTube"
          >
            <span class="flex size-20 items-center justify-center rounded-full bg-white/90 pl-1 transition-transform hover:scale-105">
              <svg class="size-10 text-primary" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <polygon points="5,3 19,12 5,21" />
              </svg>
            </span>
          </a>
        </div>
      </div>
    </section>

    <!-- Meet the Team — Figma 64:11843 -->
    <section class="py-14 lg:py-[70px]">
      <div class="max-w-[1320px] mx-auto px-6 sm:px-8 lg:px-[70px]">
        <h2 class="font-serif text-3xl sm:text-4xl lg:text-[46px] font-normal italic text-gray-900 capitalize tracking-[-0.92px] mb-10 lg:mb-12">
          Meet The Team
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
          <TeamMemberCard
            v-for="member in teamMembers"
            :key="member.name"
            v-bind="member"
          />
        </div>
      </div>
    </section>

    <!-- Resources — Figma 64:12245 -->
    <section class="bg-[#e6f5ff] py-14 lg:py-[60px]">
      <div class="max-w-[1320px] mx-auto px-6 sm:px-8 lg:px-[70px]">
        <h2 class="font-serif text-3xl sm:text-4xl lg:text-[46px] font-normal italic text-gray-900 capitalize tracking-[-0.92px] mb-10">
          Resources
        </h2>
        <div class="flex gap-6 lg:gap-8 overflow-x-auto pb-2 -mx-2 px-2 snap-x snap-mandatory">
          <div
            v-for="(src, i) in resourceImages"
            :key="i"
            class="snap-start shrink-0 h-[220px] sm:h-[270px] w-[160px] sm:w-[202px] rounded-[14px] overflow-hidden"
          >
            <img :src="src" alt="Community resource" class="size-full object-cover" />
          </div>
        </div>
      </div>
    </section>

    <!-- Volunteer — Figma 64:12256 -->
    <section class="py-14 lg:py-[70px]">
      <div class="max-w-[1320px] mx-auto px-6 sm:px-8 lg:px-[70px]">
        <div class="grid grid-cols-1 gap-10 lg:grid-cols-2 lg:gap-[52px] lg:items-center">
          <div class="relative min-h-[360px] overflow-hidden rounded-3xl lg:min-h-[498px]">
            <img
              :src="assets.volunteerImage"
              alt="Volunteers at Beat the Streets"
              class="absolute inset-0 size-full object-cover"
            />
          </div>
          <div class="max-w-[660px] space-y-6">
            <h2 class="font-serif text-3xl sm:text-4xl lg:text-[46px] font-normal italic text-gray-900 capitalize tracking-[-0.92px]">
              Volunteer
            </h2>
            <p class="text-[22px] font-medium text-gray-900 font-sans leading-[26px]">
              "YOU" Can Make a Difference
            </p>
            <p class="text-lg text-gray-800 font-sans leading-[26px]">
              Beat the Streets, Inc. depends on the support of volunteers to complete our mission of empowering at-risk youth and young adults with adequate resources to fulfill self-improvement through our resources.
            </p>
            <div class="space-y-3.5">
              <div
                v-for="(callout, i) in volunteerCallouts"
                :key="i"
                class="p-5 text-base text-gray-900 font-sans leading-[22px]"
                :class="
                  callout.variant === 'blue'
                    ? 'bg-gradient-to-r from-[#e6f5ff] from-[14%] to-transparent'
                    : 'bg-gradient-to-r from-[rgba(255,205,0,0.2)] from-[14%] to-transparent'
                "
              >
                {{ callout.text }}
              </div>
            </div>
            <a
              href="#volunteer-application"
              class="inline-flex items-center justify-center min-h-[48px] rounded-full bg-primary px-8 py-3 text-base font-onest font-semibold text-white capitalize hover:bg-primary-dark transition-colors"
            >
              Volunteer Application
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- Volunteer Application — Figma 64:12299 -->
    <section id="volunteer-application" class="py-14 lg:py-[70px] bg-white">
      <div class="max-w-[1320px] mx-auto px-6 sm:px-8 lg:px-[60px] space-y-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">
          <div class="rounded-2xl border-[1.5px] border-[#eeeff1] p-8 lg:p-9">
            <div class="mb-6 space-y-3">
              <h2 class="font-serif text-[32px] font-normal italic text-gray-900 capitalize tracking-[-0.64px]">
                Volunteer Application
              </h2>
              <p class="text-base text-gray-800 font-sans leading-5">
                Please complete the application and send it to one of the emails below. You may also submit the application in person.
              </p>
            </div>
            <form class="flex flex-col gap-[18px]" @submit.prevent="submitVolunteerForm">
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm text-[#374151] mb-2 font-sans">First Name *</label>
                  <input
                    v-model="volunteerForm.firstName"
                    type="text"
                    required
                    class="w-full h-[52px] border border-[#e5e7eb] rounded-xl px-4 text-sm font-sans focus:outline-none focus:border-primary"
                    placeholder="First Name"
                  />
                </div>
                <div>
                  <label class="block text-sm text-[#374151] mb-2 font-sans">Last Name *</label>
                  <input
                    v-model="volunteerForm.lastName"
                    type="text"
                    required
                    class="w-full h-[52px] border border-[#e5e7eb] rounded-xl px-4 text-sm font-sans focus:outline-none focus:border-primary"
                    placeholder="Last Name"
                  />
                </div>
              </div>
              <div>
                <label class="block text-sm text-[#374151] mb-2 font-sans">Email *</label>
                <input
                  v-model="volunteerForm.email"
                  type="email"
                  required
                  class="w-full h-[52px] border border-[#e5e7eb] rounded-xl px-4 text-sm font-sans focus:outline-none focus:border-primary"
                  placeholder="your@email.com"
                />
              </div>
              <div>
                <label class="block text-sm text-[#374151] mb-2 font-sans">Comment *</label>
                <textarea
                  v-model="volunteerForm.comment"
                  rows="5"
                  required
                  class="w-full min-h-[148px] border border-[#e5e7eb] rounded-xl px-4 py-3 text-sm font-sans resize-none focus:outline-none focus:border-primary"
                  placeholder="Tell us about your interest in volunteering..."
                />
              </div>
              <button
                type="submit"
                class="w-full h-14 rounded-full bg-primary text-white font-semibold text-base hover:bg-primary-dark transition-colors inline-flex items-center justify-center gap-2"
              >
                Submit
                <ArrowRightIcon />
              </button>
            </form>
            <hr class="my-6 border-[#eeeff1]" />
            <div class="space-y-2 text-center text-sm text-gray-900 font-sans">
              <p class="font-medium">Please Contact Us For More Information</p>
              <p>
                Program Director - Malik Ashorobi:
                <a href="mailto:mashorobi@beatthestreetca.org" class="text-[#0043be] hover:underline">mashorobi@beatthestreetca.org</a>
              </p>
              <p>
                Office Number:
                <a href="tel:+19254812104" class="text-[#0043be] hover:underline">(925) 481-2104</a>
              </p>
            </div>
          </div>

          <div class="rounded-3xl overflow-hidden bg-gray-100 min-h-[400px] lg:min-h-[750px]">
            <iframe
              src="https://maps.google.com/maps?q=Somerville+Towne+Center+Mall,+Antioch,+CA+94509&output=embed"
              class="w-full h-full min-h-[400px] lg:min-h-[750px] border-0"
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"
              title="Beat the Streets location"
            />
          </div>
        </div>

        <div class="rounded-2xl bg-[#e6f5ff] p-8 text-center space-y-4 text-lg text-gray-900 font-sans leading-[22px]">
          <p>
            It is the policy of this Beat the Streets, Inc. to provide equal opportunities without regard to race, color, religion, national origin, gender, sexual preference, age, or disability.
          </p>
          <p class="font-light italic text-base">
            *PLEASE NOTE BACKGROUND CHECK ARE REQUIRED*
            <br />
            WE APOLOGIZE IN ADVANCE FOR THIS INCONVENIENCE
          </p>
        </div>
      </div>
    </section>

    <DonateSection />
  </div>
</template>

<script setup>
import { ref } from 'vue'
import ArrowRightIcon from '@/components/icons/ArrowRightIcon.vue'
import DonateSection from '@/components/DonateSection.vue'
import ProgramServicesSection from '@/components/ProgramServicesSection.vue'
import TeamMemberCard from '@/components/TeamMemberCard.vue'
import { aboutPageAssets as assets } from '@/data/aboutPageAssets.js'
import {
  introNaics,
  servicesWorkshopsParagraphs,
  volunteerCallouts,
  teamMembers,
  resourceImages,
  lifeSkillsSection,
  videoSpotlightUrl,
} from '@/data/aboutPageContent.js'

const volunteerForm = ref({
  firstName: '',
  lastName: '',
  email: '',
  comment: '',
})

function submitVolunteerForm() {
  alert('Thank you! Your volunteer application has been submitted.')
  volunteerForm.value = { firstName: '', lastName: '', email: '', comment: '' }
}
</script>
