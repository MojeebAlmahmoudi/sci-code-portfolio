<template>
    <AdminLayout>
        <Head title="Sections" />

        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-white mb-2">Sections</h1>
                <p class="text-gray-400">Manage the visibility, order, and content of your portfolio sections.</p>
            </div>
            <!-- In the future we can add 'Create Section' here if needed, but for now we have predefined ones via seeder -->
        </div>

        <AppCard>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-white/10 text-gray-400 text-sm">
                            <th class="py-3 px-4 font-medium">Order</th>
                            <th class="py-3 px-4 font-medium">Title</th>
                            <th class="py-3 px-4 font-medium">Type</th>
                            <th class="py-3 px-4 font-medium">Status</th>
                            <th class="py-3 px-4 font-medium text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="section in sections" :key="section.id" class="border-b border-white/5 hover:bg-white/[0.02] transition-colors">
                            <td class="py-3 px-4 text-gray-300">{{ section.sort_order }}</td>
                            <td class="py-3 px-4 font-medium text-white">{{ section.title }}</td>
                            <td class="py-3 px-4 text-gray-400 capitalize">{{ section.type }}</td>
                            <td class="py-3 px-4">
                                <span 
                                    class="px-2 py-1 text-xs rounded-full"
                                    :class="section.status === 'active' ? 'bg-green-500/20 text-green-400' : 'bg-red-500/20 text-red-400'"
                                >
                                    {{ section.status }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right space-x-2 rtl:space-x-reverse">
                                <Link :href="route('admin.sections.toggle', section.id)" method="post" as="button" class="text-sm text-gray-400 hover:text-white">
                                    Toggle
                                </Link>
                                <Link :href="route('admin.sections.edit', section.id)" class="text-sm text-primary-400 hover:text-primary-300">
                                    Edit
                                </Link>
                            </td>
                        </tr>
                        <tr v-if="!sections.length">
                            <td colspan="5" class="py-8 text-center text-gray-500">No sections found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppCard>
    </AdminLayout>
</template>

<script setup>
import AdminLayout from '../../../Core/Layouts/AdminLayout.vue';
import AppCard from '../../../Components/AppCard.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    sections: Array
});
</script>
