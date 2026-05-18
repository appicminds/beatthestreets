<template>
  <div class="space-y-6">
    <AssessmentResultsHeader
      title="Your Wellness Results"
      subtitle="Assessment completed, your personal wellness snapshot."
      @retake="$emit('retake')"
    />

    <div class="grid gap-6 lg:grid-cols-[1fr_320px]">
      <article class="rounded-2xl border border-[#e5e7eb] bg-white p-6 shadow-sm">
        <span class="inline-flex rounded-full border border-[#e5e7eb] bg-[#f8fafc] px-3 py-1 text-xs text-[#475569]">
          {{ data.tag }}
        </span>
        <h2 class="mt-4 font-serif text-3xl italic text-[#121212]">{{ data.headline }}</h2>
        <p class="mt-4 text-sm leading-6 text-[#475569]">{{ data.description }}</p>
        <p class="mt-4 inline-flex items-center gap-2 text-sm text-emerald-700">
          <span class="size-2 rounded-full bg-emerald-500" />
          {{ data.status }}
        </p>
      </article>

      <article class="rounded-2xl border border-[#e5e7eb] bg-white p-6 flex flex-col items-center justify-center">
        <div
          class="relative size-40 rounded-full border-[10px] border-[#eff1f3] flex items-center justify-center"
          style="border-top-color: #1b99e8; border-right-color: #1b99e8"
        >
          <div class="text-center">
            <p class="text-3xl font-bold text-[#121212]">{{ data.overallScore }}</p>
            <p class="text-xs text-[#64748b]">OUT OF {{ data.maxScore }}</p>
          </div>
        </div>
      </article>
    </div>

    <PersonalityBarChart
      subtitle="Your wellness scores across key dimensions"
      :items="data.breakdown"
      :max-score="5"
      scale="decimal"
    />

    <TraitsProgressList
      title="Your Wellness Traits"
      subtitle="Each area measured on a scale of 0% to 100%"
      :traits="data.traits"
    />

    <section class="rounded-2xl border border-[#e5e7eb] bg-white shadow-sm overflow-hidden">
      <div class="border-b border-[#e5e7eb] px-6 py-5">
        <h3 class="font-serif text-xl italic text-[#121212]">Since Your Last Check-In</h3>
        <p class="text-sm text-[#64748b] mt-1">{{ data.improvementNote }}</p>
      </div>
      <ul class="divide-y divide-[#e5e7eb]">
        <li
          v-for="row in data.checkIn"
          :key="row.name"
          class="flex flex-wrap items-center justify-between gap-3 px-6 py-4 text-sm"
        >
          <span class="font-medium text-[#121212]">{{ row.name }}</span>
          <span class="text-[#64748b]">
            {{ row.previous }} → <strong class="text-[#121212]">{{ row.current }}</strong>
          </span>
          <span class="rounded-full bg-emerald-50 text-emerald-700 text-xs font-medium px-2 py-1">
            +{{ row.change.toFixed(1) }}
          </span>
        </li>
      </ul>
    </section>

    <ResultsCtaBanner @reset="$emit('retake')" />
  </div>
</template>

<script setup>
import AssessmentResultsHeader from '@/components/portal/AssessmentResultsHeader.vue'
import PersonalityBarChart from '@/components/portal/PersonalityBarChart.vue'
import TraitsProgressList from '@/components/portal/TraitsProgressList.vue'
import ResultsCtaBanner from '@/components/portal/ResultsCtaBanner.vue'
import { healthResults } from '@/data/assessmentResults.js'

defineEmits(['retake'])

const data = healthResults
</script>
