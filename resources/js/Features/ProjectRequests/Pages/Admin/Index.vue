<template>
    <AdminLayout>
        <Head title="Project Requests | طلبات المشاريع" />

        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-white mb-2">Project Requests | طلبات المشاريع</h1>
                <p class="text-gray-400">Manage client project inquiries, budgets, and responses.</p>
            </div>
        </div>

        <AppCard>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-white/10 text-gray-400 text-sm">
                            <th class="py-4 px-4 font-medium">Client / العميل</th>
                            <th class="py-4 px-4 font-medium">Project / المشروع</th>
                            <th class="py-4 px-4 font-medium">Budget / الميزانية</th>
                            <th class="py-4 px-4 font-medium">Date / التاريخ</th>
                            <th class="py-4 px-4 font-medium">Status / الحالة</th>
                            <th class="py-4 px-4 font-medium text-right">Actions / إجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <tr v-for="req in projectRequests" :key="req.id" class="border-b border-white/5 hover:bg-white/5 transition-colors">
                            <td class="py-4 px-4 text-white">
                                <span class="font-medium block">{{ req.name }}</span>
                                <span class="text-xs text-gray-400 block">{{ req.email }}</span>
                                <span v-if="req.company" class="text-xs text-primary-400 block font-mono">{{ req.company }}</span>
                            </td>
                            <td class="py-4 px-4 text-gray-300">
                                <span class="font-medium block">{{ req.project_type }}</span>
                                <span class="text-xs text-gray-500 block truncate max-w-xs">{{ req.description }}</span>
                            </td>
                            <td class="py-4 px-4 text-gray-300 font-medium">
                                {{ req.budget_range }}
                            </td>
                            <td class="py-4 px-4 text-gray-400">
                                {{ new Date(req.created_at).toLocaleDateString() }}
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2.5 py-1 text-xs rounded-full font-medium" :class="getStatusClass(req.status)">
                                    {{ getStatusLabel(req.status) }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-right space-x-2 rtl:space-x-reverse">
                                <Link :href="route('admin.project-requests.show', req.id)" class="text-blue-400 hover:text-blue-300 font-medium">
                                    {{ $t('common.view') || 'View' }}
                                </Link>
                                <button @click="deleteRequest(req)" class="text-red-400 hover:text-red-300">
                                    {{ $t('common.delete') || 'Delete' }}
                                </button>
                            </td>
                        </tr>
                        <tr v-if="projectRequests.length === 0">
                            <td colspan="6" class="py-8 text-center text-gray-500">No project requests found / لا يوجد طلبات مشاريع حالياً.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppCard>
    </AdminLayout>
</template>

<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '../../../../Core/Layouts/AdminLayout.vue';
import AppCard from '../../../../Components/AppCard.vue';

const props = defineProps({
    projectRequests: Array
});

const getStatusClass = (status) => {
    switch (status) {
        case 'pending': return 'bg-yellow-500/10 text-yellow-400 border border-yellow-500/20';
        case 'in_discussion': return 'bg-blue-500/10 text-blue-400 border border-blue-500/20';
        case 'accepted': return 'bg-green-500/10 text-green-400 border border-green-500/20';
        case 'rejected': return 'bg-red-500/10 text-red-400 border border-red-500/20';
        default: return 'bg-gray-500/10 text-gray-400';
    }
};

const getStatusLabel = (status) => {
    switch (status) {
        case 'pending': return 'Pending / معلق';
        case 'in_discussion': return 'In Discussion / قيد النقاش';
        case 'accepted': return 'Accepted / مقبول';
        case 'rejected': return 'Rejected / مرفوض';
        default: return status;
    }
};

const deleteRequest = (req) => {
    if (confirm('Are you sure you want to delete this project request?')) {
        router.delete(route('admin.project-requests.destroy', req.id), { preserveScroll: true });
    }
};
</script>
