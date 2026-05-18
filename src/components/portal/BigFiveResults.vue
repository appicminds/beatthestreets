<template>
  <div class="space-y-6">
    <AssessmentResultsHeader
      title="Big Five Assessment Results"
      subtitle="Big Five Assessment completed, check your personalized recommendations."
      @retake="$emit('retake')"
    />

    <div class="grid gap-6 lg:grid-cols-[1fr_360px]">
      <article class="rounded-2xl border border-[#e5e7eb] bg-white p-6 shadow-sm">
        <span class="inline-flex rounded-full border border-[#e5e7eb] bg-[#f8fafc] px-3 py-1 text-xs text-[#475569]">
          {{ data.tag }}
        </span>
        <h2 class="mt-4 font-serif text-3xl italic text-[#121212]">{{ data.headline }}</h2>
        <p class="mt-4 text-sm leading-6 text-[#475569]">{{ data.description }}</p>
      </article>
      <article class="rounded-2xl border border-[#e5e7eb] bg-[#f0f9ff] p-8 flex items-center justify-center">
        <div class="text-center">
          <div class="text-5xl mb-2">✦</div>
          <p class="font-serif text-2xl italic">{{ data.headline }}</p>
        </div>
      </article>
    </div>

    <section class="grid md:grid-cols-3 gap-4">
      <article
        v-for="(block, key) in tipBlocks"
        :key="key"
        class="rounded-2xl border border-[#e5e7eb] bg-white p-5 shadow-sm"
      >
        <h3 class="text-sm font-semibold text-[#121212] mb-3">{{ block.title }}</h3>
        <ul class="space-y-2">
          <li v-for="item in block.items" :key="item" class="text-sm text-[#64748b] flex gap-2">
            <span class="text-primary">•</span>
            {{ item }}
          </li>
        </ul>
      </article>
    </section>

    <section class="rounded-2xl border border-[#e5e7eb] bg-white shadow-sm overflow-hidden">
      <div class="border-b border-[#e5e7eb] px-6 py-5">
        <h3 class="font-serif text-xl italic text-[#121212]">Personality Breakdown</h3>
      </div>
      <div class="p-6 space-y-4">
        <div
          v-for="item in data.breakdown"
          :key="item.name"
          class="flex items-center gap-4"
        >
          <div class="w-28 shrink-0">
            <p class="text-sm font-medium text-[#121212]">{{ item.label }}</p>
            <p class="text-xs text-[#64748b]">{{ item.level }}</p>
          </div>
          <div class="flex-1 h-3 rounded-full bg-[#eff1f3] overflow-hidden">
            <div
              class="h-full rounded-full"
              :style="{ width: `${item.percent}%`, backgroundColor: item.color }"
            />
          </div>
        </div>
      </div>
    </section>

    <section class="space-y-3">
      <article
        v-for="dim in data.dimensions"
        :key="dim.id"
        class="rounded-2xl border border-[#e5e7eb] bg-white overflow-hidden shadow-sm"
      >
        <button
          type="button"
          class="w-full flex items-center justify-between px-6 py-4 text-left hover:bg-gray-50"
          @click="toggle(dim.id)"
        >
          <span class="font-medium text-[#121212]">{{ dim.title }}</span>
          <span class="text-[#64748b]">{{ openId === dim.id ? '−' : '+' }}</span>
        </button>
        <div v-show="openId === dim.id" class="px-6 pb-6 border-t border-[#e5e7eb]">
          <p class="text-xs font-semibold text-[#64748b] mt-4 mb-2">{{ dim.summary }}</p>
          <p class="text-sm text-[#475569] leading-6 mb-4">{{ dim.body }}</p>
          <div class="flex flex-wrap gap-2">
            <span
              v-for="trait in dim.traits"
              :key="trait"
              class="rounded-full bg-primary/10 text-primary text-xs px-3 py-1"
            >
              {{ trait }}
            </span>
          </div>
        </div>
      </article>
    </section>

    <TraitsProgressList :traits="data.traits" />

    <ResultsCtaBanner reset-label="Retest Personality" @reset="$emit('retake')" />
  </div>
</template>

<script setup>
import { computed, ref } from 'vue'
import AssessmentResultsHeader from '@/components/portal/AssessmentResultsHeader.vue'
import TraitsProgressList from '@/components/portal/TraitsProgressList.vue'
import ResultsCtaBanner from '@/components/portal/ResultsCtaBanner.vue'
import { bigFiveResults } from '@/data/assessmentResults.js'

defineEmits(['retake'])

const data = bigFiveResults
const openId = ref('openness')

const tipBlocks = computed(() => ({
  tools: { title: 'Tools To Use', items: data.tips.tools },
  growth: { title: 'Growth Areas', items: data.tips.growth },
  strengths: { title: 'Your Strengths', items: data.tips.strengths },
}))

function toggle(id) {
  openId.value = openId.value === id ? null : id
}
</script>
