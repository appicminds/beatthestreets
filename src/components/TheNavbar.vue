<template>
  <header
    class="bg-white h-[100px] sticky top-0 z-50 border-b border-gray-100 overflow-visible"
  >
    <div class="relative h-full w-full max-w-[1440px] mx-auto">
      <!-- Mobile bar -->
      <div class="lg:hidden flex h-full items-center justify-between px-4">
        <RouterLink to="/" class="flex items-center shrink-0 min-w-0 max-w-[70%]">
          <img
            :src="logoSrc"
            alt="Beat the Streets, Inc."
            class="h-11 w-auto max-h-[52px] object-contain object-left"
          />
        </RouterLink>
        <button
          type="button"
          class="p-2 text-gray-600 shrink-0"
          aria-label="Toggle menu"
          @click="mobileOpen = !mobileOpen"
        >
          <svg v-if="!mobileOpen" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
          <svg v-else class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <!-- Desktop — Figma TopMenu -->
      <div class="hidden lg:block relative h-full w-full">
        <RouterLink
          to="/"
          class="absolute left-[30px] top-1/2 -translate-y-1/2 z-20 block max-w-[min(367px,38vw)]"
        >
          <img
            :src="logoSrc"
            alt="Beat the Streets, Inc."
            class="h-[57px] w-auto object-contain object-left"
          />
        </RouterLink>

        <nav
          class="absolute left-[calc(50%+58.5px)] top-0 h-full -translate-x-1/2 z-10 flex items-center gap-2 pointer-events-auto"
          aria-label="Main"
        >
          <RouterLink to="/jobs" class="nav-pill" active-class="!bg-[rgba(0,0,0,0.06)]">
            Jobs
          </RouterLink>

          <div
            ref="programsMenuRef"
            class="relative h-full flex items-stretch"
            @mouseenter="openProgramsMenu"
            @mouseleave="closeProgramsMenu"
          >
            <button
              type="button"
              class="nav-pill nav-pill-programs cursor-pointer"
              :class="{ '!bg-[rgba(0,0,0,0.06)]': programsOpen || isOnProgramPage }"
              :aria-expanded="programsOpen"
              aria-haspopup="menu"
              @click="toggleProgramsMenu"
            >
              <span>Programs</span>
              <span class="flex size-6 shrink-0 items-center justify-center overflow-hidden pointer-events-none">
                <img
                  :src="programsChevronSrc"
                  alt=""
                  class="size-2 object-contain scale-y-[-1] transition-transform duration-200"
                  :class="programsOpen ? 'rotate-180' : ''"
                />
              </span>
            </button>

            <Transition name="programs-dropdown">
              <div
                v-show="programsOpen"
                role="menu"
                class="programs-dropdown-panel absolute top-full left-0 z-[60] mt-0 min-w-[280px]"
                @mouseenter="openProgramsMenu"
                @mouseleave="closeProgramsMenu"
              >
                <RouterLink
                  v-for="(item, index) in programNavLinks"
                  :key="item.to"
                  :to="item.to"
                  role="menuitem"
                  class="programs-dropdown-item"
                  :class="[
                    { 'programs-dropdown-item--active': route.name === item.routeName },
                    { 'border-b border-dotted border-primary/35': index < programNavLinks.length - 1 },
                  ]"
                  @click="closeProgramsMenuImmediate"
                >
                  {{ item.label }}
                </RouterLink>
              </div>
            </Transition>
          </div>

          <RouterLink to="/events" class="nav-pill" active-class="!bg-[rgba(0,0,0,0.06)]">
            Events
          </RouterLink>
          <RouterLink to="/about" class="nav-pill nav-pill-asymmetric" active-class="!bg-[rgba(0,0,0,0.06)]">
            About
          </RouterLink>
          <RouterLink to="/#contact" class="nav-pill" active-class="!bg-[rgba(0,0,0,0.06)]">
            Contact
          </RouterLink>
        </nav>

        <div
          class="absolute right-[30px] top-1/2 -translate-y-1/2 z-20 flex items-center gap-[10px]"
        >
          <RouterLink
            :to="isAuthenticated ? '/portal/learning-style' : '/login'"
            class="inline-flex h-12 items-center justify-center rounded-full px-8 text-[18px] font-onest font-normal text-black tracking-tight hover:bg-gray-100/90 transition-colors"
          >
            {{ isAuthenticated ? 'My Portal' : 'Log in' }}
          </RouterLink>
          <RouterLink
            to="/cart"
            class="relative inline-flex h-12 items-center justify-center gap-2 rounded-full bg-primary px-8 text-[18px] font-onest font-normal text-white tracking-tight hover:bg-primary-dark transition-colors"
            :aria-label="cartCount > 0 ? `Cart, ${cartCount} items` : 'Cart, empty'"
          >
            Cart
            <span
              v-if="cartCount > 0"
              class="inline-flex min-h-[22px] min-w-[22px] items-center justify-center rounded-full bg-figma-yellow px-1.5 text-sm font-semibold leading-none text-gray-900"
            >
              {{ cartCount }}
            </span>
          </RouterLink>
        </div>
      </div>
    </div>

    <!-- Mobile menu -->
    <Transition name="mobile-menu">
      <div
        v-show="mobileOpen"
        class="lg:hidden absolute top-[100px] left-0 right-0 bg-white shadow-lg border-t border-gray-100 z-40 max-h-[calc(100vh-100px)] overflow-y-auto"
      >
        <nav class="flex flex-col px-4 py-4 gap-1">
          <RouterLink
            to="/jobs"
            class="nav-link py-3 px-2 border-b border-gray-100"
            @click="closeMobileMenu"
          >
            Jobs
          </RouterLink>

          <div class="border-b border-gray-100">
            <button
              type="button"
              class="nav-link w-full flex items-center justify-between py-3 px-2 text-left"
              :aria-expanded="mobileProgramsOpen"
              @click="mobileProgramsOpen = !mobileProgramsOpen"
            >
              <span>Programs</span>
              <img
                :src="programsChevronSrc"
                alt=""
                class="size-2 object-contain scale-y-[-1] transition-transform duration-200"
                :class="mobileProgramsOpen ? 'rotate-180' : ''"
              />
            </button>
            <div v-show="mobileProgramsOpen" class="programs-dropdown-panel mx-2 mb-3 overflow-hidden">
              <RouterLink
                v-for="(item, index) in programNavLinks"
                :key="item.to"
                :to="item.to"
                class="programs-dropdown-item text-sm"
                :class="[
                  { 'programs-dropdown-item--active': route.name === item.routeName },
                  { 'border-b border-dotted border-primary/35': index < programNavLinks.length - 1 },
                ]"
                @click="closeMobileMenu"
              >
                {{ item.label }}
              </RouterLink>
            </div>
          </div>

          <RouterLink
            to="/events"
            class="nav-link py-3 px-2 border-b border-gray-100"
            @click="closeMobileMenu"
          >
            Events
          </RouterLink>
          <RouterLink
            to="/about"
            class="nav-link py-3 px-2 border-b border-gray-100"
            @click="closeMobileMenu"
          >
            About
          </RouterLink>
          <RouterLink
            to="/#contact"
            class="nav-link py-3 px-2 border-b border-gray-100"
            @click="closeMobileMenu"
          >
            Contact
          </RouterLink>
          <div class="flex gap-3 pt-3 px-2">
            <RouterLink
              :to="isAuthenticated ? '/portal/learning-style' : '/login'"
              class="flex-1 text-center border border-primary text-primary font-onest py-2 rounded-full text-sm"
              @click="closeMobileMenu"
            >
              {{ isAuthenticated ? 'My Portal' : 'Log in' }}
            </RouterLink>
            <RouterLink
              to="/cart"
              class="flex-1 inline-flex items-center justify-center gap-1.5 bg-primary text-white font-onest py-2 rounded-full text-sm"
              @click="closeMobileMenu"
            >
              Cart
              <span
                v-if="cartCount > 0"
                class="inline-flex min-h-[20px] min-w-[20px] items-center justify-center rounded-full bg-figma-yellow px-1 text-xs font-semibold text-gray-900"
              >
                {{ cartCount }}
              </span>
            </RouterLink>
          </div>
        </nav>
      </div>
    </Transition>
  </header>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useRoute } from 'vue-router'
