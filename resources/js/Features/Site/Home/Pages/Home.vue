<template>
    <SiteLayout>
        <Head title="Personal Tech Platform | المنصة التقنية الشخصية" />
        
        <!-- Hero Section -->
        <section id="hero" class="relative min-h-[90vh] flex items-center justify-center pt-24 pb-16 overflow-hidden">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full text-center space-y-8">
                <div class="inline-block px-4 py-1.5 rounded-full bg-white/5 border border-white/10 backdrop-blur-md">
                    <span class="text-xs font-semibold text-primary-400 tracking-wider uppercase">
                        {{ settings?.site_name || 'Sci Code | Mojeeb' }} — Personal Tech Brand
                    </span>
                </div>
                
                <h1 class="text-5xl md:text-7xl font-extrabold text-white tracking-tight leading-tight bg-clip-text text-transparent bg-gradient-to-b from-white to-gray-400">
                    {{ $tVar(sections?.hero?.title) || 'Sci Code | Mojeeb' }}
                </h1>
                
                <p class="text-lg md:text-xl text-gray-400 max-w-3xl mx-auto leading-relaxed" v-html="$tVar(sections?.hero?.content) || ''"></p>
                
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4 max-w-md mx-auto">
                    <Link 
                        :href="route('start-project')" 
                        class="w-full inline-flex justify-center py-4 px-8 bg-gradient-to-r from-primary-500 to-secondary-500 hover:from-primary-600 hover:to-secondary-600 text-white rounded-2xl text-base font-bold shadow-lg shadow-primary-500/25 hover:shadow-primary-500/35 hover:-translate-y-0.5 transition-all duration-200"
                    >
                        {{ $t('nav.start_project') }}
                    </Link>
                    <a 
                        href="#projects" 
                        class="w-full inline-flex justify-center py-4 px-8 bg-white/5 hover:bg-white/10 border border-white/10 text-white rounded-2xl text-base font-semibold transition-all duration-200"
                    >
                        {{ $t('site.view_portfolio') }}
                    </a>
                </div>
            </div>
            <!-- Decorative background blur -->
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-primary-600/10 blur-[130px] rounded-full pointer-events-none"></div>
        </section>

        <!-- Stats Section (Achievements) -->
        <section class="py-12 border-y border-white/5 bg-white/[0.01]">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                    <div class="space-y-1">
                        <span class="text-4xl sm:text-5xl font-extrabold text-white font-mono bg-clip-text text-transparent bg-gradient-to-r from-primary-400 to-secondary-400">5+</span>
                        <span class="text-xs text-gray-500 block uppercase font-semibold">{{ $t('site.stats_experience') }}</span>
                    </div>
                    <div class="space-y-1">
                        <span class="text-4xl sm:text-5xl font-extrabold text-white font-mono bg-clip-text text-transparent bg-gradient-to-r from-primary-400 to-secondary-400">50+</span>
                        <span class="text-xs text-gray-500 block uppercase font-semibold">{{ $t('site.stats_projects') }}</span>
                    </div>
                    <div class="space-y-1">
                        <span class="text-4xl sm:text-5xl font-extrabold text-white font-mono bg-clip-text text-transparent bg-gradient-to-r from-primary-400 to-secondary-400">15+</span>
                        <span class="text-xs text-gray-500 block uppercase font-semibold">{{ $t('site.stats_technologies') }}</span>
                    </div>
                    <div class="space-y-1">
                        <span class="text-4xl sm:text-5xl font-extrabold text-white font-mono bg-clip-text text-transparent bg-gradient-to-r from-primary-400 to-secondary-400">99%</span>
                        <span class="text-xs text-gray-500 block uppercase font-semibold">{{ $t('site.stats_satisfaction') }}</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="py-24 relative border-b border-white/5" v-if="sections?.about">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                    <div class="space-y-6">
                        <h2 class="text-3xl sm:text-4xl font-bold text-white tracking-tight">
                            {{ $tVar(sections?.about?.title) || '' }}
                        </h2>
                        <div class="prose prose-invert text-gray-400 leading-relaxed" v-html="$tVar(sections?.about?.content)"></div>
                        
                        <div class="pt-4">
                            <Link href="/tech-stack" class="inline-flex items-center gap-2 text-sm font-semibold text-primary-400 hover:text-white transition-colors">
                                {{ $t('site.view_tech_stack') }} &rarr;
                            </Link>
                        </div>
                    </div>
                    <div class="relative">
                        <div class="aspect-video sm:aspect-square rounded-3xl overflow-hidden bg-white/5 border border-white/10 flex items-center justify-center relative group">
                            <template v-if="sections?.about?.image">
                                <img 
                                    :src="'/storage/' + sections.about.image" 
                                    :alt="sections.about.settings?.image_alt || $tVar(sections.about.title)" 
                                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                />
                                <div v-if="sections.about.settings?.image_caption" class="absolute bottom-0 inset-x-0 bg-black/60 backdrop-blur-sm p-3 text-xs text-gray-300 text-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    {{ sections.about.settings.image_caption }}
                                </div>
                            </template>
                            <template v-else>
                                <!-- High-quality professional tech placeholder illustration -->
                                <div class="w-full h-full bg-gradient-to-br from-primary-600/20 to-secondary-600/20 flex flex-col items-center justify-center p-8 text-center space-y-4">
                                    <div class="w-20 h-20 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-4xl shadow-inner">
                                        💻
                                    </div>
                                    <div>
                                        <h4 class="text-white font-bold text-lg">{{ settings?.site_name || 'Sci Code | Mojeeb' }}</h4>
                                        <p class="text-gray-400 text-xs mt-1">Software Engineer & Tech Creator</p>
                                    </div>
                                    <div class="flex gap-1.5 justify-center">
                                        <span class="w-2 h-2 rounded-full bg-primary-500 animate-pulse"></span>
                                        <span class="w-2 h-2 rounded-full bg-secondary-500 animate-pulse" style="animation-delay: 0.2s"></span>
                                        <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse" style="animation-delay: 0.4s"></span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Services Section -->
        <section id="services" class="py-24 relative border-b border-white/5 bg-white/[0.01]" v-if="services && services.length > 0">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
                    <h2 class="text-3xl sm:text-4xl font-bold text-white tracking-tight">
                        {{ $tVar(sections?.services?.title) || $t('admin.services') }}
                    </h2>
                    <p class="text-gray-400 text-sm sm:text-base" v-html="$tVar(sections?.services?.content) || ''"></p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div v-for="service in services" :key="service.id" class="p-8 bg-white/5 border border-white/10 rounded-3xl hover:bg-white/10 hover:border-white/20 transition-all duration-300 flex flex-col justify-between group">
                        <div>
                            <span class="text-3xl mb-6 block">{{ service.icon || '🚀' }}</span>
                            <h3 class="text-xl font-bold text-white mb-3 group-hover:text-primary-400 transition-colors">{{ $tVar(service.title) }}</h3>
                            <p class="text-sm text-gray-400 mb-6 line-clamp-3 leading-relaxed">{{ $tVar(service.description) }}</p>
                        </div>
                        <div class="pt-6 border-t border-white/5 mt-auto flex items-center justify-between">
                            <span v-if="service.starting_price" class="text-xs text-gray-500 font-mono">From ${{ Number(service.starting_price).toLocaleString() }}</span>
                            <!-- Link to dynamic service detail page -->
                            <Link :href="route('services.show', service.slug || 'web-development')" class="text-xs font-semibold text-primary-400 hover:text-white">
                                {{ $t('site.view_details') }} &rarr;
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Projects Section -->
        <section id="projects" class="py-24 relative border-b border-white/5" v-if="projects && projects.length > 0">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
                    <h2 class="text-3xl sm:text-4xl font-bold text-white tracking-tight">
                        {{ $tVar(sections?.projects?.title) || $t('admin.projects') }}
                    </h2>
                    <p class="text-gray-400 text-sm sm:text-base" v-html="$tVar(sections?.projects?.content) || ''"></p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div v-for="project in projects" :key="project.id" class="p-4 bg-white/5 border border-white/10 rounded-3xl hover:border-white/20 transition-all duration-300 group">
                        <div class="aspect-video rounded-2xl overflow-hidden bg-black/40 mb-6 relative">
                            <img :src="project.image ? `/storage/${project.image}` : 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80'" :alt="$tVar(project.title)" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center gap-4">
                                <a v-if="project.url" :href="project.url" target="_blank" class="px-4 py-2 bg-white text-black text-xs font-bold rounded-xl hover:bg-gray-200 transition-colors">{{ $t('site.demo') }}</a>
                                <a v-if="project.github_url" :href="project.github_url" target="_blank" class="px-4 py-2 bg-white/10 text-white text-xs font-bold rounded-xl hover:bg-white/20 border border-white/10 transition-colors">{{ $t('site.github') }}</a>
                            </div>
                        </div>
                        <div class="px-2">
                            <h3 class="text-lg font-bold text-white mb-2 group-hover:text-primary-400 transition-colors">{{ $tVar(project.title) }}</h3>
                            <p class="text-xs text-gray-400 line-clamp-2 leading-relaxed mb-4">{{ $tVar(project.description) }}</p>
                            <div class="flex flex-wrap gap-1.5">
                                <span v-for="tech in project.technologies" :key="tech" class="px-2 py-0.5 rounded bg-white/5 border border-white/5 text-[10px] text-gray-400 font-mono">{{ tech }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonials Section -->
        <section id="testimonials" class="py-24 relative border-b border-white/5 bg-white/[0.01]" v-if="testimonials && testimonials.length > 0">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <h2 class="text-3xl sm:text-4xl font-bold text-white tracking-tight">{{ $t('site.testimonials') }}</h2>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div v-for="test in testimonials" :key="test.id" class="p-6 bg-white/5 border border-white/10 rounded-3xl space-y-6">
                        <p class="text-sm text-gray-300 leading-relaxed italic">"{{ $tVar(test.content) }}"</p>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-primary-500/20 flex items-center justify-center text-primary-400 font-bold">
                                {{ $tVar(test.client_name) ? $tVar(test.client_name).charAt(0) : '👤' }}
                            </div>
                            <div>
                                <span class="text-sm font-bold text-white block">{{ $tVar(test.client_name) }}</span>
                                <span class="text-xs text-gray-500 block">{{ $tVar(test.client_title) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Blog Section -->
        <section id="blog" class="py-24 relative border-b border-white/5" v-if="recentPosts && recentPosts.length > 0">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <h2 class="text-3xl sm:text-4xl font-bold text-white tracking-tight">{{ $t('site.latest_articles') }}</h2>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div v-for="post in recentPosts" :key="post.id" class="p-4 bg-white/5 border border-white/10 rounded-3xl hover:border-white/20 transition-all duration-300 group">
                        <div class="aspect-video rounded-2xl overflow-hidden bg-black/40 mb-6">
                            <img :src="post.image ? `/storage/${post.image}` : 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80'" :alt="$tVar(post.title)" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        </div>
                        <div class="px-2 space-y-3">
                            <div class="flex items-center text-[10px] font-semibold text-primary-400 uppercase tracking-wider font-mono">
                                <span>{{ formatDate(post.published_at) }}</span>
                                <span class="mx-2">•</span>
                                <span>{{ $tVar(post.category?.name) || 'Blog' }}</span>
                            </div>
                            <h3 class="text-lg font-bold text-white group-hover:text-primary-400 transition-colors line-clamp-1">{{ $tVar(post.title) }}</h3>
                            <p class="text-xs text-gray-400 line-clamp-3 leading-relaxed">{{ $tVar(post.excerpt) }}</p>
                            
                            <a href="#" class="text-xs font-semibold text-white hover:text-primary-400 inline-flex items-center gap-1 pt-2">
                                {{ $t('site.read_more') }} &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="py-24 relative border-b border-white/5 bg-white/[0.01]">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
                    <h2 class="text-3xl sm:text-4xl font-bold text-white tracking-tight">
                        {{ $t('site.contact_heading') }}
                    </h2>
                    <p class="text-gray-400 text-sm sm:text-base">
                        {{ $t('site.contact_subheading') }}
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                    <!-- Contact Info Cards -->
                    <div class="lg:col-span-5 space-y-6 flex flex-col justify-center">
                        <div class="glass-panel p-6 flex items-start gap-4">
                            <div class="p-3.5 bg-primary-500/20 text-primary-400 rounded-2xl text-xl">
                                ✉️
                            </div>
                            <div>
                                <span class="text-xs text-gray-500 block uppercase font-bold">{{ $t('common.email') }}</span>
                                <a :href="'mailto:' + (settings?.contact_email || 'contact@portfolio.com')" class="text-white hover:text-primary-400 font-mono text-sm break-all font-semibold transition-colors duration-200">
                                    {{ settings?.contact_email || 'contact@portfolio.com' }}
                                </a>
                            </div>
                        </div>

                        <div class="glass-panel p-6 flex items-start gap-4" v-if="settings?.contact_phone">
                            <div class="p-3.5 bg-secondary-500/20 text-secondary-400 rounded-2xl text-xl">
                                📞
                            </div>
                            <div>
                                <span class="text-xs text-gray-500 block uppercase font-bold">{{ $t('common.phone') }}</span>
                                <a :href="'tel:' + settings.contact_phone" class="text-white hover:text-secondary-400 font-mono text-sm font-semibold transition-colors duration-200">
                                    {{ settings.contact_phone }}
                                </a>
                            </div>
                        </div>

                        <div class="glass-panel p-6 flex items-start gap-4" v-if="settings?.location">
                            <div class="p-3.5 bg-green-500/20 text-green-400 rounded-2xl text-xl">
                                📍
                            </div>
                            <div>
                                <span class="text-xs text-gray-500 block uppercase font-bold">{{ $t('admin.location') }}</span>
                                <span class="text-white text-sm font-semibold">
                                    {{ settings.location }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Form Card -->
                    <div class="lg:col-span-7">
                        <div class="glass-panel p-8 sm:p-10">
                            <form @submit.prevent="submitContact" class="space-y-6">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                    <div>
                                        <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider block mb-2">{{ $t('site.name') }}</label>
                                        <input 
                                            v-model="contactForm.name" 
                                            type="text" 
                                            class="glass-input" 
                                            :placeholder="$t('site.name')"
                                            required
                                        />
                                        <span v-if="contactForm.errors.name" class="text-xs text-red-400 block mt-1">{{ contactForm.errors.name }}</span>
                                    </div>
                                    <div>
                                        <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider block mb-2">{{ $t('site.email') }}</label>
                                        <input 
                                            v-model="contactForm.email" 
                                            type="email" 
                                            class="glass-input" 
                                            :placeholder="$t('site.email_placeholder')"
                                            required
                                        />
                                        <span v-if="contactForm.errors.email" class="text-xs text-red-400 block mt-1">{{ contactForm.errors.email }}</span>
                                    </div>
                                </div>

                                <div>
                                    <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider block mb-2">{{ $t('site.subject') }}</label>
                                    <input 
                                        v-model="contactForm.subject" 
                                        type="text" 
                                        class="glass-input" 
                                        :placeholder="$t('site.subject')"
                                        required
                                    />
                                    <span v-if="contactForm.errors.subject" class="text-xs text-red-400 block mt-1">{{ contactForm.errors.subject }}</span>
                                </div>

                                <div>
                                    <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider block mb-2">{{ $t('site.message') }}</label>
                                    <textarea 
                                        v-model="contactForm.message" 
                                        rows="5" 
                                        class="glass-input" 
                                        :placeholder="$t('site.message')"
                                        required
                                    ></textarea>
                                    <span v-if="contactForm.errors.message" class="text-xs text-red-400 block mt-1">{{ contactForm.errors.message }}</span>
                                </div>

                                <div class="flex items-center justify-between">
                                    <p v-if="contactForm.recentlySuccessful" class="text-green-400 text-sm font-semibold">
                                        {{ $t('site.message_sent') }}
                                    </p>
                                    <div v-else></div>
                                    
                                    <button 
                                        type="submit" 
                                        class="glass-button-primary px-8 py-3.5 text-sm font-bold uppercase tracking-wider whitespace-nowrap active:scale-95 transition-all"
                                        :disabled="contactForm.processing"
                                    >
                                        {{ contactForm.processing ? $t('site.sending') : $t('site.send_message') }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Final CTA to Convert -->
        <section class="py-24 relative bg-gradient-to-br from-primary-500/10 to-secondary-500/10">
            <div class="max-w-4xl mx-auto px-4 text-center space-y-6">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">
                    {{ $t('site.cta_heading') }}
                </h2>
                <p class="text-gray-300 max-w-lg mx-auto text-sm sm:text-base">
                    {{ $t('site.cta_subheading') }}
                </p>
                <Link 
                    :href="route('start-project')" 
                    class="inline-flex py-4 px-10 bg-gradient-to-r from-primary-500 to-secondary-500 hover:from-primary-600 hover:to-secondary-600 text-white font-bold rounded-2xl shadow-lg shadow-primary-500/25 hover:shadow-primary-500/35 hover:-translate-y-0.5 transition-all duration-200"
                >
                    {{ $t('nav.start_project') }}
                </Link>
            </div>
        </section>
    </SiteLayout>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import SiteLayout from '../../../../Core/Layouts/SiteLayout.vue';

const props = defineProps({
    sections: Object,
    projects: Array,
    skills: Array,
    services: Array,
    timeline: Array,
    testimonials: Array,
    recentPosts: Array,
    settings: Object,
});

const contactForm = useForm({
    name: '',
    email: '',
    subject: '',
    message: '',
});

const submitContact = () => {
    contactForm.post(route('contact.store'), {
        preserveScroll: true,
        onSuccess: () => {
            contactForm.reset();
        }
    });
};

const formatDate = (dateStr) => {
    if (!dateStr) return '';
    return new Date(dateStr).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
};
</script>
