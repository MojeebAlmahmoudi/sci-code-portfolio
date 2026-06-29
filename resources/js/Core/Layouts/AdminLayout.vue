<template>
    <div class="min-h-screen flex" :dir="isRtl ? 'rtl' : 'ltr'">
        <!-- Sidebar -->
        <aside class="w-64 fixed inset-y-0 z-20 bg-dark-bg/95 backdrop-blur-xl border-r border-white/10 rtl:border-r-0 rtl:border-l transition-transform duration-300 flex flex-col">
            <div class="h-20 flex items-center justify-center border-b border-white/10">
                <span class="text-xl font-bold text-white">Sci Code | Mojeeb</span>
            </div>
            
            <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
                <Link :href="route('admin.dashboard')" class="flex items-center px-4 py-3 text-gray-300 hover:text-white hover:bg-white/5 rounded-xl transition-all" :class="{'bg-primary-500/10 text-primary-400': $page.url.startsWith('/admin/dashboard')}">
                    {{ $t('admin.dashboard') }}
                </Link>
                <Link :href="route('admin.sections.index')" class="flex items-center px-4 py-3 text-gray-300 hover:text-white hover:bg-white/5 rounded-xl transition-all" :class="{'bg-primary-500/10 text-primary-400': $page.url.startsWith('/admin/sections')}">
                    {{ $t('admin.sections') }}
                </Link>
                <Link :href="route('admin.projects.index')" class="flex items-center px-4 py-3 text-gray-300 hover:text-white hover:bg-white/5 rounded-xl transition-all" :class="{'bg-primary-500/10 text-primary-400': $page.url.startsWith('/admin/projects')}">
                    {{ $t('admin.projects') }}
                </Link>
                <Link :href="route('admin.skills.index')" class="flex items-center px-4 py-3 text-gray-300 hover:text-white hover:bg-white/5 rounded-xl transition-all" :class="{'bg-primary-500/10 text-primary-400': $page.url.startsWith('/admin/skills')}">
                    {{ $t('admin.skills') }}
                </Link>
                <Link :href="route('admin.services.index')" class="flex items-center px-4 py-3 text-gray-300 hover:text-white hover:bg-white/5 rounded-xl transition-all" :class="{'bg-primary-500/10 text-primary-400': $page.url.startsWith('/admin/services')}">
                    {{ $t('admin.services') }}
                </Link>
                <Link :href="route('admin.timeline.index')" class="flex items-center px-4 py-3 text-gray-300 hover:text-white hover:bg-white/5 rounded-xl transition-all" :class="{'bg-primary-500/10 text-primary-400': $page.url.startsWith('/admin/timeline')}">
                    {{ $t('admin.timeline') }}
                </Link>
                <Link :href="route('admin.certifications.index')" class="flex items-center px-4 py-3 text-gray-300 hover:text-white hover:bg-white/5 rounded-xl transition-all" :class="{'bg-primary-500/10 text-primary-400': $page.url.startsWith('/admin/certifications')}">
                    {{ $t('admin.certifications') }}
                </Link>
                <Link :href="route('admin.testimonials.index')" class="flex items-center px-4 py-3 text-gray-300 hover:text-white hover:bg-white/5 rounded-xl transition-all" :class="{'bg-primary-500/10 text-primary-400': $page.url.startsWith('/admin/testimonials')}">
                    {{ $t('admin.testimonials') }}
                </Link>
                <Link :href="route('admin.categories.index')" class="flex items-center px-4 py-3 text-gray-300 hover:text-white hover:bg-white/5 rounded-xl transition-all" :class="{'bg-primary-500/10 text-primary-400': $page.url.startsWith('/admin/categories')}">
                    {{ $t('admin.categories') }}
                </Link>
                <Link :href="route('admin.blog.index')" class="flex items-center px-4 py-3 text-gray-300 hover:text-white hover:bg-white/5 rounded-xl transition-all" :class="{'bg-primary-500/10 text-primary-400': $page.url.startsWith('/admin/blog')}">
                    {{ $t('admin.blog') }}
                </Link>
                <Link :href="route('admin.messages.index')" class="flex items-center px-4 py-3 text-gray-300 hover:text-white hover:bg-white/5 rounded-xl transition-all" :class="{'bg-primary-500/10 text-primary-400': $page.url.startsWith('/admin/messages')}">
                    {{ $t('admin.messages') }}
                </Link>
                <Link :href="route('admin.project-requests.index')" class="flex items-center px-4 py-3 text-gray-300 hover:text-white hover:bg-white/5 rounded-xl transition-all" :class="{'bg-primary-500/10 text-primary-400': $page.url.startsWith('/admin/project-requests')}">
                    {{ $t('admin.project_requests') }}
                </Link>
                <Link :href="route('admin.newsletter.index')" class="flex items-center px-4 py-3 text-gray-300 hover:text-white hover:bg-white/5 rounded-xl transition-all" :class="{'bg-primary-500/10 text-primary-400': $page.url.startsWith('/admin/newsletter')}">
                    {{ $t('admin.newsletter') }}
                </Link>
                <Link :href="route('admin.analytics.index')" class="flex items-center px-4 py-3 text-gray-300 hover:text-white hover:bg-white/5 rounded-xl transition-all" :class="{'bg-primary-500/10 text-primary-400': $page.url.startsWith('/admin/analytics')}">
                    {{ $t('admin.analytics') }}
                </Link>
                <Link :href="route('admin.activity-log.index')" class="flex items-center px-4 py-3 text-gray-300 hover:text-white hover:bg-white/5 rounded-xl transition-all" :class="{'bg-primary-500/10 text-primary-400': $page.url.startsWith('/admin/activity-log')}">
                    {{ $t('admin.activity_log') }}
                </Link>
                <Link :href="route('admin.resume.index')" class="flex items-center px-4 py-3 text-gray-300 hover:text-white hover:bg-white/5 rounded-xl transition-all" :class="{'bg-primary-500/10 text-primary-400': $page.url.startsWith('/admin/resume')}">
                    {{ $t('admin.resume') }}
                </Link>
                <Link :href="route('admin.settings.index')" class="flex items-center px-4 py-3 text-gray-300 hover:text-white hover:bg-white/5 rounded-xl transition-all" :class="{'bg-primary-500/10 text-primary-400': $page.url.startsWith('/admin/settings')}">
                    {{ $t('admin.settings') }}
                </Link>
            </nav>

            <div class="p-4 border-t border-white/10 flex flex-col space-y-2">
                <LanguageSwitcher />
                <button @click="logout" class="flex items-center px-4 py-2 w-full text-left text-red-400 hover:text-red-300 hover:bg-red-500/10 rounded-xl transition-all">
                    {{ $t('admin.logout') }}
                </button>
            </div>
        </aside>

        <!-- Main Wrapper -->
        <div class="flex-1 ml-64 rtl:ml-0 rtl:mr-64 flex flex-col min-h-screen">
            <!-- Topbar -->
            <header class="h-20 sticky top-0 z-10 bg-dark-bg/80 backdrop-blur-lg border-b border-white/10 flex items-center justify-between px-8">
                <h1 class="text-xl font-semibold text-white">Dashboard</h1>
                
                <div class="flex items-center space-x-4 rtl:space-x-reverse">
                    <button @click="switchLocale(currentLocale === 'en' ? 'ar' : 'en')" class="text-sm font-medium text-gray-400 hover:text-white transition-colors">
                        {{ currentLocale === 'en' ? 'عربي' : 'English' }}
                    </button>
                    <div class="w-10 h-10 rounded-full bg-primary-600/20 border border-primary-500/30 flex items-center justify-center text-primary-400 font-bold">
                        A
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-8">
                <slot />
            </main>
        </div>
    </div>
</template>

<script setup>
import { useLocale } from '../Composables/useLocale';
import LanguageSwitcher from '../Components/LanguageSwitcher.vue';
import { router, Link } from '@inertiajs/vue3';

const { currentLocale, isRtl, switchLocale } = useLocale();

const logout = () => {
    router.post('/logout');
};
</script>
