<template>
  <footer class="bg-footer-dark text-white">
    <div class="max-w-[1280px] mx-auto px-[70px] py-16">
      <!-- Top Section -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 pb-12 border-b border-gray-800">
        <!-- Logo & Description -->
        <div class="flex flex-col gap-6">
          <img
            :src="siteAssets.logoFooter"
            alt="Beat the Streets, Inc."
            class="h-11 w-auto object-contain object-left"
          />
          <p class="text-[#d1d5db] text-base leading-relaxed font-sans">
            Empowering at-risk youth and young adults through free educational support, vocational training, and life skills workshops.
          </p>
          <!-- Social Icons -->
          <div class="flex gap-2">
            <a href="https://www.facebook.com" target="_blank" rel="noopener" aria-label="Facebook"
              class="bg-social-bg w-10 h-10 rounded-lg flex items-center justify-center hover:bg-gray-700 transition-colors">
              <svg class="w-5 h-5 fill-white" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
            </a>
            <a href="https://www.instagram.com" target="_blank" rel="noopener" aria-label="Instagram"
              class="bg-social-bg w-10 h-10 rounded-lg flex items-center justify-center hover:bg-gray-700 transition-colors">
              <svg class="w-5 h-5 stroke-white fill-none" viewBox="0 0 24 24" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
            </a>
            <a href="https://www.linkedin.com" target="_blank" rel="noopener" aria-label="LinkedIn"
              class="bg-social-bg w-10 h-10 rounded-lg flex items-center justify-center hover:bg-gray-700 transition-colors">
              <svg class="w-5 h-5 fill-white" viewBox="0 0 24 24"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/></svg>
            </a>
            <a href="https://www.youtube.com" target="_blank" rel="noopener" aria-label="YouTube"
              class="bg-social-bg w-10 h-10 rounded-lg flex items-center justify-center hover:bg-gray-700 transition-colors">
              <svg class="w-5 h-5 fill-white" viewBox="0 0 24 24"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-1.96C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 1.96A29 29 0 0 0 1 12a29 29 0 0 0 .46 5.58A2.78 2.78 0 0 0 3.4 19.54C5.12 20 12 20 12 20s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-1.96A29 29 0 0 0 23 12a29 29 0 0 0-.46-5.58z"/><polygon points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02" class="fill-[#11141a]"/></svg>
            </a>
          </div>
        </div>

        <!-- Quick Links -->
        <div>
          <h3 class="font-serif text-[22px] text-white mb-6 italic leading-7">Quick Links</h3>
          <ul class="flex flex-col gap-3">
            <li><RouterLink to="/programs/educational" class="text-[#d1d5db] hover:text-white transition-colors font-sans text-sm">Our Services</RouterLink></li>
            <li><RouterLink to="/about" class="text-[#d1d5db] hover:text-white transition-colors font-sans text-sm">About Us</RouterLink></li>
            <li><RouterLink to="/" class="text-[#d1d5db] hover:text-white transition-colors font-sans text-sm">Our Impact</RouterLink></li>
            <li><RouterLink to="/#contact" class="text-[#d1d5db] hover:text-white transition-colors font-sans text-sm">Contact</RouterLink></li>
          </ul>
        </div>

        <!-- Contact Info -->
        <div>
          <h3 class="font-serif text-[22px] text-white mb-6 italic leading-7">Contact Info</h3>
          <ul class="flex flex-col gap-4">
            <li class="flex items-center gap-3 text-[#d1d5db] text-sm font-sans">
              <svg class="w-5 h-5 text-primary shrink-0 fill-none stroke-current" viewBox="0 0 24 24" stroke-width="2">
                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 9.91a16 16 0 0 0 6 6l1.27-.85a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>
              </svg>
              <a href="tel:+19254812104" class="hover:text-white transition-colors">(925) 481-2104</a>
            </li>
            <li class="flex items-center gap-3 text-[#d1d5db] text-sm font-sans">
              <svg class="w-5 h-5 text-primary shrink-0 fill-none stroke-current" viewBox="0 0 24 24" stroke-width="2">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                <polyline points="22,6 12,13 2,6"/>
              </svg>
              <a href="mailto:info@beatthestreetsca.org" class="hover:text-white transition-colors">info@beatthestreetsca.org</a>
            </li>
            <li class="flex items-start gap-3 text-[#d1d5db] text-sm font-sans">
              <svg class="w-5 h-5 text-primary shrink-0 mt-0.5 fill-none stroke-current" viewBox="0 0 24 24" stroke-width="2">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                <circle cx="12" cy="10" r="3"/>
              </svg>
              <span>Somerville Towne Center Mall<br />Antioch, CA 94509</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- Bottom Bar -->
      <div class="flex flex-col sm:flex-row items-center justify-between pt-6 gap-2">
        <p class="text-gray-500 text-sm font-sans">© 2026 Beat The Streets Inc. All rights reserved.</p>
        <p class="text-gray-500 text-sm font-sans">Empowering youth since 2005</p>
      </div>
    </div>
  </footer>
</template>

<script setup>
import { siteAssets } from '@/data/siteAssets.js'
</script>
