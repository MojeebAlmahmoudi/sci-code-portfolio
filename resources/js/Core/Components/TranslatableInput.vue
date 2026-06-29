<template>
    <div class="space-y-2">
        <div class="flex items-center space-x-2 rtl:space-x-reverse mb-2">
            <button 
                type="button" 
                v-for="locale in locales" 
                :key="locale"
                @click="activeLocale = locale"
                class="px-3 py-1 text-xs font-medium rounded-md transition-colors"
                :class="activeLocale === locale ? 'bg-primary-500 text-white' : 'bg-white/5 text-gray-400 hover:bg-white/10 hover:text-white'"
            >
                {{ locale.toUpperCase() }}
            </button>
        </div>
        
        <div v-for="locale in locales" :key="`input-${locale}`" v-show="activeLocale === locale">
            <input 
                :type="type"
                v-model="modelValue[locale]"
                class="w-full bg-white/5 border border-white/10 rounded-lg px-4 py-2 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-primary-500/50"
                :placeholder="placeholder ? `${placeholder} (${locale})` : ''"
                :dir="locale === 'ar' ? 'rtl' : 'ltr'"
                @input="emitUpdate"
            >
        </div>
    </div>
</template>

<script setup>
import { ref, watch, onMounted } from 'vue';

const props = defineProps({
    modelValue: {
        type: Object,
        default: () => ({ en: '', ar: '' })
    },
    type: {
        type: String,
        default: 'text'
    },
    placeholder: {
        type: String,
        default: ''
    }
});

const emit = defineEmits(['update:modelValue']);

const locales = ['en', 'ar'];
const activeLocale = ref('en');

// Ensure modelValue has both keys
onMounted(() => {
    const val = { ...props.modelValue };
    let changed = false;
    if (typeof val !== 'object' || val === null) {
        // if it comes as a string somehow
        emit('update:modelValue', { en: val || '', ar: val || '' });
    } else {
        if (!val.en) { val.en = ''; changed = true; }
        if (!val.ar) { val.ar = ''; changed = true; }
        if (changed) emit('update:modelValue', val);
    }
});

const emitUpdate = () => {
    emit('update:modelValue', { ...props.modelValue });
};
</script>
