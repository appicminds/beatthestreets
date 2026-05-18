<template>
  <article class="rounded-xl border border-[#f3f4f6] bg-white overflow-hidden flex flex-col">
    <div class="relative h-[200px] w-full bg-[#eff1f3] shrink-0">
      <img
        :src="imageSrc"
        :alt="career.title"
        class="absolute inset-0 h-full w-full object-cover"
        loading="lazy"
        @error="onImageError"
      />
    </div>
    <div class="p-4 flex flex-col flex-1">
      <h3 class="font-semibold text-[#111827] text-[13.7px] leading-snug">{{ career.title }}</h3>
      <p class="mt-1.5 text-[11px] text-[#6b7280] line-clamp-2 flex-1 leading-[15px]">{{ career.description }}</p>

      <div class="mt-4 space-y-5">
        <div>
          <div class="flex justify-between text-[10px] uppercase tracking-wide text-[#6b7280] mb-1">
            <span>Match</span>
            <span class="font-bold text-[#374151] normal-case">{{ career.match }}%</span>
          </div>
          <div class="h-1.5 rounded-full bg-[#f3f4f6] overflow-hidden">
            <div class="h-full rounded-full bg-primary" :style="{ width: `${career.match}%` }" />
          </div>
        </div>

        <div>
          <p class="text-[10px] uppercase tracking-wide text-[#6b7280] mb-1.5">Education Level</p>
          <div class="flex gap-1">
            <span
              v-for="i in 5"
              :key="i"
              class="h-1.5 flex-1 rounded-full"
              :class="i <= career.educationLevel ? 'bg-[#ffcd00]' : 'bg-[#f3f4f6]'"
            />
          </div>
        </div>
      </div>

      <button
        type="button"
        class="mt-4 flex h-9 w-full items-center justify-center gap-1.5 rounded-full bg-primary text-xs font-semibold text-white hover:bg-primary-dark"
      >
        Learn More
        <ArrowRightIcon icon-class="w-3 h-3 text-white" />
      </button>
    </div>
  </article>
</template>

<script setup>
import { ref } from 'vue'
import ArrowRightIcon from '@/components/icons/ArrowRightIcon.vue'

const props = defineProps({
  career: { type: Object, required: true },
})

const imageSrc = ref(props.career.image)

function onImageError() {
  imageSrc.value = '/images/assessments/learning-quiz-1.jpg'
}
</script>
