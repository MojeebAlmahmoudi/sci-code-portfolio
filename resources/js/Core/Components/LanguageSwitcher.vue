<template>
    <button 
        @click="toggleLanguage" 
        class="flex items-center space-x-2 rtl:space-x-reverse px-3 py-2 text-sm font-medium text-gray-300 hover:text-white hover:bg-white/5 rounded-lg transition-colors"
        :aria-label="currentLocale === 'ar' ? 'Switch to English' : 'التبديل للعربية'"
    >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129" />
        </svg>
        <span>{{ currentLocale === 'ar' ? 'English' : 'العربية' }}</span>
    </button>
</template>

<script setup>
import { useLocale } from '../Composables/useLocale';

const { currentLocale, switchLocale } = useLocale();

const toggleLanguage = () => {
    const newLocale = currentLocale.value === 'ar' ? 'en' : 'ar';
    switchLocale(newLocale);
};
</script>
