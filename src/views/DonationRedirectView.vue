<template>
  <div />
</template>

<script setup>
import { onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useDonationModal } from '@/composables/useDonationModal.js'

const router = useRouter()
const { open } = useDonationModal()

onMounted(() => {
  open()
  if (window.history.state?.back) {
    router.back()
  } else {
    router.replace({ name: 'Home' })
  }
})
</script>
