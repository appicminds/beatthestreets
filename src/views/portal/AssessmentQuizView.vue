<template>
  <div class="min-h-screen flex flex-col bg-white">
    <header class="h-[100px] border-b border-[#e7e7e7] flex items-center justify-between px-6 lg:px-[30px]">
      <RouterLink :to="config.portalPath">
        <img
          :src="siteAssets.logo"
          alt="Beat the Streets, Inc."
          class="h-[72px] w-auto max-w-[270px] object-contain"
        />
      </RouterLink>
      <a
        href="mailto:info@beatthestreetsca.org"
        class="inline-flex h-12 items-center rounded-full border border-primary px-8 text-primary text-base hover:bg-primary/5"
      >
        Need Help?
      </a>
    </header>

    <div class="h-2 bg-[#ffcd00]/20">
      <div
        class="h-full bg-[#ffcd00] transition-all duration-300"
        :style="{ width: `${progressPercent}%` }"
      />
    </div>

    <div class="flex-1 bg-[#f6f7f9] overflow-auto pb-[106px]">
      <div class="max-w-[1320px] mx-auto px-4 sm:px-10 pt-10">
        <div class="flex items-center justify-center gap-2 text-[#292f3d] mb-10">
          <div
            class="size-6 rounded-full border-2 border-primary border-t-transparent animate-spin"
            aria-hidden="true"
          />
          <span class="text-lg tracking-wide">
            Question {{ currentIndex + 1 }} of {{ totalQuestions }}
          </span>
        </div>

        <h1 class="font-serif text-3xl sm:text-[38px] italic text-center text-[#121212] mb-10">
          {{ currentQuestion.prompt }}
        </h1>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">
          <img
            :src="currentQuestion.image"
            :alt="currentQuestion.prompt"
            class="w-full h-[280px] sm:h-[506px] object-cover rounded-3xl"
          />

          <div class="space-y-3 sm:space-y-4">
            <button
              v-for="option in currentQuestion.options"
              :key="option.id"
              type="button"
              class="relative w-full flex items-center gap-4 rounded-2xl border bg-white px-4 h-[100px] text-left transition-colors overflow-hidden"
              :class="
                selected === option.id
                  ? 'border-primary ring-2 ring-primary/20'
                  : 'border-[#e5e7eb] hover:border-primary/40'
              "
              @click="selected = option.id"
            >
              <span
                class="flex size-[54px] shrink-0 items-center justify-center rounded-full border-[1.5px] border-[#f4f4f4] text-xl"
              >
                {{ option.id }}
              </span>
              <span class="text-base font-medium text-black">{{ option.label }}</span>
            </button>
          </div>
        </div>
      </div>
    </div>

    <footer class="fixed bottom-0 left-0 right-0 h-[106px] bg-white border-t border-[#e5e7eb] flex items-center justify-end gap-4 px-6 lg:px-10">
      <button
        type="button"
        class="flex h-14 w-[200px] items-center justify-center gap-2 rounded-full border border-[#e5e7eb] text-lg hover:bg-gray-50 disabled:opacity-40"
        :disabled="currentIndex === 0"
        @click="goBack"
      >
        <ArrowRightIcon icon-class="w-5 h-5 rotate-180" />
        Back
      </button>
      <button
        type="button"
        class="flex h-14 w-[200px] items-center justify-center gap-2 rounded-full bg-primary text-lg text-white hover:bg-primary-dark disabled:opacity-40"
        :disabled="!selected"
        @click="goNext"
      >
        {{ isLast ? 'Finish' : 'Next' }}
        <ArrowRightIcon icon-class="w-5 h-5 text-white" />
      </button>
    </footer>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import ArrowRightIcon from '@/components/icons/ArrowRightIcon.vue'
import { getAssessment } from '@/data/assessmentConfig.js'
import { assessmentQuestions } from '@/data/assessmentQuestions.js'
import { useAssessments } from '@/composables/useAssessments.js'
import { siteAssets } from '@/data/siteAssets.js'

const route = useRoute()
const router = useRouter()
const { completeAssessment } = useAssessments()

const assessmentId = computed(() => route.meta.assessmentId)
const config = computed(() => getAssessment(assessmentId.value))
const questions = computed(() => assessmentQuestions[assessmentId.value] ?? [])

const currentIndex = ref(0)
const selected = ref('')
const allAnswers = ref([])

const totalQuestions = computed(() => questions.value.length)
const currentQuestion = computed(() => questions.value[currentIndex.value] ?? { prompt: '', image: '', options: [] })
const isLast = computed(() => currentIndex.value === totalQuestions.value - 1)
const progressPercent = computed(() =>
  totalQuestions.value ? ((currentIndex.value + 1) / totalQuestions.value) * 100 : 0,
)

function goBack() {
  if (currentIndex.value === 0) return
  currentIndex.value -= 1
  selected.value = allAnswers.value[currentIndex.value] || ''
}

function goNext() {
  if (!selected.value) return
  allAnswers.value[currentIndex.value] = selected.value

  if (isLast.value) {
    completeAssessment(assessmentId.value, [...allAnswers.value])
    router.push(config.value.portalPath)
    return
  }

  currentIndex.value += 1
  selected.value = allAnswers.value[currentIndex.value] || ''
}
</script>
