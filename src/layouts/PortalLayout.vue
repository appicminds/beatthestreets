<template>
  <div class="min-h-screen flex flex-col bg-[#f6f7f9]">
    <LoggedInNavbar @open-settings="settingsOpen = true" />
    <main class="flex-1 flex flex-col px-4 sm:px-8 py-8">
      <AssessmentTabs class="mx-auto w-full mb-8" />
      <div class="flex-1 w-full max-w-[1376px] mx-auto">
        <RouterView />
      </div>
      <PortalPoweredBy class="mt-auto pt-8" />
    </main>
    <AccountSettingsModal :open="settingsOpen" @close="settingsOpen = false" />
  </div>
</template>

<script setup>
import { ref } from 'vue'
import LoggedInNavbar from '@/components/portal/LoggedInNavbar.vue'
import AssessmentTabs from '@/components/portal/AssessmentTabs.vue'
import PortalPoweredBy from '@/components/portal/PortalPoweredBy.vue'
import AccountSettingsModal from '@/components/portal/AccountSettingsModal.vue'

const settingsOpen = ref(false)
</script>
