<template>
  <div class="bg-[#f6f7f9] flex flex-1 items-center justify-center px-4 sm:px-8 py-10 sm:py-[42px]">
    <div class="flex w-full max-w-[576px] flex-col items-center gap-12">
      <div
        class="w-full max-w-[545px] rounded-3xl border border-[#e5e7eb] bg-white shadow-[4px_4px_12px_rgba(0,0,0,0.06)]"
      >
        <div class="px-8 pt-10 pb-8 text-center">
          <h1 class="font-serif text-[28px] italic leading-[34px] text-[#121212]">
            Create an Account
          </h1>
          <p class="mt-2.5 text-sm text-[#939393] font-sans leading-[22.75px]">
            Enter the details below and create account
          </p>
        </div>

        <div class="px-8 pb-8 space-y-5">
          <AuthGoogleButton label="Sign Up with Google" @click="signUpWithGoogle" />

          <div class="relative flex items-center justify-center py-1">
            <div class="absolute inset-x-0 top-1/2 h-px bg-[#e5e7eb]" />
            <span class="relative bg-white px-2 text-sm text-[#a3a3a3] font-sans">Or continue with</span>
          </div>

          <form class="space-y-6" @submit.prevent="handleSignup">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-3">
              <AuthField
                v-model="form.firstName"
                label="First Name"
                placeholder="First Name"
                autocomplete="given-name"
                required
              />
              <AuthField
                v-model="form.lastName"
                label="Last Name"
                placeholder="Last Name"
                autocomplete="family-name"
                required
              />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <AuthField
                v-model="form.username"
                label="Username"
                placeholder="Username"
                autocomplete="username"
                required
              />
              <AuthField
                v-model="form.email"
                label="Email"
                type="email"
                placeholder="Enter Email"
                autocomplete="email"
                required
              />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <AuthField
                v-model="form.password"
                label="Password"
                type="password"
                placeholder="Password"
                autocomplete="new-password"
                required
              />
              <AuthField
                v-model="form.confirmPassword"
                label="Confirm Password"
                type="password"
                placeholder="Confirm Password"
                autocomplete="new-password"
                required
              />
            </div>

            <p v-if="errorMessage" class="text-sm text-red-600 font-sans">
              {{ errorMessage }}
            </p>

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
          Already have an account?
          <RouterLink to="/login" class="text-primary font-medium hover:underline">
            Sign In
          </RouterLink>
        </p>
      </div>

      <AuthLegalNotice />
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuth } from '@/composables/useAuth.js'
import ArrowRightIcon from '@/components/icons/ArrowRightIcon.vue'
import AuthField from '@/components/AuthField.vue'
import AuthGoogleButton from '@/components/AuthGoogleButton.vue'
import AuthLegalNotice from '@/components/AuthLegalNotice.vue'

const router = useRouter()
const { login } = useAuth()
const errorMessage = ref('')

const form = ref({
  firstName: '',
  lastName: '',
  username: '',
  email: '',
  password: '',
  confirmPassword: '',
})

function signUpWithGoogle() {
  login({
    email: form.value.email || 'alex@mail.com',
    firstName: form.value.firstName || 'Alex',
    lastName: form.value.lastName || 'Williams',
  })
  router.push('/portal/learning-style')
}

function handleSignup() {
  errorMessage.value = ''
  if (form.value.password !== form.value.confirmPassword) {
    errorMessage.value = 'Passwords do not match.'
    return
  }
  login({
    email: form.value.email,
    firstName: form.value.firstName,
    lastName: form.value.lastName,
  })
  router.push('/portal/learning-style')
}
</script>
