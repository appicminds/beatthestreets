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
        v-if="isOpen"
        class="fixed inset-0 z-[100] flex items-center justify-center bg-black/90 p-4 sm:p-6"
        role="dialog"
        aria-modal="true"
        aria-labelledby="donation-modal-title"
        @click.self="close"
      >
        <div
          class="flex max-h-[min(92vh,900px)] w-full max-w-[880px] flex-col overflow-hidden rounded-2xl bg-white shadow-2xl"
          @click.stop
        >
          <!-- Header -->
          <div
            class="relative shrink-0 p-8"
            style="background: linear-gradient(171deg, #1b99e8 0%, #197ab7 50%, #136aa1 100%)"
          >
            <button
              type="button"
              class="absolute right-[22px] top-[22px] flex size-10 items-center justify-center rounded-full bg-white text-[#0d0f16] shadow-md transition-colors hover:bg-gray-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-white"
              aria-label="Close donation form"
              @click="close"
            >
              <span class="text-lg leading-none" aria-hidden="true">×</span>
            </button>

            <div class="flex items-center gap-3 pr-12">
              <div
                class="flex size-16 shrink-0 items-center justify-center rounded-full bg-white/20 backdrop-blur-sm"
              >
                <img
                  :src="siteAssets.donate.heart"
                  alt=""
                  aria-hidden="true"
                  class="size-8 object-contain brightness-0 invert"
                />
              </div>
              <div>
                <h2
                  id="donation-modal-title"
                  class="font-serif text-[32px] italic capitalize tracking-[-0.64px] text-white leading-tight"
                >
                  Support Our Mission
                </h2>
                <p class="mt-2 text-base text-[#dbeafe] leading-6">
                  Help us make a difference in the lives of at-risk youth
                </p>
              </div>
            </div>
          </div>

          <!-- Body -->
          <div class="flex min-h-0 flex-1 flex-col gap-6 overflow-y-auto p-8">
            <h3 class="font-serif text-2xl italic capitalize tracking-[-0.48px] text-black">
              Choose Your Donation Frequency
            </h3>

            <!-- Frequency tabs -->
            <div
              class="flex h-12 gap-2 rounded-full bg-[rgba(230,245,255,0.7)] p-1"
              role="tablist"
              aria-label="Donation frequency"
            >
              <button
                v-for="freq in donationFrequencies"
                :key="freq.id"
                type="button"
                role="tab"
                :aria-selected="frequency === freq.id"
                class="flex flex-1 items-center justify-center rounded-full px-4 py-2 text-[15px] transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                :class="
                  frequency === freq.id
                    ? 'bg-primary text-white shadow-sm'
                    : 'text-[#667085] hover:text-gray-900'
                "
                @click="selectFrequency(freq.id)"
              >
                {{ freq.label }}
              </button>
            </div>

            <!-- Amount grid -->
            <div class="space-y-3">
              <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                <button
                  v-for="tier in donationTiers.slice(0, 3)"
                  :key="tier.amount"
                  type="button"
                  class="flex min-h-[134px] flex-col items-center justify-center gap-2 rounded-2xl p-4 text-center transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                  :class="amountCardClass(tier.amount)"
                  @click="selectAmount(tier.amount)"
                >
                  <span
                    class="font-serif text-2xl italic leading-tight"
                    :class="selectedAmount === tier.amount ? 'text-black' : 'text-primary'"
                  >
                    ${{ tier.amount }}
                  </span>
                  <span
                    class="font-onest text-sm leading-snug"
                    :class="selectedAmount === tier.amount ? 'text-[#3e3e3e]' : 'text-[#676767]'"
                  >
                    {{ tier.label }}
                  </span>
                </button>
              </div>
              <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                <button
                  v-for="tier in donationTiers.slice(3)"
                  :key="tier.amount"
                  type="button"
                  class="flex min-h-[134px] flex-col items-center justify-center gap-2 rounded-2xl p-4 text-center transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                  :class="amountCardClass(tier.amount)"
                  @click="selectAmount(tier.amount)"
                >
                  <span
                    class="font-serif text-2xl italic leading-tight"
                    :class="selectedAmount === tier.amount ? 'text-black' : 'text-primary'"
                  >
                    ${{ tier.amount }}
                  </span>
                  <span
                    class="font-onest text-sm leading-snug"
                    :class="selectedAmount === tier.amount ? 'text-[#3e3e3e]' : 'text-[#676767]'"
                  >
                    {{ tier.label }}
                  </span>
                </button>
              </div>
            </div>

            <!-- Custom amount -->
            <div class="space-y-2">
              <label for="donation-custom-amount" class="block font-onest text-sm text-[#374151]">
                Enter other amount
              </label>
              <div class="relative">
                <span
                  class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 font-onest text-lg text-gray-400"
                  aria-hidden="true"
                >$</span>
                <input
                  id="donation-custom-amount"
                  v-model="customAmount"
                  type="number"
                  min="1"
                  step="0.01"
                  placeholder="0.00"
                  class="h-12 w-full rounded-full border border-[#e5e7eb] bg-white pl-9 pr-4 font-onest text-base text-[#121212] placeholder:text-gray-400 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary"
                  @input="selectedAmount = null"
                />
              </div>
            </div>

            <button
              type="button"
              class="flex h-12 w-full shrink-0 items-center justify-center gap-2 rounded-full bg-primary px-8 font-sans text-base font-semibold capitalize text-white transition-colors hover:bg-primary-dark focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
              :disabled="!resolvedAmount"
              @click="addToCart"
            >
              Add to Cart
              <ArrowRightIcon icon-class="w-5 h-5 text-white" />
            </button>
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup>
import { computed, ref, watch, onMounted, onUnmounted } from 'vue'
import { useRouter } from 'vue-router'
import ArrowRightIcon from '@/components/icons/ArrowRightIcon.vue'
import { siteAssets } from '@/data/siteAssets.js'
import {
  donationFrequencies,
  donationTiers,
  frequencyLabel,
  tierForAmount,
} from '@/data/donationOptions.js'
import { useDonationModal } from '@/composables/useDonationModal.js'
import { useCart } from '@/composables/useCart.js'

