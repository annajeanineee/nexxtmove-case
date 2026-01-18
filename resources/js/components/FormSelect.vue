<template>
    <div :class="wrapperClass">
        <label v-if="label" :for="id" class="block text-xs font-medium text-gray-700">
            {{ label }}
        </label>
        <select
            :id="id"
            :class="selectClass"
            :value="modelValue"
            @change="$emit('update:modelValue', $event.target.value)"
        >
            <slot />
        </select>
    </div>
</template>

<script setup>
defineProps({
    modelValue: [String, Number],
    label: String,
    wrapperClass: String,
    id: String,
})

defineEmits(['update:modelValue'])

const selectClass = 'mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-900/20'
</script>
