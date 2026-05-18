<template>
  <section id="contact" class="bg-white py-16">
    <div class="max-w-[1280px] mx-auto px-8">
      <h2 class="section-title text-center mb-2">Get In Touch</h2>
      <p class="text-center text-gray-500 font-sans mb-12">Ready to get started? Contact us today and we'll reach out within 3-5 business days.</p>
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <div>
          <h3 class="font-onest text-xl font-semibold mb-6">Send Us A Message</h3>
          <form @submit.prevent="submitForm" class="flex flex-col gap-4">
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-sm text-gray-500 mb-1 font-sans">First Name *</label>
                <input v-model="form.firstName" type="text" required
                  class="w-full border border-gray-200 rounded-lg px-4 py-3 text-sm font-sans focus:outline-none focus:border-primary transition-colors"
                  placeholder="First Name" />
              </div>
              <div>
                <label class="block text-sm text-gray-500 mb-1 font-sans">Last Name *</label>
                <input v-model="form.lastName" type="text" required
                  class="w-full border border-gray-200 rounded-lg px-4 py-3 text-sm font-sans focus:outline-none focus:border-primary transition-colors"
                  placeholder="Last Name" />
              </div>
            </div>
            <div>
              <label class="block text-sm text-gray-500 mb-1 font-sans">Email</label>
              <input v-model="form.email" type="email"
                class="w-full border border-gray-200 rounded-lg px-4 py-3 text-sm font-sans focus:outline-none focus:border-primary transition-colors"
                placeholder="your@email.com" />
            </div>
            <div>
              <label class="block text-sm text-gray-500 mb-1 font-sans">Message</label>
              <textarea v-model="form.message" rows="5"
                class="w-full border border-gray-200 rounded-lg px-4 py-3 text-sm font-sans focus:outline-none focus:border-primary transition-colors resize-none"
                placeholder="Your message..."></textarea>
            </div>
            <button type="submit" class="btn-primary justify-center">Submit →</button>
          </form>
        </div>
        <div class="rounded-2xl overflow-hidden bg-gray-100 min-h-[400px]">
          <iframe
            src="https://maps.google.com/maps?q=Somerville+Towne+Center+Mall,+Antioch,+CA+94509&output=embed"
            class="w-full h-full min-h-[400px] border-0"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            title="Beat the Streets location"
          ></iframe>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { ref } from 'vue'
const form = ref({ firstName: '', lastName: '', email: '', message: '' })
function submitForm() {
  alert('Thank you! We will reach out within 3-5 business days.')
  form.value = { firstName: '', lastName: '', email: '', message: '' }
}
</script>
