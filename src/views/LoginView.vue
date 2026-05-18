<template>
  <div class="bg-[#f6f7f9] flex flex-1 items-center justify-center px-4 sm:px-8 py-10 sm:py-[42px]">
    <div class="flex w-full max-w-[576px] flex-col items-center gap-12">
      <div
        class="w-full max-w-[545px] rounded-3xl border border-[#e5e7eb] bg-white shadow-[4px_4px_12px_rgba(0,0,0,0.06)]"
      >
        <div class="px-8 pt-10 pb-8 text-center">
          <h1 class="font-serif text-[28px] italic leading-[34px] text-[#121212]">
            Welcome back
          </h1>
          <p class="mt-2.5 text-sm text-[#939393] font-sans leading-[22.75px]">
            Login with your Google account
          </p>
        </div>

        <div class="px-8 pb-8 space-y-5">
          <AuthGoogleButton label="Login with Google" @click="loginWithGoogle" />

          <div class="relative flex items-center justify-center py-1">
            <div class="absolute inset-x-0 top-1/2 h-px bg-[#e5e7eb]" />
            <span class="relative bg-white px-2 text-sm text-[#a3a3a3] font-sans">Or continue with</span>
          </div>

          <form class="space-y-6" @submit.prevent="handleLogin">
            <AuthField
              v-model="email"
              label="Email"
              type="email"
              placeholder="Enter your email address"
              autocomplete="email"
              required
            />

            <button
              type="submit"
              class="flex h-[42px] w-full items-center justify-center gap-2 rounded-full bg-primary text-lg text-white tracking-tight hover:bg-primary-dark transition-colors"
            >
              Continue
              <ArrowRightIcon icon-class="w-5 h-5 text-white" />
            </button>
          </form>
        </div>

        <p class="pb-10 text-center text-sm text-[#a3a3a3] font-sans">
          Don't have an account?
          <RouterLink to="/signup" class="text-primary font-medium hover:underline">
            Sign up
          </RouterLink>
        </p>
      </div>

      <AuthLegalNotice />
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuth } from '@/composables/useAuth.js'
import ArrowRightIcon from '@/components/icons/ArrowRightIcon.vue'
import AuthField from '@/components/AuthField.vue'
import AuthGoogleButton from '@/components/AuthGoogleButton.vue'
import AuthLegalNotice from '@/components/AuthLegalNotice.vue'

const router = useRouter()
const route = useRoute()
const { login } = useAuth()
const email = ref('')

function loginWithGoogle() {
  login({ email: 'alex@mail.com' })
  router.push(route.query.redirect || '/portal/learning-style')
}

function handleLogin() {
  login({ email: email.value || 'alex@mail.com' })
  router.push(route.query.redirect || '/portal/learning-style')
}
</script>
