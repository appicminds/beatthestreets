export const assessmentIds = ['learning-style', 'careers', 'health', 'big-five']

export const assessments = {
  'learning-style': {
    id: 'learning-style',
    label: 'Learning Style',
    portalPath: '/portal/learning-style',
    quizPath: '/portal/learning-style/quiz',
    resultsTitle: 'Learning Style Results',
    resultsSubtitle: 'Assessment completed — your personalized learning profile',
    empty: {
      title: 'Discover Your Learning Style',
      description:
        'Answer a few questions to uncover how you learn best and receive a personalized profile.',
      cta: 'Start Learning Style Assessment',
    },
  },
  careers: {
    id: 'careers',
    label: 'Careers',
    portalPath: '/portal/careers',
    quizPath: '/portal/careers/quiz',
    matchesPath: '/portal/careers/matches',
    resultsTitle: 'Career Assessment',
    resultsSubtitle:
      'Career assessment completed, check your personalised career profile and recommendations.',
    empty: {
      title: 'Discover Your Ideal Career Path',
      description:
        'Answer a few questions to uncover your strengths and explore careers that fit you best.',
      cta: 'Start Career Assessment',
    },
  },
  health: {
    id: 'health',
    label: 'Health',
    portalPath: '/portal/health',
    quizPath: '/portal/health/quiz',
    resultsTitle: 'Your Wellness Results',
    resultsSubtitle: 'Assessment completed, your personal wellness snapshot.',
    empty: {
      title: 'Wellness Assessment',
      description:
        'Complete a short wellness check-in to receive your personal health snapshot and recommendations.',
      cta: 'Start Wellness Assessment',
    },
  },
  'big-five': {
    id: 'big-five',
    label: 'Big Five',
    portalPath: '/portal/big-five',
    quizPath: '/portal/big-five/quiz',
    resultsTitle: 'Big Five Assessment Results',
    resultsSubtitle:
      'Big Five Assessment completed, check your personalized recommendations.',
    empty: {
      title: 'Big Five Assessment',
      description:
        'Answer a few questions to uncover your personality traits and personalized recommendations.',
      cta: 'Start Big Five Assessment',
    },
  },
}

export function getAssessment(id) {
  return assessments[id] ?? null
}
