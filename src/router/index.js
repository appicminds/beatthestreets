import { createRouter, createWebHistory } from 'vue-router'
import { useAuth } from '@/composables/useAuth.js'
import { useAssessments } from '@/composables/useAssessments.js'
import { useCart } from '@/composables/useCart.js'

const quizRoute = (assessmentId, name) => ({
  path: `/portal/${assessmentId}/quiz`,
  name,
  component: () => import('@/views/portal/AssessmentQuizView.vue'),
  meta: { requiresAuth: true, hideSiteChrome: true, assessmentId },
})

const routes = [
  {
    path: '/',
    name: 'Home',
    component: () => import('@/views/HomeView.vue'),
  },
  {
    path: '/jobs',
    name: 'Jobs',
    component: () => import('@/views/JobsView.vue'),
  },
  {
    path: '/programs/educational',
    name: 'EducationalProgram',
    component: () => import('@/views/programs/EducationalProgramView.vue'),
  },
  {
    path: '/programs/vocational',
    name: 'VocationalProgram',
    component: () => import('@/views/programs/VocationalProgramView.vue'),
  },
  {
    path: '/programs/life-skills',
    name: 'LifeSkillsProgram',
    component: () => import('@/views/programs/LifeSkillsProgramView.vue'),
  },
  {
    path: '/events',
    name: 'Events',
    component: () => import('@/views/EventsView.vue'),
  },
  {
    path: '/about',
    name: 'About',
    component: () => import('@/views/AboutView.vue'),
  },
  {
    path: '/login',
    name: 'Login',
    component: () => import('@/views/LoginView.vue'),
    meta: { guestOnly: true },
  },
  {
    path: '/signup',
    name: 'Signup',
    component: () => import('@/views/SignupView.vue'),
    meta: { guestOnly: true },
  },
  {
    path: '/donate',
    name: 'Donate',
    component: () => import('@/views/DonationRedirectView.vue'),
  },
  {
    path: '/cart',
    name: 'Cart',
    component: () => import('@/views/CartView.vue'),
  },
  {
    path: '/checkout',
    name: 'Checkout',
    component: () => import('@/views/CheckoutView.vue'),
  },
  quizRoute('learning-style', 'LearningStyleQuiz'),
  quizRoute('careers', 'CareersQuiz'),
  quizRoute('health', 'HealthQuiz'),
  quizRoute('big-five', 'BigFiveQuiz'),
  {
    path: '/portal',
    component: () => import('@/layouts/PortalLayout.vue'),
    meta: { requiresAuth: true, hideSiteChrome: true },
    children: [
      { path: '', redirect: '/portal/learning-style' },
      {
        path: 'learning-style',
        name: 'PortalLearningStyle',
        component: () => import('@/views/portal/PortalLearningStyleView.vue'),
      },
      {
        path: 'careers',
        name: 'PortalCareers',
        component: () => import('@/views/portal/PortalCareersView.vue'),
      },
      {
        path: 'careers/matches',
        name: 'PortalCareerMatches',
        component: () => import('@/views/portal/PortalCareerMatchesView.vue'),
        meta: { requiresCareersComplete: true },
      },
      {
        path: 'health',
        name: 'PortalHealth',
        component: () => import('@/views/portal/PortalHealthView.vue'),
      },
      {
        path: 'big-five',
        name: 'PortalBigFive',
        component: () => import('@/views/portal/PortalBigFiveView.vue'),
      },
    ],
  },
  {
    path: '/admin',
    name: 'AdminDashboard',
    component: () => import('@/views/admin/AdminDashboardView.vue'),
    meta: { requiresAuth: true, hideSiteChrome: true },
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior() {
    return { top: 0 }
  },
})

router.beforeEach((to) => {
  const { isAuthenticated } = useAuth()
  const { careersComplete } = useAssessments()

  if (to.meta.requiresAuth && !isAuthenticated.value) {
    return { name: 'Login', query: { redirect: to.fullPath } }
  }

  if (to.meta.guestOnly && isAuthenticated.value) {
    return { path: '/portal/learning-style' }
  }

  if (to.meta.requiresCareersComplete && !careersComplete.value) {
    return { path: '/portal/careers' }
  }

  if (to.name === 'Checkout') {
    const { isEmpty } = useCart()
    if (isEmpty.value) {
      return { name: 'Cart' }
    }
  }

  return true
})

export default router
