<template>
  <div class="min-h-screen flex flex-col">
    <TheNavbar v-if="showPublicChrome" />
    <main class="flex-1 flex flex-col">
      <RouterView />
    </main>
    <PartnerLogosStrip v-if="showPartnerLogos" />
    <TheFooter v-if="showPublicChrome" />
    <DonationModal />
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import TheNavbar from '@/components/TheNavbar.vue'
import TheFooter from '@/components/TheFooter.vue'
import PartnerLogosStrip from '@/components/PartnerLogosStrip.vue'
import DonationModal from '@/components/DonationModal.vue'

const route = useRoute()

const showPublicChrome = computed(() => !route.meta.hideSiteChrome)

const showPartnerLogos = computed(
  () =>
    showPublicChrome.value &&
    !['Login', 'Signup', 'Cart', 'Checkout'].includes(route.name),
)
</script>
