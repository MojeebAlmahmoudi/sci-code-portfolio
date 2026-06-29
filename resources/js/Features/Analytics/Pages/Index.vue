<template>
    <AdminLayout>
        <Head :title="$t('admin.analytics')" />

        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-white mb-2">{{ $t('admin.analytics') }}</h1>
                <p class="text-gray-400">{{ $t('admin.analytics_desc') }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <AppCard>
                <h3 class="text-gray-400 text-sm font-medium mb-1">{{ $t('admin.visits_today') }}</h3>
                <p class="text-3xl font-bold text-white">{{ stats.today }}</p>
            </AppCard>
            <AppCard>
                <h3 class="text-gray-400 text-sm font-medium mb-1">{{ $t('admin.this_week') }}</h3>
                <p class="text-3xl font-bold text-white">{{ stats.week }}</p>
            </AppCard>
            <AppCard>
                <h3 class="text-gray-400 text-sm font-medium mb-1">{{ $t('admin.this_month') }}</h3>
                <p class="text-3xl font-bold text-white">{{ stats.month }}</p>
            </AppCard>
            <AppCard>
                <h3 class="text-gray-400 text-sm font-medium mb-1">{{ $t('admin.total_visits') }}</h3>
                <p class="text-3xl font-bold text-primary-400">{{ stats.total }}</p>
            </AppCard>
        </div>

        <h2 class="text-xl font-bold text-white mb-4">{{ $t('admin.recent_visitors') }}</h2>
        <AppCard>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-white/10 text-gray-400 text-sm">
                            <th class="py-4 px-4 font-medium">{{ $t('admin.ip_address') }}</th>
                            <th class="py-4 px-4 font-medium">{{ $t('admin.page_visited') }}</th>
                            <th class="py-4 px-4 font-medium">{{ $t('admin.referer') }}</th>
                            <th class="py-4 px-4 font-medium">{{ $t('admin.time') }}</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <tr v-for="visitor in recentVisitors" :key="visitor.id" class="border-b border-white/5 hover:bg-white/5 transition-colors">
                            <td class="py-4 px-4 text-white font-medium">{{ visitor.ip_address || '-' }}</td>
                            <td class="py-4 px-4 text-blue-400 truncate max-w-[200px]" :title="visitor.url_visited">{{ visitor.url_visited }}</td>
                            <td class="py-4 px-4 text-gray-400 truncate max-w-[200px]" :title="visitor.referer">{{ visitor.referer || $t('admin.direct') }}</td>
                            <td class="py-4 px-4 text-gray-400">{{ new Date(visitor.visited_at).toLocaleString() }}</td>
                        </tr>
                        <tr v-if="recentVisitors.length === 0">
                            <td colspan="4" class="py-8 text-center text-gray-500">{{ $t('admin.no_visitors') }}</td>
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

const props = defineProps({
    stats: Object,
    recentVisitors: Array
});
</script>
