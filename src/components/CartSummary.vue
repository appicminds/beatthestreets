<template>
  <aside class="w-full max-w-[428px] shrink-0 self-start rounded-2xl bg-white p-6 lg:sticky lg:top-28">
    <h2 class="font-serif text-[22px] italic leading-[34px] text-[#121212]">
      Cart summary
    </h2>
    <div class="mt-4 space-y-0">
      <div
        class="flex items-center justify-between border-b border-[#c6deec] py-3.5 text-base text-[#121212]"
      >
        <span>Subtotal</span>
        <span class="font-semibold">{{ formatMoney(subtotal) }}</span>
      </div>
      <div
        class="flex items-center justify-between border-b border-[#c6deec] py-3.5 text-base text-[#121212] capitalize"
      >
        <span>processing fee</span>
        <span class="font-semibold">{{ formatMoney(processingFee) }}</span>
      </div>
      <div class="flex items-center justify-between py-3.5 text-lg font-semibold text-[#121212]">
        <span>Total</span>
        <span>{{ formatMoney(total) }}</span>
      </div>
    </div>

    <component
      v-if="showAction"
      :is="checkoutLink ? RouterLink : 'button'"
      v-bind="checkoutLink ? { to: checkoutLink } : { type: 'button' }"
      class="mt-8 flex h-[52px] w-full items-center justify-center gap-2 rounded-full bg-primary text-lg text-white tracking-tight hover:bg-primary-dark transition-colors"
      @click="!checkoutLink && $emit('action')"
    >
      <slot>{{ actionLabel }}</slot>
      <ArrowRightIcon v-if="showArrow" icon-class="w-5 h-5 text-white" />
    </component>
  </aside>
</template>

<script setup>
import { RouterLink } from 'vue-router'
import ArrowRightIcon from '@/components/icons/ArrowRightIcon.vue'
import { useCart } from '@/composables/useCart.js'

defineProps({
  checkoutLink: { type: String, default: '' },
  actionLabel: { type: String, default: 'Checkout' },
  showArrow: { type: Boolean, default: true },
  showAction: { type: Boolean, default: true },
})

defineEmits(['action'])

const { subtotal, processingFee, total, formatMoney } = useCart()
</script>
