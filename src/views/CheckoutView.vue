<template>
  <div class="bg-[#f6f7f9]">
    <section class="px-6 sm:px-8 lg:px-[70px] pt-[52px] pb-8">
      <div class="max-w-[1320px] mx-auto">
        <h1 class="font-serif text-3xl sm:text-4xl lg:text-[46px] font-normal italic text-black capitalize tracking-[-0.92px]">
          Checkout
        </h1>
      </div>
    </section>

    <section class="px-6 sm:px-8 lg:px-[52px] pb-[52px] pt-8">
      <div class="max-w-[1320px] mx-auto">
        <div
          v-if="items.length === 0"
          class="rounded-2xl bg-white p-12 text-center"
        >
          <p class="font-onest text-xl font-semibold text-[#121212] mb-2">Your cart is empty</p>
          <p class="text-[#605f5f] font-sans text-sm mb-6">
            Add a donation before checking out.
          </p>
          <button
            type="button"
            class="inline-flex h-[52px] items-center justify-center rounded-full bg-primary px-8 text-white font-onest hover:bg-primary-dark transition-colors"
            @click="openDonationModal"
          >
            Make a Donation
          </button>
        </div>

        <form
          v-else
          class="flex flex-col gap-10 lg:flex-row lg:gap-12 xl:gap-[48px]"
          @submit.prevent="placeOrder"
        >
          <div class="min-w-0 flex-1 space-y-6">
            <section class="rounded-2xl border border-[#e5e5e5] bg-white p-6">
              <h2 class="font-serif text-[22px] italic leading-[34px] text-[#121212]">
                Contact information
              </h2>
              <div class="mt-6 space-y-8">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <CheckoutField label="First Name *" v-model="form.firstName" required />
                  <CheckoutField label="Last Name *" v-model="form.lastName" required />
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <CheckoutField label="Email *" v-model="form.email" type="email" required />
                  <CheckoutField label="Phone *" v-model="form.phone" type="tel" required />
                </div>
                <CheckoutField label="Street address *" v-model="form.street" required />
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                  <CheckoutField label="City *" v-model="form.city" required />
                  <CheckoutField label="State *" v-model="form.state" required />
                  <CheckoutField label="Postal Code *" v-model="form.postalCode" required />
                  <CheckoutField label="Country *" v-model="form.country" required />
                </div>
                <div>
                  <label class="block text-sm font-medium text-[#374151] mb-2 font-sans">
                    Public Message of Support
                  </label>
                  <textarea
                    v-model="form.message"
                    rows="5"
                    class="w-full min-h-[120px] border border-[#e5e7eb] rounded-xl px-4 py-3 text-sm font-sans resize-none focus:outline-none focus:border-primary"
                    placeholder="Share a message of support (optional)"
                  />
                </div>
              </div>
            </section>

            <section class="rounded-2xl border border-[#e5e5e5] bg-white p-6">
              <h2 class="font-serif text-[22px] italic leading-[34px] text-[#121212]">
                Payment information
              </h2>
              <div class="mt-6 space-y-8">
                <CheckoutField
                  label="Card Number *"
                  v-model="form.cardNumber"
                  placeholder="1234 5678 9012 3456"
                  required
                />
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                  <CheckoutField label="Expiry Date *" v-model="form.expiry" placeholder="MM/YY" required />
                  <CheckoutField label="CVC Code *" v-model="form.cvc" placeholder="123" required />
                  <CheckoutField label="Postal Code *" v-model="form.billingPostal" required />
                </div>
                <CheckoutField label="Street address *" v-model="form.billingStreet" required />
              </div>
            </section>

            <button
              type="submit"
              class="flex h-[52px] w-full items-center justify-center gap-2 rounded-full bg-primary text-lg text-white tracking-tight hover:bg-primary-dark transition-colors"
            >
              Place order
              <ArrowRightIcon icon-class="w-5 h-5 text-white" />
            </button>
          </div>

          <CartSummary :show-action="false" />
        </form>
      </div>
    </section>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import ArrowRightIcon from '@/components/icons/ArrowRightIcon.vue'
import CartSummary from '@/components/CartSummary.vue'
import CheckoutField from '@/components/CheckoutField.vue'
import { useCart } from '@/composables/useCart.js'
import { useDonationModal } from '@/composables/useDonationModal.js'

const router = useRouter()
const { items, clearCart } = useCart()
const { open: openDonationModal } = useDonationModal()

const form = ref({
  firstName: '',
  lastName: '',
  email: '',
  phone: '',
  street: '',
  city: '',
  state: '',
  postalCode: '',
  country: 'United States',
  message: '',
  cardNumber: '',
  expiry: '',
  cvc: '',
  billingPostal: '',
  billingStreet: '',
})

function placeOrder() {
  alert('Thank you! Your order has been placed.')
  clearCart()
  router.push('/')
}
</script>
