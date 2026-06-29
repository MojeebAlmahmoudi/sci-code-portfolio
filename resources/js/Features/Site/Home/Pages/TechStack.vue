<template>
    <SiteLayout>
        <Head :title="`${$t('site.tech_stack_title')} | Sci Code`" />

        <div class="max-w-6xl mx-auto px-4 py-16 sm:px-6 lg:px-8">
            <!-- Header Section -->
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h1 class="text-4xl sm:text-5xl font-extrabold text-white mb-6 tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-primary-400 to-secondary-400">
                    {{ $t('site.tech_stack_title') }}
                </h1>
                <p class="text-lg text-gray-400 leading-relaxed">
                    {{ $t('site.tech_stack_desc') }}
                </p>
            </div>

            <!-- Categories Grid -->
            <div class="space-y-12">
                <div v-for="category in techCategories" :key="category.key" class="space-y-6">
                    <h2 class="text-2xl font-bold text-white border-b border-white/10 pb-3 flex items-center justify-between">
                        <span>{{ $t(category.key) }}</span>
                        <span class="text-xs text-primary-400 font-mono font-normal">{{ category.items.length }} Tools</span>
                    </h2>
                    
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                        <div 
                            v-for="tech in category.items" 
                            :key="tech.name" 
                            class="p-5 bg-white/5 border border-white/5 rounded-2xl flex flex-col items-center justify-center text-center hover:bg-white/10 hover:border-white/10 transition-all duration-300 group hover:-translate-y-1"
                        >
                            <span class="text-3xl mb-3 group-hover:scale-110 transition-transform duration-300">{{ tech.icon }}</span>
                            <span class="text-sm font-semibold text-white group-hover:text-primary-400 transition-colors">{{ tech.name }}</span>
                            <span class="text-xs text-gray-500 mt-1">{{ tech.level }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CTA Section -->
            <div class="mt-24 p-8 sm:p-12 rounded-3xl bg-gradient-to-br from-white/5 to-white/[0.02] border border-white/10 relative overflow-hidden text-center max-w-4xl mx-auto">
                <div class="absolute inset-0 bg-gradient-to-r from-primary-500/10 to-secondary-500/10 blur-xl pointer-events-none"></div>
                <h3 class="text-2xl sm:text-3xl font-bold text-white mb-4">
                    {{ $t('site.tech_stack_cta_title') }}
                </h3>
                <p class="text-gray-400 max-w-lg mx-auto mb-8 text-sm sm:text-base">
                    {{ $t('site.tech_stack_cta_desc') }}
                </p>
                <Link 
                    :href="route('start-project')" 
                    class="inline-flex items-center justify-center px-8 py-3.5 text-base font-semibold rounded-2xl bg-gradient-to-r from-primary-500 to-secondary-500 hover:from-primary-600 hover:to-secondary-600 text-white shadow-lg shadow-primary-500/25 hover:shadow-primary-500/35 hover:-translate-y-0.5 transition-all duration-200"
                >
                    {{ $t('nav.start_project') }}
                </Link>
            </div>
        </div>
    </SiteLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import SiteLayout from '../../../../Core/Layouts/SiteLayout.vue';

const techCategories = [
    {
        key: 'site.backend_frameworks',
        items: [
            { name: 'Laravel', icon: '🌶️', level: 'Expert' },
            { name: 'PHP', icon: '🐘', level: 'Expert' },
            { name: 'Node.js', icon: '🟢', level: 'Advanced' },
            { name: 'Express', icon: '🚂', level: 'Advanced' },
            { name: 'Composer', icon: '🎼', level: 'Expert' },
        ]
    },
    {
        key: 'site.frontend_ui',
        items: [
            { name: 'Vue 3', icon: '🟢', level: 'Expert' },
            { name: 'Tailwind CSS', icon: '🎨', level: 'Expert' },
            { name: 'Inertia.js', icon: '🔌', level: 'Expert' },
            { name: 'Alpine.js', icon: '🚀', level: 'Advanced' },
            { name: 'JavaScript (ES6+)', icon: '💛', level: 'Expert' },
        ]
    },
    {
        key: 'site.databases_cache',
        items: [
            { name: 'MySQL', icon: '🐬', level: 'Expert' },
            { name: 'PostgreSQL', icon: '🐘', level: 'Advanced' },
            { name: 'SQLite', icon: '📁', level: 'Expert' },
            { name: 'Redis', icon: '🔴', level: 'Advanced' },
        ]
    },
    {
        key: 'site.ai_cloud',
        items: [
            { name: 'OpenAI API', icon: '🧠', level: 'Advanced' },
            { name: 'LangChain', icon: '🦜', level: 'Intermediate' },
            { name: 'AWS S3', icon: '☁️', level: 'Advanced' },
            { name: 'Docker', icon: '🐳', level: 'Advanced' },
            { name: 'GitHub Actions', icon: '🤖', level: 'Advanced' },
        ]
    }
];
</script>
