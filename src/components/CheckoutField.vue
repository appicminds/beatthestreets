<template>
  <div>
    <label class="block text-sm font-medium text-[#374151] mb-2 font-sans">
      {{ label }}
    </label>
    <input
      :type="type"
      :value="modelValue"
      :required="required"
      :placeholder="placeholder"
      class="w-full h-[52px] border border-[#e5e7eb] rounded-xl px-4 text-sm font-sans text-[#121212] placeholder:text-gray-400 focus:outline-none focus:border-primary"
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
})

defineEmits(['update:modelValue'])
</script>
