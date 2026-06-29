<template>
    <AdminLayout>
        <Head :title="$t('admin.activity_log')" />

        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-white mb-2">{{ $t('admin.activity_log') }}</h1>
                <p class="text-gray-400">{{ $t('admin.activity_log_desc') }}</p>
            </div>
        </div>

        <AppCard>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-white/10 text-gray-400 text-sm">
                            <th class="py-4 px-4 font-medium">{{ $t('admin.user') }}</th>
                            <th class="py-4 px-4 font-medium">{{ $t('admin.action') }}</th>
                            <th class="py-4 px-4 font-medium">{{ $t('admin.resource') }}</th>
                            <th class="py-4 px-4 font-medium">{{ $t('common.description') }}</th>
                            <th class="py-4 px-4 font-medium">{{ $t('common.date') }}</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <tr v-for="activity in activities" :key="activity.id" class="border-b border-white/5 hover:bg-white/5 transition-colors">
                            <td class="py-4 px-4 text-white font-medium">
                                {{ activity.user ? activity.user.name : $t('admin.system') }}
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2 py-1 text-xs rounded-full bg-blue-500/10 text-blue-400">
                                    {{ activity.action }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-gray-400">
                                {{ formatModelType(activity.model_type) }} {{ activity.model_id ? '#' + activity.model_id : '' }}
                            </td>
                            <td class="py-4 px-4 text-gray-300">{{ activity.description || '-' }}</td>
                            <td class="py-4 px-4 text-gray-400">{{ new Date(activity.created_at).toLocaleString() }}</td>
                        </tr>
                        <tr v-if="activities.length === 0">
                            <td colspan="5" class="py-8 text-center text-gray-500">{{ $t('admin.no_activities') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppCard>
    </AdminLayout>
</template>

<script setup>
import { Head } from '@inertiajs/vue3';
import AdminLayout from '../../../Core/Layouts/AdminLayout.vue';
import AppCard from '../../../Components/AppCard.vue';

const props = defineProps({ activities: Array });

const formatModelType = (modelType) => {
    if (!modelType) return 'N/A';
    const parts = modelType.split('\\');
    return parts[parts.length - 1];
};
</script>
