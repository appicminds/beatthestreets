<template>
  <div class="bg-white">
    <!-- Hero — single background art + portrait row -->
    <section class="px-4 sm:px-6 lg:px-8 pt-6 pb-8">
      <div
        class="relative mx-auto flex max-w-[1320px] min-h-[640px] flex-col gap-[40px] overflow-hidden rounded-3xl bg-primary bg-[url('/images/home/beat-the-streets-hero-texture.png')] bg-cover bg-center lg:min-h-[812px]"
      >
        <div
          class="relative z-10 mx-auto flex w-full max-w-[1320px] flex-1 flex-col items-center pt-14 text-center sm:px-10 lg:pt-20"
        >
          <div
            class="inline-flex items-center rounded-full bg-white/16 px-4 py-2 mb-6 lg:mb-8 border border-white/20">
            <span class="text-white text-sm font-medium leading-5">Serving Antioch &amp; East Bay Area</span>
          </div>

          <h1 class="font-serif text-4xl sm:text-5xl lg:text-[60px] font-bold italic text-white leading-tight lg:leading-[64px] mb-6 mx-auto">
            <span class="block">
              Empowering
              <span class="text-figma-yellow not-italic font-bold"> At-Risk Youth </span>
              to Build
            </span>
            <span class="block mt-1">
              <span class="text-figma-yellow not-italic font-bold">Brighter</span>
              Futures
            </span>
          </h1>

          <p class="text-white text-lg lg:text-xl font-sans max-w-3xl mx-auto mb-8 lg:mb-10 leading-relaxed">
            Free educational support, vocational training, and life skills workshops for youth ages 11-29 in
            Contra Costa, Alameda, and San Francisco counties.
          </p>

          <div class="flex flex-wrap justify-center gap-4 mb-0">
            <RouterLink
              to="/programs/educational"
              class="bg-figma-yellow text-gray-900 font-onest font-semibold rounded-full px-8 sm:px-10 py-4 text-base hover:brightness-95 transition-all inline-flex items-center justify-center gap-2 min-h-[60px] shadow-sm"
            >
              Start Assessment
              <ArrowRightIcon />
            </RouterLink>
            <RouterLink
              to="/about"
              class="border-2 border-white bg-transparent text-white font-onest font-semibold rounded-full px-8 sm:px-10 py-4 text-base hover:bg-white/10 transition-colors inline-flex items-center justify-center gap-2 min-h-[60px]"
            >
              Learn More
            </RouterLink>
          </div>
        </div>

        <!-- In-flow so hero height includes portraits; backgrounds still cover full rounded parent -->
        <div
          class="relative z-20 mt-auto flex shrink-0 items-end justify-center gap-1.5 overflow-x-auto sm:gap-2 lg:gap-3"
        >
          <div
            v-for="(card, i) in photoCards"
            :key="i"
            :class="[
              card.roundedClass ?? 'rounded-[17px]',
              'overflow-hidden shrink-0 relative shadow-lg',
              card.frameClass,
            ]"
            :style="{ backgroundColor: card.bg }"
          >
            <img :src="card.image" :alt="card.alt" class="w-full h-full object-cover object-top" />
          </div>
        </div>
      </div>
    </section>

    <!-- Intro two-col -->
    <section class="bg-white py-14 lg:py-[70px]">
      <div class="max-w-[1320px] mx-auto px-8">
        <div class="flex flex-col lg:flex-row lg:justify-between lg:items-start gap-10 lg:gap-16">
          <h2
            class="font-serif text-3xl sm:text-4xl lg:text-[42px] font-normal italic text-gray-900 capitalize tracking-tight max-w-xl leading-snug">
            Tech&nbsp;Community Resource center &amp; At-Risk Youth and Young Adult Supportive Services (Ages 11-29)
          </h2>
          <p class="text-gray-800 font-sans text-lg lg:text-xl leading-[30px] max-w-[620px]">
            Our programs provide resources to families in the community and FREE supportive services for at-risk
            youth and young adults for ages 11-29 in Contra Costa, Alameda and San Francisco counties with an
            emphasis in Antioch and Pittsburg since 2005.
          </p>
        </div>
      </div>
    </section>

    <!-- Let's Help You Get Started -->
    <section class="bg-white py-14 lg:py-[70px] border-t border-gray-100">
      <div class="max-w-[1320px] mx-auto px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-14 items-start">
          <div class="rounded-3xl overflow-hidden min-h-[320px] lg:min-h-[520px]">
            <img
              :src="assets.intakePhoto"
              alt="Two people in conversation at a desk"
              class="w-full h-full min-h-[320px] lg:min-h-[520px] object-cover"
            />
          </div>
          <div class="pt-0 lg:pt-2">
            <h2 class="font-serif text-4xl lg:text-[46px] font-normal italic text-gray-900 leading-snug mb-6">
              Let’s Help You Get Started
            </h2>
            <div class="text-gray-800 font-sans text-lg leading-[30px] space-y-4 max-w-[620px]">
              <p>
                If you are seeking to enroll into our program for ages 11-29 to receive our FREE supportive services
                and/or if you are just looking for Community Resources, no matter your age, than please take a couple of
                minutes to fill out this In-Take form. This information helps us to know how to best assist you in
                achieving your goals. Whether you are in crisis, senior citizen, disabled and/or you've been
                incarcerated, we are here to help.
              </p>
              <p>We do NOT provide housing; however, we can provide current resources that may be applicable for you.</p>
              <p class="font-semibold text-gray-900">
                PLEASE BE SURE TO SPELL YOUR PHONE NUMBER AND E-MAIL ACCURATELY, THIS IS THE ONLY WAY WE CAN
                COMMUNICATE WITH YOU.
              </p>
              <p>
                Once you complete the intake, we will reach out to you as soon as possible. For quicker service please
                drop in during business hours of Monday-Thursday 11am-6pm, Friday 11am-5pm, or you can call our center
                at 925-481-2104.
              </p>
            </div>
            <div class="flex flex-wrap gap-5 mt-10">
              <RouterLink
                to="/programs/educational"
                class="bg-primary text-white font-onest font-semibold rounded-full px-8 sm:px-10 py-4 text-base hover:bg-primary-dark transition-colors inline-flex items-center justify-center gap-2 min-h-[60px]"
              >
                Get Started Today
                <ArrowRightIcon icon-class="w-5 h-5 shrink-0 text-white" />
              </RouterLink>
              <RouterLink
                to="/#contact"
                class="bg-figma-yellow text-gray-900 font-onest font-semibold rounded-full px-8 sm:px-10 py-4 text-base hover:brightness-95 transition-all inline-flex items-center justify-center gap-2 min-h-[60px]"
              >
                Feedback Form
                <ArrowRightIcon icon-class="w-5 h-5 shrink-0 text-gray-900" />
              </RouterLink>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Impact -->
    <section class="bg-impact-bg py-14 lg:py-[70px]">
      <div class="max-w-[1320px] mx-auto px-8">
        <h2 class="section-title-figma text-center mb-10 lg:mb-12 normal-case">Our Impact in the Community</h2>
        <div class="flex flex-col md:flex-row items-center justify-center gap-10 md:gap-0 md:divide-x md:divide-gray-300">
          <div class="flex flex-col items-center text-center md:px-12 lg:px-24 gap-8">
            <p class="font-serif text-5xl lg:text-[64px] italic font-normal text-gray-900 leading-none">1,000+</p>
            <p class="text-gray-600 font-sans text-lg lg:text-[22px]">Youth Served Annually</p>
          </div>
          <div class="flex flex-col items-center text-center md:px-12 lg:px-24 gap-8">
            <p class="font-serif text-5xl lg:text-[64px] italic font-normal text-gray-900 leading-none">100%</p>
            <p class="text-gray-600 font-sans text-lg lg:text-[22px]">Free Services</p>
          </div>
          <div class="flex flex-col items-center text-center md:px-12 lg:px-24 gap-8">
            <p class="font-serif text-5xl lg:text-[64px] italic font-normal text-gray-900 leading-none">85%</p>
            <p class="text-gray-600 font-sans text-lg lg:text-[22px]">Success Rate</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Supportive Services -->
    <section class="bg-white py-14 lg:py-[70px]">
      <div class="max-w-[1320px] mx-auto px-8">
        <h2 class="section-title-figma mb-10 lg:mb-12 text-left normal-case">supportive services</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-8">
          <article v-for="service in services" :key="service.title" class="flex flex-col gap-6">
            <div class="aspect-[330/220] rounded-lg overflow-hidden bg-gray-100">
              <img
                :src="service.image"
                :alt="service.title"
                class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
              />
            </div>
            <div class="flex flex-col gap-3">
              <h3 class="font-serif text-[26px] italic text-gray-900 capitalize">{{ service.title }}</h3>
              <p class="text-gray-900 font-sans text-[18px] font-light leading-[26px]">{{ service.description }}</p>
              <RouterLink
                :to="service.link"
                class="inline-flex items-center gap-2 self-start border-b border-primary text-primary font-semibold text-base pb-0.5 hover:text-primary-dark"
              >
                Read More
                <ArrowRightIcon icon-class="w-5 h-5" />
              </RouterLink>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- Testimonial -->
    <section class="bg-white overflow-hidden">
      <div class="max-w-[1320px] mx-auto grid grid-cols-1 lg:grid-cols-2 min-h-[400px] lg:min-h-[520px]">
        <div class="relative min-h-[360px] lg:min-h-[520px] bg-white overflow-hidden">
          <img
            :src="assets.testimonialWatercolor"
            alt=""
            aria-hidden="true"
            class="absolute inset-0 w-[122%] h-full object-cover object-left -left-[8%]"
          />
        </div>
        <div class="relative flex min-h-[400px] flex-col lg:min-h-[520px]">
          <div class="absolute inset-0 bg-figma-yellow" aria-hidden="true" />
          <div class="pointer-events-none absolute inset-0 opacity-90" aria-hidden="true">
            <img :src="assets.testimonialTexture" alt="" class="absolute inset-0 h-full w-full object-cover" />
          </div>

          <div
            class="relative z-10 flex flex-1 flex-col px-8 pb-36 pt-10 sm:px-10 sm:pb-40 sm:pt-12 lg:px-[110px] lg:pb-[207px] lg:pt-[110px]"
          >
            <div aria-live="polite" aria-atomic="true" class="max-w-[560px]">
              <Transition name="testimonial-fade" mode="out-in">
                <div :key="currentTestimonialIndex">
                  <blockquote
                    class="font-serif text-xl italic leading-[1.55] tracking-tight text-[#212529] sm:text-2xl lg:text-[28px] lg:leading-[44px] lg:tracking-[-0.75px]"
                  >
                    <p
                      v-for="(line, li) in activeTestimonial.lines"
                      :key="li"
                      :class="li < activeTestimonial.lines.length - 1 ? 'mb-0' : 'mb-0'"
                    >
                      <template v-if="li === 0">"</template>{{ line }}<template
                        v-if="li === activeTestimonial.lines.length - 1"
                      >"</template>
                    </p>
                  </blockquote>
                  <div class="mt-8 space-y-1">
                    <p class="font-onest text-sm font-bold uppercase tracking-[2px] text-[#212529]">
                      {{ activeTestimonial.name }}
                    </p>
                    <p class="font-serif text-sm leading-[18px] text-[#212529]">
                      <template v-for="(roleLine, ri) in activeTestimonial.roleLines" :key="ri">
                        {{ roleLine }}<br v-if="ri < activeTestimonial.roleLines.length - 1" />
                      </template>
                    </p>
                  </div>
                </div>
              </Transition>
            </div>
          </div>

          <!-- Figma 9:843 — white carousel tab, bottom-left; counter lifted over seam -->
          <div
            class="absolute bottom-0 left-0 z-20 flex h-[97px] w-[264px] max-w-[calc(100%-1rem)] items-center bg-white shadow-sm sm:max-w-none"
          >
            <div class="relative flex h-full w-full items-center justify-between px-10 sm:px-12">
              <button
                type="button"
                class="rounded-lg p-2 text-sky-500 transition-colors hover:bg-sky-50 hover:text-sky-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-400/40"
                aria-label="Previous testimonial"
                @click="prevTestimonial"
              >
                <svg class="h-[21px] w-[10px]" fill="none" viewBox="0 0 10 21" aria-hidden="true">
                  <path
                    d="M8 2.5L2 10.25l6 7.75"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  />
                </svg>
              </button>
              <button
                type="button"
                class="rounded-lg p-2 text-sky-500 transition-colors hover:bg-sky-50 hover:text-sky-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-400/40"
                aria-label="Next testimonial"
                @click="nextTestimonial"
              >
                <svg class="h-[21px] w-[10px]" fill="none" viewBox="0 0 10 21" aria-hidden="true">
                  <path
                    d="M2 2.5l6 7.75-6 7.75"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  />
                </svg>
              </button>
            </div>
            <span
              class="pointer-events-none absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 font-serif text-lg italic leading-[34px] text-[#1a233a]"
            >
              {{ testimonialCounterLabel }}
            </span>
          </div>

          <button
            type="button"
            class="absolute bottom-24 right-4 z-30 inline-flex min-h-[44px] min-w-[150px] items-center justify-center gap-2 rounded-[37px] border-2 border-[#1a233a] bg-figma-yellow px-8 py-[22px] text-center font-onest text-xs font-bold uppercase tracking-[2px] text-[#1a233a] underline transition-colors hover:brightness-95 sm:bottom-28 sm:right-6 lg:bottom-[22px] lg:right-10 xl:right-24"
            @click="openDonationModal"
          >
            Donate Today
            <ArrowRightIcon icon-class="w-5 h-5 shrink-0 text-[#1a233a]" />
          </button>
        </div>
      </div>
    </section>

    <!-- Location & mission -->
    <section class="bg-white py-14 lg:py-20">
      <div class="max-w-[1320px] mx-auto px-8 lg:px-14">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-start">
          <div class="flex flex-col gap-8">
            <div
              class="rounded-2xl border-[1.5px] border-primary bg-panel-tint p-8 flex flex-col gap-6"
            >
              <div class="flex items-center gap-3">
                <img :src="assets.iconLocation" alt="" aria-hidden="true" class="w-6 h-6 shrink-0" />
                <h3 class="font-serif text-xl font-bold italic text-gray-900">Location</h3>
              </div>
              <div class="space-y-2 text-gray-700 font-sans text-base">
                <p class="font-semibold">Somerville Towne Center Mall</p>
                <p>2550 Somerville Road, Unit No. 15</p>
                <p>Antioch, CA 94509</p>
                <p class="pt-2">
                  <span class="font-semibold">Office:</span>
                  <a href="tel:+19254812104" class="text-primary hover:underline ml-1">(925) 481-2104</a>
                </p>
              </div>
              <a
                href="https://www.google.com/maps/search/?api=1&query=2550+Somerville+Road+Unit+15+Antioch+CA+94509"
                target="_blank"
                rel="noopener noreferrer"
                class="text-primary font-semibold text-sm hover:underline inline-flex items-center gap-1"
              >
                Get directions
                <ArrowRightIcon icon-class="w-4 h-4" />
              </a>
            </div>
            <div
              class="rounded-2xl border-[1.5px] border-primary bg-panel-tint p-8 flex flex-col gap-6"
            >
              <div class="flex items-center gap-3">
                <img :src="assets.iconClock" alt="" aria-hidden="true" class="w-6 h-6 shrink-0" />
                <h3 class="font-serif text-xl font-bold italic text-gray-900">Business Hours</h3>
              </div>
              <div class="space-y-3.5 text-base text-gray-700 font-sans">
                <div class="flex justify-between gap-4">
                  <span>Monday - Thursday:</span>
                  <span class="font-semibold whitespace-nowrap">11:00 AM - 6:00 PM</span>
                </div>
                <div class="flex justify-between gap-4">
                  <span>Friday:</span>
                  <span class="font-semibold whitespace-nowrap">11:00 AM - 5:00 PM</span>
                </div>
                <div class="flex justify-between gap-4">
                  <span>Saturday:</span>
                  <span class="font-semibold text-right">Temporarily Not Available</span>
                </div>
                <div class="flex justify-between gap-4">
                  <span>Sunday:</span>
                  <span class="font-semibold whitespace-nowrap">Closed</span>
                </div>
              </div>
            </div>
          </div>
          <div class="flex flex-col gap-6">
            <div
              class="inline-flex items-center gap-2 self-start rounded-full bg-[rgba(27,153,232,0.12)] px-4 py-2 text-sm font-medium text-primary"
            >
              <img :src="assets.iconMission" alt="" aria-hidden="true" class="w-4 h-4" />
              Our Mission
            </div>
            <h3 class="font-serif text-3xl lg:text-[42px] italic text-gray-900 capitalize tracking-tight leading-tight">
              Building Stronger Communities Through Youth Empowerment
            </h3>
            <p class="text-gray-600 font-sans text-lg lg:text-xl leading-[30px]">
              To empower at-risk youth in Antioch and the East Bay by providing free educational support, vocational
              training, and life skills workshops.
            </p>
            <div class="flex flex-col gap-6 pt-2">
              <div class="flex gap-4">
                <div class="w-12 h-12 rounded-xl bg-figma-yellow flex items-center justify-center shrink-0">
                  <img :src="assets.iconSupport" alt="" aria-hidden="true" class="w-6 h-6" />
                </div>
                <div>
                  <h4 class="font-serif text-lg font-bold italic text-gray-900 mb-2">Comprehensive Support</h4>
                  <p class="text-gray-600 text-base leading-6">
                    We provide holistic support addressing educational, vocational, and life skill needs to ensure
                    success at every level.
                  </p>
                </div>
              </div>
              <div class="flex gap-4">
                <div class="w-12 h-12 rounded-xl bg-figma-yellow flex items-center justify-center shrink-0">
                  <img :src="assets.iconCommunity" alt="" aria-hidden="true" class="w-6 h-6" />
                </div>
                <div>
                  <h4 class="font-serif text-lg font-bold italic text-gray-900 mb-2">Community Focused</h4>
                  <p class="text-gray-600 text-base leading-6">
                    Serving youth and young adults in Contra Costa, Alameda, and San Francisco counties with emphasis
                    on Antioch and Pittsburg since 2005.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <DonateSection />

    <!-- Get In Touch -->
    <section id="contact" class="bg-white py-14 lg:py-[70px]">
      <div class="max-w-[1320px] mx-auto px-8">
        <div class="text-center mb-10 lg:mb-12">
          <h2 class="section-title-figma mb-4 normal-case">Get in Touch</h2>
          <p class="text-gray-800 font-sans text-lg lg:text-xl max-w-2xl mx-auto leading-[30px]">
            Ready to get started? Contact us today and we'll reach out within 3-5 business days.
          </p>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-8 items-stretch">
          <div class="rounded-2xl border-[1.5px] border-[#eeeff1] p-8 lg:p-9">
            <h3 class="font-serif text-3xl italic text-gray-900 mb-6 capitalize">Send Us a Message</h3>
            <form @submit.prevent="submitForm" class="flex flex-col gap-4">
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm text-gray-700 mb-2 font-sans">First Name *</label>
                  <input
                    v-model="form.firstName"
                    type="text"
                    required
                    class="w-full border border-gray-200 rounded-xl px-4 py-3.5 text-sm font-sans focus:outline-none focus:border-primary transition-colors"
                    placeholder="First Name"
                  />
                </div>
                <div>
                  <label class="block text-sm text-gray-700 mb-2 font-sans">Last Name *</label>
                  <input
                    v-model="form.lastName"
                    type="text"
                    required
                    class="w-full border border-gray-200 rounded-xl px-4 py-3.5 text-sm font-sans focus:outline-none focus:border-primary transition-colors"
                    placeholder="Last Name"
                  />
                </div>
              </div>
              <div>
                <label class="block text-sm text-gray-700 mb-2 font-sans">Email *</label>
                <input
                  v-model="form.email"
                  type="email"
                  required
                  class="w-full border border-gray-200 rounded-xl px-4 py-3.5 text-sm font-sans focus:outline-none focus:border-primary transition-colors"
                  placeholder="your@email.com"
                />
              </div>
              <div>
                <label class="block text-sm text-gray-700 mb-2 font-sans">Message *</label>
                <textarea
                  v-model="form.message"
                  rows="5"
                  required
                  class="w-full border border-gray-200 rounded-xl px-4 py-3.5 text-sm font-sans focus:outline-none focus:border-primary transition-colors resize-none min-h-[148px]"
                  placeholder="Your message..."
                ></textarea>
              </div>
              <button
                type="submit"
                class="w-full bg-primary text-white font-onest font-semibold rounded-full py-4 text-base hover:bg-primary-dark transition-colors inline-flex items-center justify-center gap-2"
              >
                Submit
                <ArrowRightIcon />
              </button>
            </form>
          </div>
          <div class="rounded-3xl overflow-hidden bg-gray-100 min-h-[400px] lg:min-h-[520px]">
            <iframe
              src="https://maps.google.com/maps?q=2550+Somerville+Road+Unit+15,+Antioch,+CA+94509&output=embed"
              class="w-full h-full min-h-[400px] lg:min-h-[520px] border-0"
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"
              title="Beat the Streets location"
            ></iframe>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import ArrowRightIcon from '@/components/icons/ArrowRightIcon.vue'
