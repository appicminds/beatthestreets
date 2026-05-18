<template>
  <AssessmentEmptyState
    v-if="!complete"
    :title="config.empty.title"
    :description="config.empty.description"
    :cta="config.empty.cta"
    :cta-to="config.quizPath"
  />
  <component v-else :is="resultsComponent" @retake="onRetake" />
</template>

<script setup>
import { computed } from 'vue'
import { useRouter } from 'vue-router'
import AssessmentEmptyState from '@/components/portal/AssessmentEmptyState.vue'
import LearningStyleResults from '@/components/portal/LearningStyleResults.vue'
import CareerAssessmentResults from '@/components/portal/CareerAssessmentResults.vue'
import HealthResults from '@/components/portal/HealthResults.vue'
import BigFiveResults from '@/components/portal/BigFiveResults.vue'
import { getAssessment } from '@/data/assessmentConfig.js'
import { useAssessments } from '@/composables/useAssessments.js'

const props = defineProps({
  assessmentId: { type: String, required: true },
})

const router = useRouter()
const { isComplete, resetAssessment } = useAssessments()

const config = computed(() => getAssessment(props.assessmentId))
const complete = computed(() => isComplete(props.assessmentId))

const resultsMap = {
  'learning-style': LearningStyleResults,
  careers: CareerAssessmentResults,
  health: HealthResults,
  'big-five': BigFiveResults,
}

const resultsComponent = computed(() => resultsMap[props.assessmentId])

function onRetake() {
  resetAssessment(props.assessmentId)
  router.push(config.value.quizPath)
}
</script>
