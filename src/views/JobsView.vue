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
            class="absolute h-[134%] max-w-none object-cover left-[42%] top-[-20%] w-[58%]"
          />
          <div
            class="absolute inset-0 rounded-3xl bg-gradient-to-r from-primary from-[43%] to-transparent to-[91%]"
          />
        </div>
        <div class="relative z-10">
          <h1 class="font-serif text-4xl sm:text-5xl lg:text-[60px] font-normal italic text-white leading-tight lg:leading-[64px]">
            Jobs
          </h1>
          <p class="mt-2 text-white font-sans text-lg lg:text-xl capitalize leading-[30px]">
            employment opportunities &amp; resources
          </p>
        </div>
      </div>
    </section>

    <!-- Open Positions -->
    <section class="py-12 lg:py-[60px]">
      <div class="max-w-[1320px] mx-auto px-6 sm:px-8 lg:px-[70px]">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between mb-8 lg:mb-10">
          <h2 class="font-serif text-3xl sm:text-4xl lg:text-[46px] font-normal italic text-gray-900 capitalize tracking-tight">
            Open Positions
          </h2>
          <div class="flex flex-wrap gap-3 lg:gap-[17px]">
            <button
              v-for="tab in tabs"
              :key="tab"
              type="button"
              @click="activeTab = tab"
              :class="[
                'h-10 px-5 rounded-full text-sm font-medium transition-colors',
                activeTab === tab
                  ? 'bg-figma-yellow text-black'
                  : 'bg-white border border-[#e1e7ef] text-[#0d0f16] hover:border-gray-300',
              ]"
            >
              {{ tab }}
            </button>
          </div>
        </div>

        <div class="flex flex-col gap-6 lg:gap-8">
          <div
            v-for="(row, rowIndex) in jobRows"
            :key="rowIndex"
            class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"
          >
            <article
              v-for="(job, jobIndex) in row"
              :key="`${rowIndex}-${jobIndex}-${job.title}-${job.type}`"
              class="flex flex-col rounded-xl border border-[#eaeaea] bg-white p-6 shadow-[0_20px_20px_rgba(0,0,0,0.04),0_1px_1px_rgba(0,0,0,0.05)]"
            >
              <div class="flex flex-col gap-6 flex-1">
                <div class="flex flex-col gap-3.5">
                  <div class="flex items-center justify-between">
                    <span
                      v-if="job.paid"
                      class="inline-flex h-[22px] items-center rounded-full bg-figma-yellow px-3 text-xs font-bold text-black"
                    >
                      Paid
                    </span>
                    <span
                      class="ml-auto inline-flex h-[22px] items-center rounded-full border border-[#e1e7ef] px-2.5 text-xs font-bold text-[#0d0f16]"
                    >
                      {{ job.type }}
                    </span>
                  </div>
                  <div class="flex flex-col gap-5">
                    <div class="flex flex-col gap-2.5">
                      <h3 class="font-serif text-xl italic text-[#212529] capitalize leading-snug">
                        {{ job.title }}
                      </h3>
                      <div class="flex flex-wrap items-center gap-4 text-sm text-[#65758b]">
                        <span class="inline-flex items-center gap-1">
                          <img :src="assets.iconLocation" alt="" aria-hidden="true" class="w-4 h-4 shrink-0" />
                          {{ job.location }}
                        </span>
                        <span class="inline-flex items-center gap-1">
                          <img :src="assets.iconDepartment" alt="" aria-hidden="true" class="w-4 h-4 shrink-0" />
                          {{ job.department }}
                        </span>
                      </div>
                    </div>
                    <p class="text-[#65758b] font-sans text-base leading-6">
                      {{ job.description }}
                    </p>
                  </div>
                </div>
                <button
                  type="button"
                  class="mt-auto w-full h-11 rounded-full bg-primary text-white text-base font-semibold hover:bg-primary-dark transition-colors"
                  @click="openApply(job)"
                >
                  Apply Now
                </button>
              </div>
            </article>
          </div>
        </div>
      </div>
    </section>

    <!-- Resources -->
    <section class="py-12 lg:py-[60px] bg-white">
      <div class="max-w-[1320px] mx-auto px-6 sm:px-8 lg:px-[70px]">
        <h2 class="font-serif text-3xl sm:text-4xl lg:text-[46px] font-normal italic text-gray-900 capitalize tracking-tight mb-8 lg:mb-10">
          Resources
        </h2>
        <div class="flex gap-6 lg:gap-8 overflow-x-auto pb-2 -mx-2 px-2 snap-x snap-mandatory">
          <div
            v-for="(src, i) in resources"
            :key="i"
            class="snap-start shrink-0 h-[220px] sm:h-[270px] w-[160px] sm:w-[202px] rounded-[14px] overflow-hidden"
          >
            <img :src="src" alt="Career resource" class="w-full h-full object-cover" />
          </div>
        </div>
      </div>
    </section>

    <JobApplyModal
      v-model="applyModalOpen"
      :job="selectedJob"
      :roles="jobRoleOptions"
    />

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
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">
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
import JobApplyModal from '@/components/JobApplyModal.vue'
import DonateSection from '@/components/DonateSection.vue'

