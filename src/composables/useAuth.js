import { computed, ref, watch } from 'vue'
import { siteAssets } from '@/data/siteAssets.js'

const STORAGE_KEY = 'bts-auth'

const defaultUser = {
  firstName: 'Alex',
  lastName: 'Williams',
  email: 'alex@mail.com',
  avatar: siteAssets.portal.defaultAvatar,
  program: 'Life Skills',
  dateOfBirth: '1995-04-11',
  bio: '',
}

function loadUser() {
  try {
    const raw = localStorage.getItem(STORAGE_KEY)
    if (raw) {
      const parsed = JSON.parse(raw)
      if (parsed?.email) return { ...defaultUser, ...parsed }
    }
  } catch {
    /* ignore */
  }
  return null
}

const user = ref(loadUser())

watch(
  user,
  (next) => {
    if (next) {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(next))
    } else {
      localStorage.removeItem(STORAGE_KEY)
    }
  },
  { deep: true },
)

export function useAuth() {
  const isAuthenticated = computed(() => Boolean(user.value))

  const displayName = computed(() => {
    if (!user.value) return ''
    return `${user.value.firstName} ${user.value.lastName}`.trim()
  })

  function login(payload = {}) {
    user.value = {
      ...defaultUser,
      ...payload,
      email: payload.email || defaultUser.email,
      firstName: payload.firstName || defaultUser.firstName,
      lastName: payload.lastName || defaultUser.lastName,
    }
  }

  function logout() {
    user.value = null
  }

  function updateProfile(updates) {
    if (!user.value) return
    user.value = { ...user.value, ...updates }
  }

  return {
    user,
    isAuthenticated,
    displayName,
    login,
    logout,
    updateProfile,
  }
}
