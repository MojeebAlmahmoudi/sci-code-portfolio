<template>
    <AdminLayout>
        <Head title="Add Post" />

        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-white mb-2">Add Blog Post</h1>
                <p class="text-gray-400">Write a new article for your blog.</p>
            </div>
            <Link :href="route('admin.blog.index')" class="px-4 py-2 bg-white/5 hover:bg-white/10 text-gray-300 rounded-xl transition-colors font-medium">
                Back to Blog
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
                        <label class="block text-sm font-medium text-gray-300 mb-1">Category</label>
                        <select v-model="form.category_id" class="w-full bg-black/20 border border-white/10 rounded-xl px-4 py-2.5 text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50">
                            <option :value="null">Uncategorized</option>
                            <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-300 mb-1">Excerpt</label>
                        <textarea v-model="form.excerpt" rows="2" class="w-full bg-black/20 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-primary-500/50 transition-all"></textarea>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-300 mb-1">Content (Markdown/HTML)</label>
                        <textarea v-model="form.content" rows="12" class="w-full bg-black/20 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-primary-500/50 transition-all font-mono" required></textarea>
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
                            <label class="block text-sm font-medium text-gray-300 mb-1">Published At</label>
                            <AppInput v-model="form.published_at" type="datetime-local" />
                        </div>
                        <div class="flex items-center space-x-2 rtl:space-x-reverse pt-8">
                            <input type="checkbox" id="is_featured" v-model="form.is_featured" class="w-4 h-4 rounded border-gray-300 text-primary-600 shadow-sm focus:ring-primary-500">
                            <label for="is_featured" class="text-sm text-gray-300">Featured Post</label>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end pt-6 border-t border-white/10">
                    <AppButton type="submit" variant="primary" :disabled="form.processing">
                        Save Post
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

const props = defineProps({
    categories: Array
});

const form = useForm({
    title: '',
    slug: '',
    category_id: null,
    excerpt: '',
    content: '',
    status: 'published',
    is_featured: false,
    published_at: new Date().toISOString().slice(0, 16)
});

const generateSlug = () => {
    if (!form.slug || form.slug === form.title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, '')) {
        form.slug = form.title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, '');
    }
};

const submit = () => {
    form.post(route('admin.blog.store'));
};
</script>
