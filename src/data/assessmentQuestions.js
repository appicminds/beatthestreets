const defaultOptions = [
  { id: 'A', label: 'Always' },
  { id: 'B', label: 'Often' },
  { id: 'C', label: 'Sometimes' },
  { id: 'D', label: 'Never' },
]

function makeQuestions(items) {
  return items.map((item, index) => ({
    id: index + 1,
    ...item,
    options: item.options ?? defaultOptions,
  }))
}

export const assessmentQuestions = {
  'learning-style': makeQuestions([
    {
      prompt: 'Do You Keep a Journal?',
      image: '/images/assessments/learning-quiz-1.jpg',
    },
    {
      prompt: 'How often do you create stories based on images or scenes you see?',
      image: '/images/assessments/learning-quiz-2.jpg',
    },
  ]),
  careers: makeQuestions([
    {
      prompt: 'Do you enjoy planning projects before starting them?',
      image: '/images/assessments/learning-quiz-1.jpg',
    },
    {
      prompt: 'How comfortable are you leading a team discussion?',
      image: '/images/assessments/learning-quiz-2.jpg',
    },
  ]),
  health: makeQuestions([
    {
      prompt: 'How often do you feel well-rested when you wake up?',
      image: '/images/assessments/learning-quiz-1.jpg',
    },
    {
      prompt: 'How supported do you feel by people around you?',
      image: '/images/assessments/learning-quiz-2.jpg',
    },
  ]),
  'big-five': makeQuestions([
    {
      prompt: 'Do you enjoy trying new approaches to solve problems?',
      image: '/images/assessments/learning-quiz-1.jpg',
    },
    {
      prompt: 'How often do you feel energized when working with others?',
      image: '/images/assessments/learning-quiz-2.jpg',
    },
  ]),
}
