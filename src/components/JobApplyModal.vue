<template>
  <Teleport to="body">
    <Transition
      enter-active-class="transition-opacity duration-200"
      enter-from-class="opacity-0"
      enter-to-class="opacity-100"
      leave-active-class="transition-opacity duration-200"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div
        v-if="modelValue"
        class="fixed inset-0 z-[100] flex items-center justify-center bg-black/40 p-4 sm:p-6"
        role="dialog"
        aria-modal="true"
        aria-label="Submit application"
        @click.self="close"
      >
        <div
          class="flex max-h-[min(90vh,900px)] w-full max-w-[655px] flex-col overflow-hidden rounded-2xl bg-white p-6 shadow-xl"
          @click.stop
        >
          <div class="mb-6 flex shrink-0 items-center justify-between gap-4">
            <h2 class="font-serif text-2xl font-normal italic capitalize tracking-[-0.48px] text-black">
              Submit Application
            </h2>
            <button
              type="button"
              class="flex size-10 shrink-0 items-center justify-center rounded-[10px] border border-[#e1e7ef] bg-white text-[#0d0f16] transition-colors hover:bg-gray-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"
              aria-label="Close application form"
              @click="close"
            >
              <span class="text-sm leading-none" aria-hidden="true">✕</span>
            </button>
          </div>

          <form
            class="flex min-h-0 flex-1 flex-col gap-5 overflow-y-auto pr-1"
            @submit.prevent="submit"
          >
            <div class="flex flex-col gap-2">
              <label for="apply-full-name" class="text-sm text-[#0d0f16]">Full Name</label>
              <input
                id="apply-full-name"
                v-model="form.fullName"
                type="text"
                required
                placeholder="Your full name"
                class="h-10 w-full rounded-[10px] border border-[#e1e7ef] px-3 text-sm text-[#0d0f16] placeholder:text-[#65758b] focus:border-primary focus:outline-none"
              />
            </div>

            <div class="flex flex-col gap-2">
              <label for="apply-email" class="text-sm text-[#0d0f16]">Email</label>
              <input
                id="apply-email"
                v-model="form.email"
                type="email"
                required
                placeholder="your.email@example.com"
                class="h-10 w-full rounded-[10px] border border-[#e1e7ef] px-3 text-sm text-[#0d0f16] placeholder:text-[#65758b] focus:border-primary focus:outline-none"
              />
            </div>

            <div class="flex flex-col gap-2">
              <label for="apply-role" class="text-sm text-[#0d0f16]">Role Applying For</label>
              <div class="relative">
                <select
                  id="apply-role"
                  v-model="form.role"
                  required
                  class="h-10 w-full appearance-none rounded-[10px] border border-[#e1e7ef] bg-white px-3 pr-10 text-sm text-[#0d0f16] focus:border-primary focus:outline-none"
                >
                  <option v-for="role in roles" :key="role" :value="role">
                    {{ role }}
                  </option>
                </select>
                <svg
                  class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2 text-[#0d0f16]"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                  stroke-width="2"
                  aria-hidden="true"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
              </div>
            </div>

            <div class="flex flex-col gap-2">
              <span class="text-sm text-[#0d0f16]">Upload Resume</span>
              <input
                ref="resumeInputRef"
                type="file"
                accept=".png,.jpg,.jpeg,.pdf,image/png,image/jpeg,application/pdf"
                class="sr-only"
                @change="onResumeChange"
              />
              <button
                type="button"
                class="flex w-full flex-col items-center justify-center gap-[22px] rounded-3xl border border-dashed border-[#e1e7ef] bg-white px-4 py-8 transition-colors hover:border-primary/40 hover:bg-gray-50/50 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                @click="resumeInputRef?.click()"
                @dragover.prevent
                @drop.prevent="onResumeDrop"
              >
                <span
                  class="flex size-10 items-center justify-center rounded-xl bg-[rgba(255,205,0,0.14)]"
                  aria-hidden="true"
                >
                  <svg class="size-5 text-[#292f3d]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                  </svg>
                </span>
                <span class="text-center">
                  <span class="block text-base font-semibold text-[#292f3d]">
                    {{ resumeFile ? resumeFile.name : 'Upload Resume' }}
                  </span>
                  <span class="mt-0.5 block text-sm text-[#666]">PNG, JPG or PDF</span>
                </span>
              </button>
            </div>

            <div class="flex flex-col gap-2">
              <label for="apply-portfolio" class="text-sm text-[#0d0f16]">Portfolio / LinkedIn (Optional)</label>
              <input
                id="apply-portfolio"
                v-model="form.portfolio"
                type="url"
                placeholder="https://..."
                class="h-10 w-full rounded-[10px] border border-[#e1e7ef] px-3 text-sm text-[#0d0f16] placeholder:text-[#65758b] focus:border-primary focus:outline-none"
              />
            </div>

            <div class="flex flex-col gap-2">
              <label for="apply-cover" class="text-sm text-[#0d0f16]">Cover Letter / Motivation Statement</label>
              <textarea
                id="apply-cover"
                v-model="form.coverLetter"
                rows="5"
                required
                placeholder="Tell us why you're interested in this role and what you can bring to Beat the Streets..."
                class="min-h-[128px] w-full resize-none rounded-[10px] border border-[#e1e7ef] px-3 py-2.5 text-sm text-[#0d0f16] placeholder:text-[#65758b] focus:border-primary focus:outline-none"
              />
            </div>

            <button
              type="submit"
              class="mt-1 h-11 w-full shrink-0 rounded-full bg-primary text-base font-semibold text-white transition-colors hover:bg-primary-dark focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
            >
              Submit My Application
            </button>
          </form>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup>
import { ref, watch, onMounted, onUnmounted } from 'vue'

const props = defineProps({
  modelValue: { type: Boolean, default: false },
  job: { type: Object, default: null },
  roles: { type: Array, default: () => [] },
})

const emit = defineEmits(['update:modelValue', 'submit'])

const resumeInputRef = ref(null)
const resumeFile = ref(null)

const form = ref({
  fullName: '',
  email: '',
  role: '',
  portfolio: '',
  coverLetter: '',
})

function resetForm() {
  form.value = {
    fullName: '',
    email: '',
    role: props.job?.title ?? props.roles[0] ?? '',
    portfolio: '',
    coverLetter: '',
  }
  resumeFile.value = null
  if (resumeInputRef.value) resumeInputRef.value.value = ''
}

function close() {
  emit('update:modelValue', false)
}

function setResume(file) {
  if (!file) return
  const allowed = ['image/png', 'image/jpeg', 'application/pdf']
  const ext = file.name.split('.').pop()?.toLowerCase()
  const ok =
    allowed.includes(file.type) ||
    ['png', 'jpg', 'jpeg', 'pdf'].includes(ext ?? '')
  if (!ok) {
    alert('Please upload a PNG, JPG, or PDF file.')
    return
  }
  resumeFile.value = file
}

function onResumeChange(event) {
  const file = event.target.files?.[0]
  setResume(file)
}

function onResumeDrop(event) {
  const file = event.dataTransfer?.files?.[0]
  setResume(file)
}

function submit() {
  emit('submit', {
    ...form.value,
    resume: resumeFile.value,
    job: props.job,
  })
  alert('Thank you! Your application has been submitted.')
  close()
  resetForm()
}

function onKeydown(event) {
  if (!props.modelValue) return
  if (event.key === 'Escape') close()
}

watch(
  () => props.modelValue,
  (open) => {
    document.body.style.overflow = open ? 'hidden' : ''
    if (open) {
      form.value.role = props.job?.title ?? props.roles[0] ?? ''
    } else {
      resetForm()
    }
  },
)

watch(
  () => props.job,
  (job) => {
    if (job?.title && props.modelValue) form.value.role = job.title
  },
)

onMounted(() => window.addEventListener('keydown', onKeydown))
onUnmounted(() => {
  window.removeEventListener('keydown', onKeydown)
  document.body.style.overflow = ''
})
</script>
