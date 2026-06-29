<template>
    <div class="min-h-screen relative flex flex-col selection:bg-primary-500 selection:text-white" :dir="isRtl ? 'rtl' : 'ltr'">
        <!-- Global Background Elements -->
        <div class="fixed inset-0 pointer-events-none z-[-1]">
            <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] rounded-full bg-primary-600/10 blur-[120px]"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] rounded-full bg-secondary-500/10 blur-[120px]"></div>
        </div>

        <!-- Navigation Bar -->
        <nav class="sticky top-0 z-50 w-full backdrop-blur-xl bg-dark-bg/70 border-b border-white/10 transition-all duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <!-- Logo -->
                    <div class="flex-shrink-0 flex items-center">
                        <a href="/" class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-primary-400 to-secondary-400">
                            {{ $page.props.appName || 'Sci Code | Mojeeb' }}
                        </a>
                    </div>

                    <!-- Desktop Menu -->
                    <div class="hidden md:flex items-center space-x-6 rtl:space-x-reverse">
                        <Link href="/" class="text-gray-300 hover:text-white transition-colors duration-200">{{ $t('nav.home') }}</Link>
                        <a href="/#about" class="text-gray-300 hover:text-white transition-colors duration-200">{{ $t('nav.about') }}</a>
                        <a href="/#projects" class="text-gray-300 hover:text-white transition-colors duration-200">{{ $t('nav.projects') }}</a>
                        <Link href="/tech-stack" class="text-gray-300 hover:text-white transition-colors duration-200">{{ $t('nav.tech_stack') }}</Link>
                        <Link href="/resources" class="text-gray-300 hover:text-white transition-colors duration-200">{{ $t('nav.resources') }}</Link>
                        <a href="/#contact" class="text-gray-300 hover:text-white transition-colors duration-200">{{ $t('nav.contact') }}</a>
                        
                        <div class="flex items-center space-x-3 rtl:space-x-reverse border-l border-white/10 pl-4 rtl:pl-0 rtl:pr-4 rtl:border-l-0 rtl:border-r">
                            <!-- Theme Toggle & Lang -->
                            <button @click="toggleTheme" class="p-1.5 rounded-lg text-gray-400 hover:text-white hover:bg-white/5 transition-all">
                                <span v-if="theme === 'dark'">🌞</span>
                                <span v-else>🌙</span>
                            </button>
                            <button @click="switchLocale(currentLocale === 'en' ? 'ar' : 'en')" class="p-1.5 rounded-lg text-xs font-semibold text-gray-400 hover:text-white hover:bg-white/5 transition-all uppercase">
                                {{ currentLocale === 'en' ? 'ع' : 'EN' }}
                            </button>
                            
                            <a :href="'mailto:' + ($page.props.settings?.contact_email || 'contact@portfolio.com')" class="text-xs font-semibold text-gray-400 hover:text-white bg-white/5 px-2.5 py-1.5 rounded-lg hover:bg-white/10 transition-colors flex items-center gap-1">
                                ✉️ {{ currentLocale === 'en' ? 'Email' : 'البريد' }}
                            </a>
                        </div>

                        <!-- Main CTA: Start Your Project -->
                        <Link :href="route('start-project')" class="inline-flex items-center justify-center px-4 py-2 text-sm font-semibold rounded-xl bg-gradient-to-r from-primary-500 to-secondary-500 hover:from-primary-600 hover:to-secondary-600 text-white shadow-lg shadow-primary-500/25 hover:shadow-primary-500/35 hover:-translate-y-0.5 transition-all duration-200">
                            {{ $t('nav.start_project') }}
                        </Link>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="flex-grow w-full relative">
            <slot />
        </main>

        <!-- Footer -->
        <footer class="mt-auto border-t border-white/10 backdrop-blur-lg bg-dark-bg/50 pt-12 pb-8 relative z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8 items-center">
                    <div>
                        <h3 class="text-xl font-bold text-white mb-2">{{ $t('site.newsletter_heading') }}</h3>
                        <p class="text-gray-400">{{ $t('site.newsletter_subheading') }}</p>
                    </div>
                    <div>
                        <form @submit.prevent="submitNewsletter" class="flex flex-col sm:flex-row gap-2">
                            <input v-model="newsletterForm.email" type="email" :placeholder="$t('site.email_placeholder')" class="flex-1 bg-black/20 border border-white/10 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-primary-500/50" required>
                            <button type="submit" class="glass-button-primary px-6 py-3 whitespace-nowrap" :disabled="newsletterForm.processing">
                                {{ newsletterForm.processing ? $t('site.subscribing') : $t('site.subscribe') }}
                            </button>
                        </form>
                        <p v-if="newsletterForm.recentlySuccessful" class="text-green-400 text-sm mt-2">{{ $t('site.subscribed_success') }}</p>
                        <p v-if="newsletterForm.errors.email" class="text-red-400 text-sm mt-2">{{ newsletterForm.errors.email }}</p>
                    </div>
                </div>
                <div class="border-t border-white/10 pt-8 text-center text-gray-500 text-sm">
                    <p>&copy; {{ new Date().getFullYear() }} {{ $page.props.appName }}. {{ $t('site.all_rights_reserved') }}</p>
                </div>
            </div>
        </footer>
    </div>
</template>

<script setup>
import { useTheme } from '../Composables/useTheme';
import { useLocale } from '../Composables/useLocale';
import LanguageSwitcher from '../Components/LanguageSwitcher.vue';
import { Link, useForm } from '@inertiajs/vue3';

const { theme, toggleTheme } = useTheme();
const { currentLocale, isRtl, switchLocale } = useLocale();

const newsletterForm = useForm({
    email: ''
});

const submitNewsletter = () => {
    newsletterForm.post(route('newsletter.subscribe'), {
        preserveScroll: true,
        onSuccess: () => newsletterForm.reset()
    });
};
</script>
