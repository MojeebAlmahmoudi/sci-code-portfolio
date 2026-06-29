<template>
    <div class="min-h-screen flex items-center justify-center relative p-4" :dir="isRtl ? 'rtl' : 'ltr'">
        <!-- Background Effects -->
        <div class="fixed inset-0 pointer-events-none z-[-1]">
            <div class="absolute top-1/4 left-1/4 w-[50%] h-[50%] rounded-full bg-primary-600/20 blur-[150px]"></div>
        </div>

        <div class="w-full max-w-md glass-panel p-8">
            <!-- Logo -->
            <div class="text-center mb-8">
                <a href="/" class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-primary-400 to-secondary-400">
                    Sci Code | Mojeeb
                </a>
            </div>

            <slot />
        </div>
    </div>
</template>

<script setup>
import { useLocale } from '../Composables/useLocale';

const { isRtl } = useLocale();
</script>