import { programNavLinks } from '@/data/programNavLinks.js'
import { useCart } from '@/composables/useCart.js'
import { useAuth } from '@/composables/useAuth.js'
import { siteAssets } from '@/data/siteAssets.js'

const logoSrc = siteAssets.logo
const programsChevronSrc = siteAssets.programsChevron

const route = useRoute()
const programsOpen = ref(false)
const mobileOpen = ref(false)
const mobileProgramsOpen = ref(false)
const programsMenuRef = ref(null)
const { itemCount: cartCount } = useCart()
const { isAuthenticated } = useAuth()

const isOnProgramPage = computed(() =>
  programNavLinks.some((item) => item.routeName === route.name),
)

function openProgramsMenu() {
  programsOpen.value = true
}

function closeProgramsMenu() {
  programsOpen.value = false
}

function closeProgramsMenuImmediate() {
  programsOpen.value = false
}

function toggleProgramsMenu() {
  programsOpen.value = !programsOpen.value
}

function closeMobileMenu() {
  mobileOpen.value = false
  mobileProgramsOpen.value = false
}

function onDocumentKeydown(event) {
  if (event.key === 'Escape') {
    programsOpen.value = false
    mobileOpen.value = false
    mobileProgramsOpen.value = false
  }
}

onMounted(() => {
  document.addEventListener('keydown', onDocumentKeydown)
})

onUnmounted(() => {
  document.removeEventListener('keydown', onDocumentKeydown)
})
</script>

<style scoped>
.programs-dropdown-panel {
  @apply rounded-2xl border border-gray-100 bg-white shadow-[0_12px_40px_rgba(0,0,0,0.1)] py-1;
}

.programs-dropdown-item {
  @apply block px-6 py-4 font-onest text-base font-normal tracking-[-0.02em] text-[#010200]
    transition-colors hover:bg-primary/5 hover:text-primary;
}

.programs-dropdown-item--active {
  @apply bg-primary/5 text-primary font-medium;
}

.programs-dropdown-enter-active,
.programs-dropdown-leave-active {
  transition: opacity 0.15s ease, transform 0.15s ease;
}

.programs-dropdown-enter-from,
.programs-dropdown-leave-to {
  opacity: 0;
  transform: translateY(-4px);
}

.mobile-menu-enter-active,
.mobile-menu-leave-active {
  transition: opacity 0.2s ease;
}

.mobile-menu-enter-from,
.mobile-menu-leave-to {
  opacity: 0;
}
</style>
