export const learningStyleResults = {
  tag: 'Your Personality Blend',
  headline: 'Verbal | Physical',
  description:
    'You learn well using your words and your physical nature. You prefer that information is presented to you in words, either written or spoken, or in a hands-on project in which you can participate. You are an avid reader and writer, and are great at performing experiments and concrete tasks.',
  topStyles: [
    { name: 'Verbal', percent: 82, color: '#1b99e8' },
    { name: 'Physical/Hands-On', percent: 68, color: '#10b981' },
    { name: 'Visual', percent: 57, color: '#8b5cf6' },
  ],
  breakdown: [
    { name: 'Verbal', score: 82, color: '#1b99e8' },
    { name: 'Physical', score: 68, color: '#10b981' },
    { name: 'Visual', score: 57, color: '#8b5cf6' },
    { name: 'Logical', score: 45, color: '#f59e0b' },
    { name: 'Social', score: 38, color: '#ec4899' },
    { name: 'Solitary', score: 32, color: '#6366f1' },
    { name: 'Aural', score: 28, color: '#14b8a6' },
    { name: 'Naturalistic', score: 22, color: '#84cc16' },
  ],
  traits: [
    { name: 'Meticulous', percent: 92 },
    { name: 'Detail-Oriented', percent: 84 },
    { name: 'Curious', percent: 78 },
  ],
}

export const careerResults = {
  tag: 'Your Personality Blend',
  headline: 'Creative Strategist',
  subheadline: 'Planner | Inventor',
  description:
    'You combine structured planning with inventive thinking. You excel at mapping out goals while generating fresh ideas, making you well suited for roles that blend strategy and creativity.',
  breakdown: [
    { name: 'Planner', score: 82, color: '#ffcd00' },
    { name: 'Inventor', score: 68, color: '#14b8a6' },
    { name: 'Naturalist', score: 67, color: '#22c55e' },
    { name: 'Analyzer', score: 54, color: '#1b99e8' },
    { name: 'Action-Taker', score: 51, color: '#f97316' },
    { name: 'Mentor', score: 39, color: '#ec4899' },
    { name: 'Visionary', score: 34, color: '#8b5cf6' },
  ],
  traits: [
    { name: 'Meticulous', percent: 92 },
    { name: 'Perfectionistic', percent: 91 },
    { name: 'Detail-Oriented', percent: 84 },
    { name: 'Decisive', percent: 83 },
  ],
  complements:
    'You work well with analytical thinkers and collaborative mentors who appreciate structured creativity.',
  conflicts:
    'Highly unstructured environments or roles with little autonomy may feel frustrating over time.',
  environments: [
    'Fast-paced teams with clear goals',
    'Roles requiring detailed planning',
    'Creative problem-solving settings',
    'Collaborative workshops and reviews',
  ],
}

export const careerMatches = [
  {
    title: 'UX Designer',
    description: 'Design user-friendly digital experiences by combining creativity and logical thinking.',
    match: 89,
    educationLevel: 3,
    image: '/images/careers/ux-designer.jpg',
  },
  {
    title: 'Product Manager',
    description: 'Lead product vision and strategy, bridging teams and turning ideas into impactful solutions.',
    match: 89,
    educationLevel: 4,
    image: '/images/careers/product-manager.jpg',
  },
  {
    title: 'Marketing Strategist',
    description: 'Craft data-driven campaigns and creative messaging that connect brands with audiences.',
    match: 89,
    educationLevel: 4,
    image: '/images/careers/marketing-strategist.jpg',
  },
  {
    title: 'Media and Communication',
    description: 'All media and communication workers not listed separately.',
    match: 89,
    educationLevel: 3,
    image: '/images/careers/media-communication.jpg',
  },
  {
    title: 'Sewers, Hand',
    description: 'Sew, join, reinforce, or finish, usually with needle and thread, a variety of manufactured items.',
    match: 89,
    educationLevel: 2,
    image: '/images/careers/sewers-hand.jpg',
  },
  {
    title: 'Bakers',
    description: 'Mix and bake ingredients to produce breads, rolls, cookies, cakes, pies, pastries, or other baked goods.',
    match: 89,
    educationLevel: 3,
    image: '/images/careers/bakers.jpg',
  },
  {
    title: 'Landscaping and Groundskeeping Workers',
    description: 'Landscape or maintain grounds of property using hand or power tools or equipment.',
    match: 89,
    educationLevel: 2,
    image: '/images/careers/landscaping.jpg',
  },
  {
    title: 'Credit Checkers',
    description: 'Investigate history and credit standing of individuals or business establishments applying for credit.',
    match: 89,
    educationLevel: 3,
    image: '/images/careers/credit-checkers.jpg',
  },
  {
    title: 'Electrical and Electronics Drafters',
    description: 'Prepare wiring diagrams, circuit board assembly diagrams, and layout drawings used for manufacturing.',
    match: 89,
    educationLevel: 4,
    image: '/images/careers/electrical-drafters.jpg',
  },
  {
    title: 'Technical Writers',
    description: 'Write technical materials, such as equipment manuals, appendices, or operating and maintenance instructions.',
    match: 89,
    educationLevel: 4,
    image: '/images/careers/technical-writers.jpg',
  },
]

