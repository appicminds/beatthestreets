<template>
  <div>
    <!-- Hero -->
    <section class="relative py-20 overflow-hidden text-center">
      <div class="absolute inset-0">
        <img
          src="/images/home/beat-the-streets-hero-texture.png"
          alt=""
          aria-hidden="true"
          class="w-full h-full object-cover"
        />
        <div class="absolute inset-0 bg-primary/80"></div>
      </div>
      <div class="relative z-10 max-w-[1280px] mx-auto px-8">
        <h1 class="font-onest text-5xl font-bold text-white mb-4">Make a Donation</h1>
        <p class="text-blue-100 text-lg font-sans max-w-2xl mx-auto mb-10">
          Your generosity helps us empower at-risk youth in our community with free educational support, vocational training, and life skills workshops.
        </p>
      </div>
    </section>

    <!-- Donation Options -->
    <section class="bg-white py-16">
      <div class="max-w-[800px] mx-auto px-8">
        <h2 class="section-title text-center mb-4">Choose Your Donation Amount</h2>
        <p class="text-center section-subtitle mb-10">100% of donations go directly to our programs.</p>

        <!-- Amount Selection -->
        <div class="grid grid-cols-3 gap-4 mb-6">
          <button
            v-for="amount in presetAmounts"
            :key="amount"
            @click="selectedAmount = amount; customAmount = ''"
            :class="[
              'py-4 rounded-xl font-onest text-lg font-semibold border-2 transition-all',
              selectedAmount === amount
                ? 'border-primary bg-primary text-white'
                : 'border-gray-200 text-gray-700 hover:border-primary hover:text-primary'
            ]"
          >
            ${{ amount }}
          </button>
        </div>

        <div class="mb-8">
          <label class="block font-sans text-sm text-gray-500 mb-2">Or enter a custom amount</label>
          <div class="relative">
            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-onest text-lg">$</span>
            <input
              v-model="customAmount"
              type="number"
              min="1"
              placeholder="0.00"
              @input="selectedAmount = null"
              class="w-full border-2 border-gray-200 rounded-xl pl-8 pr-4 py-4 font-onest text-lg focus:outline-none focus:border-primary transition-colors"
            />
          </div>
        </div>

        <!-- Donation Methods -->
        <div class="flex flex-col gap-4">
          <h3 class="font-onest text-lg font-semibold text-gray-900">Choose Payment Method</h3>
          <a
            href="https://www.paypal.com"
            target="_blank"
            rel="noopener"
            class="w-full btn-yellow justify-center text-lg py-4"
          >
            🅿 Donate via PayPal
          </a>
          <a
            href="https://www.zellepay.com"
            target="_blank"
            rel="noopener"
            class="w-full btn-outline justify-center text-lg py-4"
          >
            💲 Donate via Zelle
          </a>
        </div>

        <p class="text-center text-gray-400 font-sans text-xs mt-6">
          EIN/Tax Foundation Number: Beat the Streets, Inc (EIN#27-2611129)<br/>
          Beat the Streets Inc. is a registered 501(c)(3) nonprofit organization. All donations are tax-deductible.
        </p>
      </div>
    </section>

    <!-- Impact Section -->
    <section class="bg-gray-50 py-16">
      <div class="max-w-[1280px] mx-auto px-8">
        <h2 class="section-title text-center mb-10">Your Donation Makes a Difference</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <div v-for="impact in impacts" :key="impact.amount" class="card p-8 text-center">
            <p class="font-onest text-3xl font-bold text-primary mb-2">${{ impact.amount }}</p>
            <p class="font-onest text-lg font-semibold text-gray-900 mb-3">{{ impact.title }}</p>
            <p class="text-gray-500 font-sans text-sm leading-relaxed">{{ impact.description }}</p>
          </div>
        </div>
      </div>
    </section>

    <ContactSection />
  </div>
</template>

<script setup>
import { ref } from 'vue'
import ContactSection from '@/components/ContactSection.vue'

const presetAmounts = [25, 50, 100, 250, 500, 1000]
const selectedAmount = ref(50)
const customAmount = ref('')

const impacts = [
  { amount: 25, title: 'School Supplies', description: 'Provides one student with all the school supplies they need for a full semester.' },
  { amount: 100, title: 'Tutoring Sessions', description: 'Funds 4 hours of one-on-one tutoring for a student struggling academically.' },
  { amount: 500, title: 'Vocational Training', description: 'Sponsors a youth through a full vocational training course and job placement program.' },
]
</script>
