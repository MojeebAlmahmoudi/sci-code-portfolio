<template>
    <AdminLayout>
        <Head title="Add Project" />

        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-white mb-2">Add Project</h1>
                <p class="text-gray-400">Create a new portfolio project.</p>
            </div>
            <Link :href="route('admin.projects.index')" class="px-4 py-2 bg-white/5 hover:bg-white/10 text-gray-300 rounded-xl transition-colors font-medium">
                Back to Projects
            </Link>
        </div>

        <AppCard>
            <form @submit.prevent="submit" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Title</label>
                        <AppInput v-model="form.title" type="text" required @input="generateSlug" />
                        <p class="text-red-400 text-xs mt-1" v-if="form.errors.title">{{ form.errors.title }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Slug</label>
                        <AppInput v-model="form.slug" type="text" required />
                        <p class="text-red-400 text-xs mt-1" v-if="form.errors.slug">{{ form.errors.slug }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-300 mb-1">Description</label>
                        <textarea v-model="form.description" rows="4" class="w-full bg-black/20 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-primary-500/50 transition-all"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Client</label>
                        <AppInput v-model="form.client" type="text" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Completed At</label>
                        <AppInput v-model="form.completed_at" type="date" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Project URL</label>
                        <AppInput v-model="form.url" type="url" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">GitHub URL</label>
                        <AppInput v-model="form.github_url" type="url" />
                    </div>
                    <div class="md:col-span-2 grid grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Status</label>
                            <select v-model="form.status" class="w-full bg-black/20 border border-white/10 rounded-xl px-4 py-2.5 text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50">
                                <option value="published">Published</option>
                                <option value="draft">Draft</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Sort Order</label>
                            <AppInput v-model="form.sort_order" type="number" />
                        </div>
                        <div class="flex items-center space-x-2 rtl:space-x-reverse pt-8">
                            <input type="checkbox" id="is_featured" v-model="form.is_featured" class="w-4 h-4 rounded border-gray-300 text-primary-600 shadow-sm focus:ring-primary-500">
                            <label for="is_featured" class="text-sm text-gray-300">Featured Project</label>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end pt-6 border-t border-white/10">
                    <AppButton type="submit" variant="primary" :disabled="form.processing">
                        Save Project
                    </AppButton>
                </div>
            </form>
        </AppCard>
    </AdminLayout>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '../../../Core/Layouts/AdminLayout.vue';
import AppCard from '../../../Components/AppCard.vue';
import AppButton from '../../../Components/AppButton.vue';
import AppInput from '../../../Components/AppInput.vue';

const form = useForm({
    title: '',
    slug: '',
    description: '',
    client: '',
    url: '',
    github_url: '',
    technologies: [],
    status: 'published',
    is_featured: false,
    sort_order: 0,
    completed_at: ''
});

const generateSlug = () => {
    if (!form.slug || form.slug === form.title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, '')) {
        form.slug = form.title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, '');
    }
};

const submit = () => {
    form.post(route('admin.projects.store'));
};
</script>
