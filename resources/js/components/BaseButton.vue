<template>
    <component
        :is="as"
        :type="type"
        :disabled="disabled"
        :class="buttonClass"
        v-bind="$attrs"
    >
        <slot />
    </component>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
    as: { type: String, default: 'button' },
    type: { type: String, default: 'button' },
    variant: { type: String, default: 'primary' }, // primary | secondary
    disabled: { type: Boolean, default: false },
})

const baseClass = 'inline-flex items-center rounded-md px-4 py-2 text-sm font-medium focus:outline-none focus:ring-2 transition-colors duration-150'

const variantClasses = {
    primary: 'bg-gray-900 text-white hover:bg-gray-800 focus:ring-gray-900/30 disabled:bg-gray-300 disabled:text-gray-500 disabled:cursor-not-allowed',
    secondary: 'border border-gray-300 bg-white text-gray-900 hover:bg-gray-50 focus:ring-gray-900/20 disabled:bg-gray-100 disabled:text-gray-400 disabled:cursor-not-allowed',
}

const buttonClass = computed(() => [
    baseClass,
    variantClasses[props.variant] || variantClasses.primary
])
</script>
