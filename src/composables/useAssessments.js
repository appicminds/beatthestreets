import { computed, ref, watch } from 'vue'

const STORAGE_KEY = 'bts-assessments'

const defaultState = {
  learningStyle: { completed: false, answers: [] },
  careers: { completed: false, answers: [] },
  health: { completed: false, answers: [] },
  bigFive: { completed: false, answers: [] },
}

function loadState() {
  try {
    const raw = localStorage.getItem(STORAGE_KEY)
    if (raw) return { ...defaultState, ...JSON.parse(raw) }
  } catch {
    /* ignore */
  }
  return structuredClone(defaultState)
}

const state = ref(loadState())

watch(state, (next) => {
  localStorage.setItem(STORAGE_KEY, JSON.stringify(next))
}, { deep: true })

const keyMap = {
  'learning-style': 'learningStyle',
  careers: 'careers',
  health: 'health',
  'big-five': 'bigFive',
}

export function useAssessments() {
  const learningStyleComplete = computed(() => state.value.learningStyle.completed)
  const careersComplete = computed(() => state.value.careers.completed)
  const healthComplete = computed(() => state.value.health.completed)
  const bigFiveComplete = computed(() => state.value.bigFive.completed)

  function isComplete(assessmentId) {
    const key = keyMap[assessmentId]
    return key ? state.value[key].completed : false
  }

  function completeAssessment(assessmentId, answers = []) {
    const key = keyMap[assessmentId]
    if (!key) return
    state.value[key] = { completed: true, answers }
  }

  function resetAssessment(assessmentId) {
    const key = keyMap[assessmentId]
    if (!key) return
    state.value[key] = { completed: false, answers: [] }
  }

  function completeLearningStyle(answers = []) {
    completeAssessment('learning-style', answers)
  }

  function resetLearningStyle() {
    resetAssessment('learning-style')
  }

  function completeCareers(answers = []) {
    completeAssessment('careers', answers)
  }

  function completeHealth(answers = []) {
    completeAssessment('health', answers)
  }

  function completeBigFive(answers = []) {
    completeAssessment('big-five', answers)
  }

  function resetAll() {
    state.value = structuredClone(defaultState)
  }

  return {
    state,
    learningStyleComplete,
    careersComplete,
    healthComplete,
    bigFiveComplete,
    isComplete,
    completeAssessment,
    resetAssessment,
    completeLearningStyle,
    resetLearningStyle,
    completeCareers,
    completeHealth,
    completeBigFive,
    resetAll,
  }
}
