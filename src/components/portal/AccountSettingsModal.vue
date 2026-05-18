<template>
  <Teleport to="body">
    <div
      v-if="open"
      class="fixed inset-0 z-[100] flex items-center justify-center bg-black/40 p-4"
      @click.self="emit('close')"
    >
      <div
        class="w-full max-w-[797px] max-h-[90vh] overflow-y-auto rounded-2xl bg-white shadow-xl"
        role="dialog"
        aria-labelledby="account-settings-title"
      >
        <div class="flex items-start justify-between border-b border-[#e5e7eb] px-8 pt-8 pb-6">
          <div>
            <h2 id="account-settings-title" class="text-xl font-semibold text-[#121212]">
              Account Settings
            </h2>
            <p class="mt-1 text-sm text-[#64748b]">
              Update your profile details and personal information.
            </p>
          </div>
          <button
            type="button"
            class="flex size-10 items-center justify-center rounded-lg text-[#64748b] hover:bg-gray-100"
            aria-label="Close"
            @click="emit('close')"
          >
            <svg class="size-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
              <path d="M5 5l10 10M15 5 5 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
            </svg>
          </button>
        </div>

        <form class="px-8 py-6 space-y-6" @submit.prevent="save">
          <div class="flex items-center gap-4">
            <img
              :src="form.avatar"
              :alt="`${form.firstName || 'User'} profile photo`"
              class="size-16 rounded-full object-cover bg-[#1e1e1f]"
            />
            <label class="text-sm text-primary font-medium cursor-pointer">
              Change photo
              <input type="file" accept="image/*" class="sr-only" @change="onPhotoChange" />
            </label>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <AuthField v-model="form.firstName" label="First Name" required />
            <AuthField v-model="form.lastName" label="Last Name" required />
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <AuthField v-model="form.email" label="Email" type="email" required />
            <AuthField v-model="form.dateOfBirth" label="Date of Birth" type="date" />
          </div>

          <div>
            <label class="block text-sm font-medium text-[#374151] mb-2">Program</label>
            <select
              v-model="form.program"
              class="w-full h-[52px] rounded-xl border border-[#e5e7eb] px-4 text-sm focus:outline-none focus:border-primary"
            >
              <option>Educational</option>
              <option>Vocational</option>
              <option>Life Skills</option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-[#374151] mb-2">Bio</label>
            <textarea
              v-model="form.bio"
              rows="4"
              placeholder="Write bio here..."
              class="w-full rounded-xl border border-[#e5e7eb] px-4 py-3 text-sm resize-none focus:outline-none focus:border-primary"
            />
          </div>

          <div class="flex flex-col-reverse sm:flex-row sm:justify-between gap-3 pt-2 pb-8">
            <button
              type="submit"
              class="h-10 rounded-lg bg-primary px-6 text-sm text-white hover:bg-primary-dark"
            >
              Save changes
            </button>
            <div class="flex gap-3">
              <button
                type="button"
                class="h-10 rounded-lg border border-[#e5e7eb] px-4 text-sm text-[#374151] hover:bg-gray-50"
                @click="exportProfile"
              >
                Export Profile
              </button>
              <button
                type="button"
                class="h-10 rounded-lg border border-red-200 px-4 text-sm text-red-600 hover:bg-red-50"
                @click="deleteProfile"
              >
                Delete Profile
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </Teleport>
</template>

<script setup>
import { ref, watch } from 'vue'
import { useRouter } from 'vue-router'
import AuthField from '@/components/AuthField.vue'
import { useAuth } from '@/composables/useAuth.js'
import { useAssessments } from '@/composables/useAssessments.js'
import { siteAssets } from '@/data/siteAssets.js'

const props = defineProps({
  open: { type: Boolean, default: false },
})

const emit = defineEmits(['close'])

const router = useRouter()
const { user, updateProfile, logout } = useAuth()
const { resetAll } = useAssessments()

const form = ref({
  firstName: '',
  lastName: '',
  email: '',
  dateOfBirth: '',
  program: 'Life Skills',
  bio: '',
  avatar: siteAssets.portal.defaultAvatar,
})

watch(
  () => props.open,
  (isOpen) => {
    if (isOpen && user.value) {
      form.value = { ...form.value, ...user.value }
    }
  },
)

function onPhotoChange(event) {
  const file = event.target.files?.[0]
  if (!file) return
  form.value.avatar = URL.createObjectURL(file)
}

function save() {
  updateProfile({ ...form.value })
  emit('close')
}

function exportProfile() {
  const blob = new Blob([JSON.stringify(form.value, null, 2)], { type: 'application/json' })
  const url = URL.createObjectURL(blob)
  const a = document.createElement('a')
  a.href = url
  a.download = 'beat-the-streets-profile.json'
  a.click()
  URL.revokeObjectURL(url)
}

function deleteProfile() {
  if (!confirm('Delete your profile? This cannot be undone.')) return
  resetAll()
  logout()
  router.push('/')
  emit('close')
}
</script>
