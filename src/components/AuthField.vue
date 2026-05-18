<template>
  <div class="flex flex-col gap-2">
    <label class="text-sm font-medium text-[#374151] font-sans">
      {{ label }}
    </label>
    <input
      :type="type"
      :value="modelValue"
      :required="required"
      :placeholder="placeholder"
      :autocomplete="autocomplete"
      class="h-[52px] w-full rounded-xl border border-[#e5e7eb] px-4 text-base font-sans text-[#121212] placeholder:text-[#737373]/60 focus:outline-none focus:border-primary"
      @input="$emit('update:modelValue', $event.target.value)"
    />
  </div>
</template>

<script setup>
defineProps({
  label: { type: String, required: true },
  modelValue: { type: String, default: '' },
  type: { type: String, default: 'text' },
  placeholder: { type: String, default: '' },
  required: { type: Boolean, default: false },
  autocomplete: { type: String, default: '' },
})

defineEmits(['update:modelValue'])
</script>
