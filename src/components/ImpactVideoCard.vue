<template>
  <button
    type="button"
    class="group relative h-[219px] w-full overflow-hidden rounded-xl bg-white shadow-[0px_4px_6px_-1px_rgba(0,0,0,0.1),0px_2px_4px_-2px_rgba(0,0,0,0.1)] text-left"
  >
    <img
      :src="image"
      :alt="title"
      class="absolute inset-0 h-[118%] w-full max-w-none object-cover top-[-9%]"
    />
    <span class="absolute inset-0 flex items-center justify-center bg-black/40">
      <span
        class="flex size-16 items-center justify-center rounded-full bg-white/30 pl-1 transition-colors group-hover:bg-white/40"
      >
        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
          <polygon points="5,3 19,12 5,21" />
        </svg>
      </span>
    </span>
    <span
      class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/80 to-transparent p-4"
    >
      <span class="text-base font-semibold text-white leading-6">{{ title }}</span>
    </span>
  </button>
</template>

<script setup>
defineProps({
  title: { type: String, required: true },
  image: { type: String, required: true },
})
</script>
