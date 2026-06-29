<template>
    <AdminLayout>
        <Head :title="$t('admin.projects')" />

        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-white mb-2">{{ $t('admin.projects') }}</h1>
                <p class="text-gray-400">{{ $t('admin.projects_desc') }}</p>
            </div>
            <Link :href="route('admin.projects.create')" class="px-4 py-2 bg-primary-600 hover:bg-primary-500 text-white rounded-xl transition-colors font-medium">
                {{ $t('admin.add_project') }}
            </Link>
        </div>

        <AppCard>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-white/10 text-gray-400 text-sm">
                            <th class="py-4 px-4 font-medium">{{ $t('admin.projects') }}</th>
                            <th class="py-4 px-4 font-medium">{{ $t('common.status') }}</th>
                            <th class="py-4 px-4 font-medium">{{ $t('common.featured', 'Featured') }}</th>
                            <th class="py-4 px-4 font-medium">{{ $t('admin.order') }}</th>
                            <th class="py-4 px-4 font-medium text-right">{{ $t('common.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <tr v-for="project in projects" :key="project.id" class="border-b border-white/5 hover:bg-white/5 transition-colors">
                            <td class="py-4 px-4 text-white">
                                <span class="font-medium">{{ project.title }}</span>
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2 py-1 text-xs rounded-full" :class="project.status === 'published' ? 'bg-green-500/10 text-green-400' : 'bg-yellow-500/10 text-yellow-400'">
                                    {{ project.status === 'published' ? $t('common.published') : $t('common.draft') }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-gray-400">
                                {{ project.is_featured ? $t('common.yes') : $t('common.no') }}
                            </td>
                            <td class="py-4 px-4 text-gray-400">{{ project.sort_order }}</td>
                            <td class="py-4 px-4 text-right space-x-2 rtl:space-x-reverse">
                                <button @click="toggleStatus(project)" class="text-gray-400 hover:text-white">{{ $t('admin.toggle') }}</button>
                                <Link :href="route('admin.projects.edit', project.id)" class="text-blue-400 hover:text-blue-300">{{ $t('common.edit') }}</Link>
                                <button @click="deleteProject(project)" class="text-red-400 hover:text-red-300">{{ $t('common.delete') }}</button>
                            </td>
                        </tr>
                        <tr v-if="projects.length === 0">
                            <td colspan="5" class="py-8 text-center text-gray-500">{{ $t('admin.no_projects') }}</td>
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

const props = defineProps({ projects: Array });

const toggleStatus = (project) => {
    router.post(route('admin.projects.toggle', project.id), {}, { preserveScroll: true });
};

const deleteProject = (project) => {
    if (confirm('Are you sure?')) {
        router.delete(route('admin.projects.destroy', project.id), { preserveScroll: true });
    }
};
</script>