export const healthResults = {
  tag: 'Your Personality Blend',
  headline: "You're Stable",
  description:
    "You're on solid ground. A few workshops could help you grow even more.",
  status: 'Overall status: Stable',
  overallScore: 3.7,
  maxScore: 5,
  breakdown: [
    { name: 'Emotional Well-Being', score: 3.8, color: '#ef4444' },
    { name: 'Stress & Anxiety', score: 3.8, color: '#f97316' },
    { name: 'Self-Worth & Motivation', score: 3.8, color: '#14b8a6' },
    { name: 'Resilience & Coping', score: 3.6, color: '#22c55e' },
    { name: 'Social Support', score: 3.5, color: '#8b5cf6' },
  ],
  traits: [
    { name: 'Emotional Well-Being', subtitle: 'Emotional Health Score', percent: 92, color: '#ef4444' },
    { name: 'Stress & Anxiety', subtitle: 'Stress Management Score', percent: 91, color: '#f97316' },
    { name: 'Self-Worth & Motivation', subtitle: 'Confidence Score', percent: 91, color: '#14b8a6' },
    { name: 'Resilience & Coping Skills', subtitle: 'Resilience Score', percent: 84, color: '#22c55e' },
    { name: 'Social Support & Belonging', subtitle: 'Support Network Score', percent: 83, color: '#8b5cf6' },
  ],
  checkIn: [
    { name: 'Emotional Well-Being', previous: 3.2, current: 3.8, change: 0.6 },
    { name: 'Stress & Anxiety', previous: 2.8, current: 3.8, change: 1.0 },
    { name: 'Resilience & Coping Skills', previous: 3.0, current: 3.6, change: 0.6 },
    { name: 'Social Support & Belonging', previous: 3.1, current: 3.5, change: 0.4 },
    { name: 'Self-Worth & Motivation', previous: 3.0, current: 3.8, change: 0.8 },
  ],
  improvementNote: "You've improved your Stress Management Score by +1.0 since your last assessment.",
}

export const bigFiveResults = {
  tag: 'Your Big Five Personality Is',
  headline: 'Presenter',
  description:
    'Achievement is important to you. You have unlimited energy to burn. You dream and deliver work. You tend to be disappointed when things do not go well, as you are enthusiastic and eager to strive.',
  tips: {
    tools: [
      'Are able to try new things despite hesitation',
      'Can take others\' perspective',
      'Enjoy meeting new people',
    ],
    growth: [
      'Can be taken for granted because you complete tasks without objections',
      'Have trouble winding down after long meetings',
      'May overlook details when moving quickly',
    ],
    strengths: [
      'De-emphasizes competition among colleagues',
      'Encourages peer support in pursuit of goals',
      'Brings energy and optimism to teams',
    ],
  },
  breakdown: [
    { name: 'Openness', label: 'Solving Problems', level: 'High', percent: 85, color: '#22c55e' },
    { name: 'Conscientiousness', label: 'Delivering Results', level: 'Medium', percent: 62, color: '#ffcd00' },
    { name: 'Extraversion', label: 'Engaging with People', level: 'Medium', percent: 58, color: '#ffcd00' },
    { name: 'Agreeableness', label: 'Influencing People', level: 'Medium', percent: 55, color: '#ffcd00' },
    { name: 'Emotional Stability', label: 'Managing Pressure', level: 'Low', percent: 38, color: '#f97316' },
  ],
  dimensions: [
    {
      id: 'openness',
      title: 'Solving Problems | Openness',
      summary: 'WHAT DOES MY MEDIUM OPENNESS MEAN FOR ME?',
      body: 'You balance curiosity with practicality. You are open to new ideas when they are grounded in experience and clear outcomes.',
      traits: ['Tends to be cautious', 'Brings experience to strategy', 'Flexible problem solver', 'Values proven methods'],
    },
    {
      id: 'conscientiousness',
      title: 'Delivering Results | Conscientiousness',
      summary: 'WHAT DOES MY MEDIUM CONSCIENTIOUSNESS MEAN FOR ME?',
      body: 'You are reliable and organized when priorities are clear, and you adapt when plans need to shift.',
      traits: ['Goal-oriented', 'Plans ahead', 'Follows through'],
    },
    {
      id: 'extraversion',
      title: 'Engaging with People | Extraversion',
      summary: 'WHAT DOES MY MEDIUM EXTRAVERSION MEAN FOR ME?',
      body: 'You engage confidently in groups while also valuing time to reflect independently.',
      traits: ['Interactive', 'Enthusiastic', 'Collaborative'],
    },
    {
      id: 'agreeableness',
      title: 'Influencing People | Agreeableness',
      summary: 'WHAT DOES MY MEDIUM AGREEABLENESS MEAN FOR ME?',
      body: 'You cooperate well with others while still advocating for your perspective when it matters.',
      traits: ['Compassionate', 'Forgiving', 'Supportive'],
    },
    {
      id: 'stability',
      title: 'Managing Pressure | Emotional Stability',
      summary: 'WHAT DOES MY LOW EMOTIONAL STABILITY MEAN FOR ME?',
      body: 'You may feel stress intensely during high-pressure periods. Building routines and support systems can help.',
      traits: ['Sensitive to pressure', 'Benefits from breaks', 'Responds to encouragement'],
    },
  ],
  traits: [
    { name: 'Orderliness', percent: 92 },
    { name: 'Compassionate', percent: 91 },
    { name: 'Forgiving', percent: 87 },
    { name: 'Interactive', percent: 84 },
    { name: 'Enthusiastic', percent: 83 },
  ],
}
