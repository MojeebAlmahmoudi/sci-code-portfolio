import { defineStore } from 'pinia';
import { usePage } from '@inertiajs/vue3';

export const useHomeStore = defineStore('home', {
    state: () => ({
        loading: false,
        error: null,
    }),
    
    getters: {
        // We get the data from Inertia props directly to maintain the Hybrid SPA feel
        sections: () => usePage().props.sections || {},
        projects: () => usePage().props.projects || [],
        services: () => usePage().props.services || [],
        skills: () => usePage().props.skills || [],
        recentPosts: () => usePage().props.recentPosts || [],
        timeline: () => usePage().props.timeline || [],
        testimonials: () => usePage().props.testimonials || [],
    },
    
    actions: {
        // If we need to fetch additional data purely via API later, we can add it here
        async fetchData() {
            this.loading = true;
            try {
                // Future API calls can go here
                // For now, Inertia provides the initial data
            } catch (err) {
                this.error = err.message;
            } finally {
                this.loading = false;
            }
        }
    }
});