/** Jobs page assets from Figma node 16:5 */
const assets = {
  heroBg: '/images/jobs/beat-the-streets-hero.png',
  iconLocation: '/images/jobs/icon-location.svg',
  iconDepartment: '/images/jobs/icon-department.svg',
}

const tabs = ['All Positions', 'Full-time', 'Internship', 'Contract']
const activeTab = ref('All Positions')
const applyModalOpen = ref(false)
const selectedJob = ref(null)

const jobRoleOptions = computed(() => [...new Set(jobs.map((j) => j.title))])

function openApply(job) {
  selectedJob.value = job
  applyModalOpen.value = true
}

const jobs = [
  {
    title: 'Artist Relations Coordinator',
    type: 'Full-time',
    paid: true,
    location: 'Remote',
    department: 'Artist Development',
    description: 'Mentor and guide youth while helping them build life, career, and leadership skills.',
  },
  {
    title: 'Executive Assistant',
    type: 'Full-time',
    paid: true,
    location: 'Global',
    department: 'Marketing',
    description: 'Support leadership, coordinate programs, and keep daily operations running smoothly.',
  },
  {
    title: 'Office Manager',
    type: 'Contract',
    paid: true,
    location: 'NYC',
    department: 'Creative',
    description: 'Support leadership, coordinate programs, and keep daily operations running smoothly.',
  },
  {
    title: 'Office Manager',
    type: 'Contract',
    paid: true,
    location: 'NYC',
    department: 'Creative',
    description: 'Support leadership, coordinate programs, and keep daily operations running smoothly.',
  },
  {
    title: 'Executive Assistant',
    type: 'Internship',
    paid: true,
    location: 'Global',
    department: 'Marketing',
    description: 'Support leadership, coordinate programs, and keep daily operations running smoothly.',
  },
  {
    title: 'Artist Relations Coordinator',
    type: 'Full-time',
    paid: true,
    location: 'Remote',
    department: 'Artist Development',
    description: 'Mentor and guide youth while helping them build life, career, and leadership skills.',
  },
]

const filteredJobs = computed(() => {
  if (activeTab.value === 'All Positions') return jobs
  return jobs.filter((j) => j.type === activeTab.value)
})

const jobRows = computed(() => {
  const list = filteredJobs.value
  const rows = []
  for (let i = 0; i < list.length; i += 3) {
    rows.push(list.slice(i, i + 3))
  }
  return rows
})

const resources = [
  '/images/jobs/gallery-1.jpg',
  '/images/jobs/gallery-2.jpg',
  '/images/jobs/gallery-3.jpg',
  '/images/jobs/gallery-4.jpg',
  '/images/jobs/gallery-5.jpg',
  '/images/jobs/gallery-6.jpg',
  '/images/jobs/gallery-7.jpg',
]

const form = ref({ firstName: '', lastName: '', email: '', message: '' })

function submitForm() {
  alert("Thank you! We will reach out within 3-5 business days.")
  form.value = { firstName: '', lastName: '', email: '', message: '' }
}
</script>
