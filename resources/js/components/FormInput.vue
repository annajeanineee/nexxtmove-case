<template>
    <div :class="wrapperClass">
        <label v-if="label" :for="id" class="block text-xs font-medium text-gray-700">
            {{ label }}
        </label>
        <input
            :id="id"
            :type="type"
            :placeholder="placeholder"
            :min="min"
            :class="inputClass"
            :value="modelValue"
            @input="$emit('update:modelValue', type === 'number' ? Number($event.target.value) : $event.target.value)"
        />
    </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
    modelValue: [String, Number],
    label: String,
    type: { type: String, default: 'text' },
    placeholder: String,
    min: [String, Number],
    wrapperClass: String,
    id: String,
})

defineEmits(['update:modelValue'])

const inputClass = 'mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-900/20'
</script>
