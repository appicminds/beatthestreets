<template>
  <div class="bg-[#f6f7f9]">
    <section class="px-6 sm:px-8 lg:px-[70px] pt-[52px] pb-8">
      <div class="max-w-[1320px] mx-auto">
        <h1 class="font-serif text-3xl sm:text-4xl lg:text-[46px] font-normal italic text-black capitalize tracking-[-0.92px]">
          Your Cart
        </h1>
      </div>
    </section>

    <section class="px-6 sm:px-8 lg:px-[52px] pb-[52px] pt-8">
      <div class="max-w-[1320px] mx-auto">
        <div
          v-if="items.length === 0"
          class="rounded-2xl bg-white p-12 text-center shadow-sm"
        >
          <p class="font-onest text-xl font-semibold text-[#121212] mb-2">Your cart is empty</p>
          <p class="text-[#605f5f] font-sans text-sm mb-6">
            Add a donation to support Beat the Streets programs.
          </p>
          <button
            type="button"
            class="inline-flex h-[52px] items-center justify-center rounded-full bg-primary px-8 text-white font-onest hover:bg-primary-dark transition-colors"
            @click="openDonationModal"
          >
            Make a Donation
          </button>
        </div>

        <div
          v-else
          class="flex flex-col gap-10 lg:flex-row lg:gap-12 xl:gap-[48px]"
        >
          <div class="min-w-0 flex-1">
            <div
              class="hidden lg:grid grid-cols-[1fr_auto_auto_auto] gap-6 border-b border-[#cbcbcb] pb-6 text-base tracking-[-0.4px] text-[#121212] font-sans"
            >
              <span>ITEM</span>
              <span class="w-20 text-center">Quantity</span>
              <span class="w-24 text-right">PRICE</span>
              <span class="w-24 text-right">TOTAL</span>
            </div>

            <article
              v-for="item in items"
              :key="item.id"
              class="border-b border-[#cbcbcb] py-6"
            >
              <div class="flex flex-col gap-6 lg:grid lg:grid-cols-[1fr_auto_auto_auto] lg:items-center lg:gap-6">
                <div>
                  <div class="flex items-start justify-between gap-3">
                    <h2 class="font-serif text-lg italic text-[#121212] leading-[22px]">
                      {{ item.title }}
                    </h2>
                    <button
                      type="button"
                      class="shrink-0 text-sm text-[#605f5f] underline hover:text-[#121212]"
                      @click="removeItem(item.id)"
                    >
                      Remove
                    </button>
                  </div>
                  <p
                    v-if="item.subtitle"
                    class="mt-2 text-xs text-[#605f5f] leading-5"
                  >
                    {{ item.subtitle }}
                  </p>
                </div>

                <div class="flex items-center justify-between gap-4 lg:contents">
                  <div class="flex items-center gap-3 lg:justify-center">
                    <span class="text-sm text-[#605f5f] lg:hidden">Quantity</span>
                    <div
                      class="flex h-8 w-20 items-center justify-between rounded-full border border-[#e5e5e5] bg-white px-2"
                    >
                      <button
                        type="button"
                        class="flex size-4 items-center justify-center text-[#121212] hover:opacity-70"
                        :aria-label="`Decrease quantity of ${item.title}`"
                        @click="updateQuantity(item.id, -1)"
                      >
                        <svg class="size-3" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                          <path d="M3 8h10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                        </svg>
                      </button>
                      <span class="text-xs font-semibold text-[#121212]">{{ item.quantity }}</span>
                      <button
                        type="button"
                        class="flex size-4 items-center justify-center text-[#121212] hover:opacity-70"
                        :aria-label="`Increase quantity of ${item.title}`"
                        @click="updateQuantity(item.id, 1)"
                      >
                        <svg class="size-3" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                          <path d="M8 3v10M3 8h10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                        </svg>
                      </button>
                    </div>
                  </div>

                  <p class="text-lg text-[#121212] lg:w-24 lg:text-right">
                    <span class="text-sm text-[#605f5f] lg:hidden">Price: </span>
                    {{ formatMoney(item.price) }}
                  </p>

                  <p class="text-lg font-semibold text-[#121212] lg:w-24 lg:text-right">
                    <span class="text-sm font-normal text-[#605f5f] lg:hidden">Total: </span>
                    {{ formatMoney(item.price * item.quantity) }}
                  </p>
                </div>
              </div>
            </article>
          </div>

          <CartSummary checkout-link="/checkout" />
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import CartSummary from '@/components/CartSummary.vue'
import { useCart } from '@/composables/useCart.js'
import { useDonationModal } from '@/composables/useDonationModal.js'

const { items, updateQuantity, removeItem, formatMoney } = useCart()
const { open: openDonationModal } = useDonationModal()
</script>
