<template>
  <div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
      <div class="flex items-center gap-3">
        <RouterLink
          to="/portal/careers"
          class="flex size-9 items-center justify-center rounded-lg border border-[#e2e8f0] bg-white hover:bg-gray-50"
          aria-label="Back to career assessment"
        >
          <ArrowRightIcon icon-class="w-4 h-4 rotate-180" />
        </RouterLink>
        <div>
          <h1 class="text-2xl font-bold text-[#0f172a] tracking-tight">Career Matches</h1>
          <p class="text-sm text-[#64748b]">20 careers for your profile</p>
        </div>
      </div>
      <button
        type="button"
        class="h-[34px] rounded-lg border border-[#e5e7eb] bg-white px-3 text-sm text-[#374151] hover:bg-gray-50"
        @click="retake"
      >
        Retake
      </button>
    </div>

    <div class="flex flex-col lg:flex-row gap-3">
      <input
        v-model="search"
        type="search"
        placeholder="Search careers..."
        class="flex-1 h-11 rounded-xl border border-[#e5e7eb] bg-white px-4 text-sm focus:outline-none focus:border-primary"
      />
      <input
        v-model="location"
        type="text"
        placeholder="Location"
        class="lg:w-48 h-11 rounded-xl border border-[#e5e7eb] bg-white px-4 text-sm focus:outline-none focus:border-primary"
      />
      <select
        v-model="sortBy"
        class="lg:w-44 h-11 rounded-xl border border-[#e5e7eb] bg-white px-3 text-sm focus:outline-none focus:border-primary"
      >
        <option value="match">SORT: Best Match</option>
        <option value="title">SORT: Title</option>
      </select>
      <select
        v-model="education"
        class="lg:w-44 h-11 rounded-xl border border-[#e5e7eb] bg-white px-3 text-sm focus:outline-none focus:border-primary"
      >
        <option value="all">EDUCATION: All</option>
        <option value="3">EDUCATION: 3+</option>
        <option value="4">EDUCATION: 4+</option>
      </select>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
      <CareerMatchCard
        v-for="career in filteredCareers"
        :key="career.title"
        :career="career"
      />
    </div>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue'
import { useRouter } from 'vue-router'
import ArrowRightIcon from '@/components/icons/ArrowRightIcon.vue'
import CareerMatchCard from '@/components/portal/CareerMatchCard.vue'
import { careerMatches } from '@/data/assessmentResults.js'
import { useAssessments } from '@/composables/useAssessments.js'

const router = useRouter()
const { resetAssessment } = useAssessments()

const search = ref('')
const location = ref('')
const sortBy = ref('match')
const education = ref('all')

const filteredCareers = computed(() => {
  let list = [...careerMatches]
  if (search.value.trim()) {
    const q = search.value.toLowerCase()
    list = list.filter(
      (c) => c.title.toLowerCase().includes(q) || c.description.toLowerCase().includes(q),
    )
  }
  if (education.value !== 'all') {
    const min = Number(education.value)
    list = list.filter((c) => c.educationLevel >= min)
  }
  if (sortBy.value === 'title') {
    list.sort((a, b) => a.title.localeCompare(b.title))
  } else {
    list.sort((a, b) => b.match - a.match)
  }
  return list
})

function retake() {
  resetAssessment('careers')
  router.push('/portal/careers/quiz')
}
</script>