import DonateSection from '@/components/DonateSection.vue'
import { homePageAssets, homePhotoCards, homeServices } from '@/data/homePageAssets.js'
import { useDonationModal } from '@/composables/useDonationModal.js'

const { open: openDonationModal } = useDonationModal()

const assets = homePageAssets
const photoCards = homePhotoCards
const services = homeServices

const testimonials = [
  {
    lines: [
      'I trust Amplify, I trust the people at Amplify, I trust the quality of training they provide, I trust them to advocate for sex education in schools, I trust that they always focus on what\'s important - the young people.',
    ],
    name: 'Gabe Lowe',
    roleLines: ['Youth Services of Tulsa', 'Director of Youth Development'],
  },
  {
    lines: [
      'The staff met me where I was and helped me see a path forward. Free programs like this are exactly what our community needs.'
    ],
    name: 'Community member',
    roleLines: ['Antioch, CA'],
  },
  {
    lines: [
      'Educational support and life-skills workshops gave my family practical tools we still use today.',
    ],
    name: 'Parent participant',
    roleLines: ['East Bay Area'],
  },
  {
    lines: [
      'From intake to follow-up, the team was respectful, clear, and focused on my goals—not just paperwork.',
    ],
    name: 'Program participant',
    roleLines: ['Ages 11–29 services'],
  },
  {
    lines: [
      'Having a local place to ask questions and get resources without judgment made all the difference.',
    ],
    name: 'Young adult',
    roleLines: ['Contra Costa County'],
  },
]

const currentTestimonialIndex = ref(0)
const activeTestimonial = computed(() => testimonials[currentTestimonialIndex.value])
const testimonialCounterLabel = computed(() => {
  const i = String(currentTestimonialIndex.value + 1).padStart(2, '0')
  const total = String(testimonials.length).padStart(2, '0')
  return `${i} / ${total}`
})

function prevTestimonial() {
  currentTestimonialIndex.value =
    (currentTestimonialIndex.value - 1 + testimonials.length) % testimonials.length
}

function nextTestimonial() {
  currentTestimonialIndex.value = (currentTestimonialIndex.value + 1) % testimonials.length
}

const form = ref({ firstName: '', lastName: '', email: '', message: '' })

function submitForm() {
  alert('Thank you for your message! We will reach out within 3-5 business days.')
  form.value = { firstName: '', lastName: '', email: '', message: '' }
}
</script>

<style scoped>
.testimonial-fade-enter-active,
.testimonial-fade-leave-active {
  transition: opacity 0.2s ease;
}
.testimonial-fade-enter-from,
.testimonial-fade-leave-to {
  opacity: 0;
}
</style>
