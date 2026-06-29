<template>
    <AdminLayout>
        <Head :title="$t('admin.blog')" />

        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-white mb-2">{{ $t('admin.blog') }}</h1>
                <p class="text-gray-400">Manage your blog posts.</p>
            </div>
            <Link :href="route('admin.blog.create')" class="px-4 py-2 bg-primary-600 hover:bg-primary-500 text-white rounded-xl transition-colors font-medium">
                Add Post
            </Link>
        </div>

        <AppCard>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-white/10 text-gray-400 text-sm">
                            <th class="py-4 px-4 font-medium">Title</th>
                            <th class="py-4 px-4 font-medium">Category</th>
                            <th class="py-4 px-4 font-medium">Status</th>
                            <th class="py-4 px-4 font-medium">Views</th>
                            <th class="py-4 px-4 font-medium text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <tr v-for="post in posts" :key="post.id" class="border-b border-white/5 hover:bg-white/5 transition-colors">
                            <td class="py-4 px-4 text-white">
                                <span class="font-medium">{{ post.title }}</span>
                            </td>
                            <td class="py-4 px-4 text-gray-400">
                                {{ post.category ? post.category.name : 'Uncategorized' }}
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2 py-1 text-xs rounded-full" :class="post.status === 'published' ? 'bg-green-500/10 text-green-400' : 'bg-yellow-500/10 text-yellow-400'">
                                    {{ post.status }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-gray-400">{{ post.views }}</td>
                            <td class="py-4 px-4 text-right space-x-2 rtl:space-x-reverse">
                                <button @click="toggleStatus(post)" class="text-gray-400 hover:text-white">Toggle Status</button>
                                <Link :href="route('admin.blog.edit', post.id)" class="text-blue-400 hover:text-blue-300">Edit</Link>
                                <button @click="deletePost(post)" class="text-red-400 hover:text-red-300">Delete</button>
                            </td>
                        </tr>
                        <tr v-if="posts.length === 0">
                            <td colspan="5" class="py-8 text-center text-gray-500">No blog posts found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppCard>
    </AdminLayout>
</template>

<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '../../../Core/Layouts/AdminLayout.vue';
import AppCard from '../../../Components/AppCard.vue';

const props = defineProps({
    posts: Array
});

const toggleStatus = (post) => {
    router.post(route('admin.blog.toggle', post.id), {}, { preserveScroll: true });
};

const deletePost = (post) => {
    if (confirm('Are you sure you want to delete this post?')) {
        router.delete(route('admin.blog.destroy', post.id), { preserveScroll: true });
    }
};
</script>