const router = useRouter()
const { isOpen, close } = useDonationModal()
const { setDonation } = useCart()

const frequency = ref('one-time')
const selectedAmount = ref(25)
const customAmount = ref('')

const resolvedAmount = computed(() => {
  if (customAmount.value !== '' && customAmount.value != null) {
    const n = Number(customAmount.value)
    return Number.isFinite(n) && n > 0 ? n : null
  }
  return selectedAmount.value
})

function amountCardClass(amount) {
  if (selectedAmount.value === amount && !customAmount.value) {
    return 'bg-figma-yellow'
  }
  return 'border border-[#eaeaea] bg-white hover:border-primary/40'
}

function selectFrequency(id) {
  frequency.value = id
}

function selectAmount(amount) {
  selectedAmount.value = amount
  customAmount.value = ''
}

function resetForm() {
  frequency.value = 'one-time'
  selectedAmount.value = 25
  customAmount.value = ''
}

function addToCart() {
  const amount = resolvedAmount.value
  if (!amount) return

  const tier = tierForAmount(amount)
  const freq = frequencyLabel(frequency.value)
  const level = tier?.level ?? 'Custom'

  setDonation({
    id: `donation-${frequency.value}-${amount}`,
    title: `$${amount.toFixed(2)} ${freq} Donation`,
    subtitle: `Donation Level: ${level}`,
    price: amount,
  })

  close()
  router.push('/cart')
}

function onKeydown(event) {
  if (!isOpen.value) return
  if (event.key === 'Escape') close()
}

watch(isOpen, (open) => {
  document.body.style.overflow = open ? 'hidden' : ''
  if (!open) resetForm()
})

onMounted(() => window.addEventListener('keydown', onKeydown))
onUnmounted(() => {
  window.removeEventListener('keydown', onKeydown)
  document.body.style.overflow = ''
})
</script>
