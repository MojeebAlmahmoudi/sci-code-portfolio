<template>
    <div>
        <label v-if="label" :for="id" class="block text-sm font-medium text-gray-300 mb-1">
            {{ label }}
        </label>
        <div class="relative">
            <div v-if="$slots.icon" class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                <slot name="icon" />
            </div>
            <input 
                :id="id"
                :type="type" 
                :value="modelValue"
                @input="$emit('update:modelValue', $event.target.value)"
                class="glass-input"
                :class="{ 'pl-10': $slots.icon, 'border-red-500/50 focus:border-red-500/50 focus:ring-red-500/50': error }"
                :placeholder="placeholder"
                :required="required"
                :disabled="disabled"
            >
        </div>
        <p v-if="error" class="mt-1 text-sm text-red-400">{{ error }}</p>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    id: {
        type: String,
        default: () => `input-${Math.random().toString(36).substr(2, 9)}`
    },
    modelValue: {
        type: [String, Number],
        default: ''
    },
    label: {
        type: String,
        default: ''
    },
    type: {
        type: String,
        default: 'text'
    },
    placeholder: {
        type: String,
        default: ''
    },
    error: {
        type: String,
        default: ''
    },
    required: {
        type: Boolean,
        default: false
    },
    disabled: {
        type: Boolean,
        default: false
    }
});

defineEmits(['update:modelValue']);
</script>
