<template>
    <DefaultLayout>
        <Head title="Home" />

        <!-- Hero Section -->
        <section v-if="sections?.hero" class="bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-28 text-center">
                <h1 class="text-4xl md:text-6xl font-extrabold text-gray-900 dark:text-white mb-6 tracking-tight">
                    {{ $tVar(sections.hero.title) || 'Welcome' }}
                </h1>
                <p class="text-lg md:text-xl text-gray-600 dark:text-gray-400 max-w-3xl mx-auto mb-10" v-html="$tVar(sections.hero.content)"></p>
                <div class="flex flex-col sm:flex-row justify-center items-center space-y-4 sm:space-y-0 sm:space-x-4 rtl:space-x-reverse">
                    <a href="#services" class="px-8 py-3 text-base font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 transition-colors w-full sm:w-auto">
                        Explore Services
                    </a>
                    <a href="#contact" class="px-8 py-3 text-base font-medium rounded-md text-primary-700 bg-primary-100 hover:bg-primary-200 dark:text-primary-300 dark:bg-primary-900/30 dark:hover:bg-primary-900/50 transition-colors w-full sm:w-auto">
                        Contact Me
                    </a>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section id="about" v-if="sections?.about" class="py-16 md:py-24 bg-gray-50 dark:bg-gray-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                    <div>
                        <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-6">{{ $tVar(sections.about.title) || 'About Me' }}</h2>
                        <div class="prose prose-lg dark:prose-invert text-gray-600 dark:text-gray-400" v-html="$tVar(sections.about.content)"></div>
                    </div>
                    <div class="bg-gray-200 dark:bg-gray-700 aspect-video rounded-lg flex items-center justify-center border border-gray-300 dark:border-gray-600">
                        <span class="text-gray-500 dark:text-gray-400">About Image Placeholder</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Skills Section -->
        <section id="skills" class="py-16 md:py-24 bg-white dark:bg-gray-900 border-y border-gray-200 dark:border-gray-800" v-if="skills && skills.length > 0">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">{{ $tVar(sections?.skills?.title) || 'Skills' }}</h2>
                <p class="text-gray-600 dark:text-gray-400 mb-12" v-html="$tVar(sections?.skills?.content)"></p>
                
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
                    <div v-for="skill in skills" :key="skill.id" class="p-6 bg-gray-50 dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 hover:shadow-md transition-shadow">
                        <div class="w-12 h-12 mx-auto mb-4 text-primary-600 dark:text-primary-400" v-html="skill.icon || '<svg fill=\'none\' viewBox=\'0 0 24 24\' stroke=\'currentColor\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M13 10V3L4 14h7v7l9-11h-7z\'/></svg>'"></div>
                        <h3 class="font-medium text-gray-900 dark:text-white">{{ $tVar(skill.name) }}</h3>
                        <div class="mt-3 w-full bg-gray-200 dark:bg-gray-700 rounded-full h-1.5">
                            <div class="bg-primary-600 h-1.5 rounded-full" :style="{ width: skill.proficiency + '%' }"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Services Section -->
        <section id="services" class="py-16 md:py-24 bg-gray-50 dark:bg-gray-800" v-if="services && services.length > 0">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">{{ $tVar(sections?.services?.title) || 'Services' }}</h2>
                    <p class="text-gray-600 dark:text-gray-400" v-html="$tVar(sections?.services?.content)"></p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div v-for="service in services" :key="service.id" class="bg-white dark:bg-gray-900 p-8 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm hover:shadow-md transition-shadow flex flex-col">
                        <div class="w-12 h-12 mb-6 text-primary-600 dark:text-primary-400 bg-primary-50 dark:bg-primary-900/20 rounded-lg flex items-center justify-center">
                            <div v-html="service.icon || '<svg class=\'w-6 h-6\' fill=\'none\' viewBox=\'0 0 24 24\' stroke=\'currentColor\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4\'/></svg>'"></div>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">{{ $tVar(service.title) }}</h3>
                        <p class="text-gray-600 dark:text-gray-400 mb-6 flex-grow">{{ $tVar(service.description) }}</p>
                        <div v-if="service.starting_price" class="pt-4 border-t border-gray-100 dark:border-gray-800 text-sm font-medium text-gray-900 dark:text-white">
                            Starting from ${{ service.starting_price }}
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Projects Section -->
        <section id="projects" class="py-16 md:py-24 bg-white dark:bg-gray-900" v-if="projects && projects.length > 0">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">{{ $tVar(sections?.projects?.title) || 'Projects' }}</h2>
                    <p class="text-gray-600 dark:text-gray-400" v-html="$tVar(sections?.projects?.content)"></p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div v-for="project in projects" :key="project.id" class="bg-white dark:bg-gray-800 rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700 shadow-sm hover:shadow-md transition-shadow flex flex-col">
                        <div class="aspect-video bg-gray-200 dark:bg-gray-700 relative">
                            <img v-if="project.image" :src="`/storage/${project.image}`" :alt="$tVar(project.title)" class="w-full h-full object-cover">
                            <div v-else class="absolute inset-0 flex items-center justify-center text-gray-400">
                                No Image
                            </div>
                        </div>
                        <div class="p-6 flex flex-col flex-grow">
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">{{ $tVar(project.title) }}</h3>
                            <p class="text-gray-600 dark:text-gray-400 mb-4 line-clamp-2 flex-grow">{{ $tVar(project.description) }}</p>
                            <a v-if="project.url" :href="project.url" target="_blank" class="text-primary-600 dark:text-primary-400 font-medium hover:underline inline-flex items-center">
                                View Project
                                <svg class="w-4 h-4 ml-1 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Blog Section -->
        <section id="blog" class="py-16 md:py-24 bg-gray-50 dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700" v-if="recentPosts && recentPosts.length > 0">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-end mb-12">
                    <div>
                        <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Latest News</h2>
                        <p class="text-gray-600 dark:text-gray-400">Read our recent blog posts.</p>
                    </div>
                    <a href="#" class="text-primary-600 dark:text-primary-400 font-medium hover:underline hidden md:inline-block">View All Posts</a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div v-for="post in recentPosts" :key="post.id" class="bg-white dark:bg-gray-900 rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700 shadow-sm hover:shadow-md transition-shadow">
                        <div class="aspect-video bg-gray-200 dark:bg-gray-700 relative">
                            <img v-if="post.image" :src="`/storage/${post.image}`" :alt="$tVar(post.title)" class="w-full h-full object-cover">
                        </div>
                        <div class="p-6">
                            <div class="text-xs font-semibold text-primary-600 dark:text-primary-400 uppercase tracking-wider mb-2">
                                {{ new Date(post.published_at).toLocaleDateString() }}
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">{{ $tVar(post.title) }}</h3>
                            <p class="text-gray-600 dark:text-gray-400 line-clamp-3">{{ $tVar(post.excerpt) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </DefaultLayout>
</template>

<script setup>
import { Head } from '@inertiajs/vue3';
import DefaultLayout from '../../../layouts/DefaultLayout.vue';
import { useHomeStore } from '../store';
import { storeToRefs } from 'pinia';

const store = useHomeStore();
const { sections, projects, services, skills, recentPosts } = storeToRefs(store);
</script>
