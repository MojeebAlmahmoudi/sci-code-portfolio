<template>
    <div class="glass-card overflow-hidden">
        <div v-if="$slots.header" class="px-6 py-4 border-b border-white/10 bg-white/[0.02]">
            <slot name="header" />
        </div>
        
        <div class="p-6">
            <slot />
        </div>
        
        <div v-if="$slots.footer" class="px-6 py-4 border-t border-white/10 bg-white/[0.02]">
            <slot name="footer" />
        </div>
    </div>
</template>
