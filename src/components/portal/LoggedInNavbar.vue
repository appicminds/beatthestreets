<template>
  <header class="sticky top-0 z-50 bg-white border-b border-[#e7e7e7] h-[88px]">
    <div class="relative mx-auto flex h-full max-w-[1440px] items-center justify-between px-6 lg:px-[30px]">
      <RouterLink to="/portal/learning-style" class="shrink-0">
        <img
          :src="logoSrc"
          alt="Beat the Streets, Inc."
          class="h-[59px] w-auto max-w-[220px] object-contain"
        />
      </RouterLink>

      <div class="flex items-center gap-4">
        <button
          type="button"
          class="relative flex size-[38px] items-center justify-center rounded-full border border-[#efefef] bg-white hover:bg-gray-50 transition-colors"
          aria-label="Notifications"
        >
          <svg class="size-5 text-[#525866]" viewBox="0 0 20 20" fill="none" aria-hidden="true">
            <path
              d="M10 2.5a4.5 4.5 0 0 0-4.5 4.5v2.09l-.98 1.96a1 1 0 0 0 .9 1.45h9.16a1 1 0 0 0 .9-1.45l-.98-1.96V7a4.5 4.5 0 0 0-4.5-4.5Z"
              stroke="currentColor"
              stroke-width="1.25"
              stroke-linejoin="round"
            />
            <path d="M8.25 15.5a1.75 1.75 0 0 0 3.5 0" stroke="currentColor" stroke-width="1.25" />
          </svg>
          <span class="absolute right-[11px] top-[11px] size-1 rounded-full bg-red-500" />
        </button>

        <span class="hidden sm:block h-8 w-px bg-[#efefef]" aria-hidden="true" />

        <div ref="menuRef" class="relative">
          <button
            type="button"
            class="flex items-center gap-2 rounded-lg py-1 pl-1 pr-2 hover:bg-gray-50 transition-colors"
            :aria-expanded="menuOpen"
            @click="menuOpen = !menuOpen"
          >
            <img
              :src="user?.avatar || siteAssets.portal.defaultAvatar"
              :alt="`${displayName} profile photo`"
              class="size-9 rounded-full object-cover bg-[#1e1e1f]"
            />
            <div class="hidden sm:block text-left">
              <p class="text-sm font-medium text-[#0a0d14] leading-5">{{ displayName }}</p>
              <p class="text-xs text-[#525866] leading-4">{{ user?.email }}</p>
            </div>
          </button>

          <div
            v-show="menuOpen"
            class="absolute right-0 top-full mt-2 w-[155px] rounded-xl border border-[#e5e7eb] bg-white py-2 shadow-lg"
          >
            <button
              type="button"
              class="w-full px-4 py-2 text-left text-sm text-[#121212] hover:bg-gray-50"
              @click="openSettings"
            >
              Profile Settings
            </button>
            <button
              type="button"
              class="w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-gray-50"
              @click="handleLogout"
            >
              Log out
            </button>
          </div>
        </div>
      </div>
    </div>
  </header>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuth } from '@/composables/useAuth.js'
import { siteAssets } from '@/data/siteAssets.js'

const logoSrc = siteAssets.logo

const router = useRouter()
const { user, displayName, logout } = useAuth()

const menuOpen = ref(false)
const menuRef = ref(null)

const emit = defineEmits(['open-settings'])

function openSettings() {
  menuOpen.value = false
  emit('open-settings')
}

function handleLogout() {
  menuOpen.value = false
  logout()
  router.push('/login')
}

function onClickOutside(event) {
  if (menuRef.value && !menuRef.value.contains(event.target)) {
    menuOpen.value = false
  }
}

onMounted(() => document.addEventListener('click', onClickOutside))
onUnmounted(() => document.removeEventListener('click', onClickOutside))
</script>
