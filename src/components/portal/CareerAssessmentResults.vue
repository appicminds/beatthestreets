<template>
  <div class="space-y-6">
    <AssessmentResultsHeader
      title="Career Assessment"
      subtitle="Career assessment completed, check your personalised career profile and recommendations."
      @retake="$emit('retake')"
    />

    <div class="grid gap-6 lg:grid-cols-[1fr_360px]">
      <article class="rounded-2xl border border-[#e5e7eb] bg-white p-6 shadow-sm">
        <span class="inline-flex rounded-full border border-[#e5e7eb] bg-[#f8fafc] px-3 py-1 text-xs text-[#475569]">
          {{ data.tag }}
        </span>
        <h2 class="mt-4 font-serif text-3xl italic text-[#121212]">{{ data.headline }}</h2>
        <p class="mt-4 text-sm leading-6 text-[#475569]">{{ data.description }}</p>
        <p class="mt-6 text-sm text-[#64748b]">View your personalized career recommendations</p>
        <RouterLink
          to="/portal/careers/matches"
          class="mt-4 inline-flex h-10 items-center gap-2 rounded-full bg-primary px-6 text-sm text-white hover:bg-primary-dark"
        >
          View All Career Matches
          <ArrowRightIcon icon-class="w-4 h-4 text-white" />
        </RouterLink>
      </article>

      <article class="rounded-2xl border border-[#e5e7eb] bg-[#f0f9ff] p-6 flex flex-col items-center justify-center text-center min-h-[220px]">
        <p class="text-sm text-[#64748b] mb-2">Your blend</p>
        <p class="font-serif text-2xl italic text-[#121212]">{{ data.subheadline }}</p>
      </article>
    </div>

    <PersonalityBarChart
      subtitle="Your career personality scores across all dimensions"
      :items="data.breakdown"
    />

    <TraitsProgressList :traits="data.traits" />

    <section>
      <div class="flex items-center justify-between mb-4">
        <h3 class="font-serif text-xl italic text-[#121212]">Top Career Matches for You</h3>
        <RouterLink to="/portal/careers/matches" class="text-sm text-primary hover:underline">
          View All
        </RouterLink>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <CareerMatchCard
          v-for="career in previewMatches"
          :key="career.title"
          :career="career"
        />
      </div>
    </section>

    <section class="rounded-2xl border border-[#e5e7eb] bg-white p-6 shadow-sm space-y-6">
      <h3 class="font-serif text-xl italic text-[#121212]">Personality Details</h3>
      <div>
        <h4 class="text-sm font-semibold text-[#121212] mb-2">Complements</h4>
        <p class="text-sm text-[#64748b] leading-6">{{ data.complements }}</p>
      </div>
      <div>
        <h4 class="text-sm font-semibold text-[#121212] mb-2">Conflicts</h4>
        <p class="text-sm text-[#64748b] leading-6">{{ data.conflicts }}</p>
      </div>
      <div>
        <h4 class="text-sm font-semibold text-[#121212] mb-2">Best Work Environments</h4>
        <ul class="grid sm:grid-cols-2 gap-2">
          <li
            v-for="env in data.environments"
            :key="env"
            class="text-sm text-[#64748b] flex items-start gap-2"
          >
            <span class="text-primary mt-0.5">•</span>
            {{ env }}
          </li>
        </ul>
      </div>
    </section>

    <ResultsCtaBanner
      explore-to="/portal/careers/matches"
      explore-label="Explore Careers"
      @reset="$emit('retake')"
    />
  </div>
</template>

<script setup>
import { computed } from 'vue'
import ArrowRightIcon from '@/components/icons/ArrowRightIcon.vue'
import AssessmentResultsHeader from '@/components/portal/AssessmentResultsHeader.vue'
import PersonalityBarChart from '@/components/portal/PersonalityBarChart.vue'
import TraitsProgressList from '@/components/portal/TraitsProgressList.vue'
import ResultsCtaBanner from '@/components/portal/ResultsCtaBanner.vue'
import CareerMatchCard from '@/components/portal/CareerMatchCard.vue'
import { careerResults, careerMatches } from '@/data/assessmentResults.js'

defineEmits(['retake'])

const data = careerResults
const previewMatches = computed(() => careerMatches.slice(0, 4))
</script>
