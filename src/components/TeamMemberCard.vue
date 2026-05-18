<template>
  <article
    class="flex flex-col overflow-hidden rounded-xl border border-[#eaeaea] bg-white shadow-[0px_10px_15px_-3px_rgba(0,0,0,0.07)]"
  >
    <div
      class="relative h-[230px] overflow-hidden"
      :style="{ backgroundColor: headerBg }"
    >
      <img
        :src="photo"
        :alt="name"
        class="absolute bottom-0 left-1/2 max-h-[220px] w-auto max-w-[85%] -translate-x-1/2 object-contain object-bottom"
      />
    </div>
    <div class="flex flex-col gap-6 p-4">
      <div>
        <h3 class="font-serif text-xl italic leading-[30px] text-[#282828]">
          {{ name }}
        </h3>
        <p class="mt-1 font-sans text-sm leading-[22px] text-[#3e3e59]">
          {{ role }}
        </p>
      </div>
      <div class="flex flex-wrap gap-2.5">
        <a
          href="https://www.facebook.com"
          target="_blank"
          rel="noopener noreferrer"
          :aria-label="`${name} on Facebook`"
          class="flex size-9 items-center justify-center rounded-full bg-[#f2f4f7] text-[#3e3e59] transition-colors hover:bg-primary/10 hover:text-primary"
        >
          <svg class="size-[18px]" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
        </a>
        <a
          href="https://www.instagram.com"
          target="_blank"
          rel="noopener noreferrer"
          :aria-label="`${name} on Instagram`"
          class="flex size-9 items-center justify-center rounded-full bg-[#f2f4f7] text-[#3e3e59] transition-colors hover:bg-primary/10 hover:text-primary"
        >
          <svg class="size-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/></svg>
        </a>
        <a
          href="https://twitter.com"
          target="_blank"
          rel="noopener noreferrer"
          :aria-label="`${name} on Twitter`"
          class="flex size-9 items-center justify-center rounded-full bg-[#f2f4f7] text-[#3e3e59] transition-colors hover:bg-primary/10 hover:text-primary"
        >
          <svg class="size-[18px]" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
        </a>
        <a
          href="https://www.linkedin.com"
          target="_blank"
          rel="noopener noreferrer"
          :aria-label="`${name} on LinkedIn`"
          class="flex size-9 items-center justify-center rounded-full bg-[#f2f4f7] text-[#3e3e59] transition-colors hover:bg-primary/10 hover:text-primary"
        >
          <svg class="size-[18px]" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/></svg>
        </a>
        <a
          href="https://www.youtube.com"
          target="_blank"
          rel="noopener noreferrer"
          :aria-label="`${name} on YouTube`"
          class="flex size-9 items-center justify-center rounded-full bg-[#f2f4f7] text-[#3e3e59] transition-colors hover:bg-primary/10 hover:text-primary"
        >
          <svg class="size-[18px]" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
        </a>
      </div>
    </div>
  </article>
</template>

<script setup>
defineProps({
  name: { type: String, required: true },
  role: { type: String, required: true },
  photo: { type: String, required: true },
  headerBg: { type: String, default: '#bae7ff' },
})
</script>
