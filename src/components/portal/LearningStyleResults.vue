<template>
  <div class="space-y-6">
    <AssessmentResultsHeader
      title="Learning Style Results"
      subtitle="Assessment completed — your personalized learning profile"
      @retake="$emit('retake')"
    />

    <div class="grid gap-6 lg:grid-cols-[1fr_443px]">
      <article class="rounded-2xl border border-[#e5e7eb] bg-white p-6 shadow-sm">
        <span class="inline-flex rounded-full border border-[#e5e7eb] bg-[#f8fafc] px-3 py-1 text-xs text-[#475569]">
          {{ data.tag }}
        </span>
        <h2 class="mt-4 font-serif text-3xl italic text-[#121212]">{{ data.headline }}</h2>
        <p class="mt-4 text-sm leading-6 text-[#475569]">{{ data.description }}</p>
      </article>

      <article class="rounded-2xl border border-[#e5e7eb] bg-white p-6 shadow-sm">
        <h3 class="text-base font-semibold text-[#121212]">Top Learning Styles</h3>
        <ul class="mt-4 space-y-3">
          <li v-for="style in data.topStyles" :key="style.name">
            <div class="flex justify-between text-sm mb-1">
              <span>{{ style.name }}</span>
              <span class="font-semibold">{{ style.percent }}%</span>
            </div>
            <div class="h-2 rounded-full bg-[#eff1f3] overflow-hidden">
              <div
                class="h-full rounded-full"
                :style="{ width: `${style.percent}%`, backgroundColor: style.color || '#1b99e8' }"
              />
            </div>
          </li>
        </ul>
      </article>
    </div>

    <PersonalityBarChart
      subtitle="Your learning style scores across all dimensions"
      :items="data.breakdown"
    />

    <TraitsProgressList :traits="data.traits" />

    <ResultsCtaBanner @reset="$emit('retake')" />
  </div>
</template>

<script setup>
import AssessmentResultsHeader from '@/components/portal/AssessmentResultsHeader.vue'
import PersonalityBarChart from '@/components/portal/PersonalityBarChart.vue'
import TraitsProgressList from '@/components/portal/TraitsProgressList.vue'
import ResultsCtaBanner from '@/components/portal/ResultsCtaBanner.vue'
import { learningStyleResults } from '@/data/assessmentResults.js'

defineEmits(['retake'])

const data = learningStyleResults
</script>
