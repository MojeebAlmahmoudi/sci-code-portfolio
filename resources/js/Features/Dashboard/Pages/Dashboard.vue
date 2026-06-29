<template>
    <AdminLayout>
        <Head :title="$t('admin.dashboard')" />

        <div class="mb-8">
            <h1 class="text-3xl font-bold text-white mb-2">{{ $t('admin.welcome_back') }}</h1>
            <p class="text-gray-400">{{ $t('admin.dashboard_desc') }}</p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <AppCard v-for="(value, key) in stats" :key="key" class="border-t-4 border-t-primary-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-400 capitalize">{{ $t('admin.' + key) }}</p>
                        <p class="text-3xl font-bold text-white mt-1">{{ value }}</p>
                    </div>
                    <div class="p-3 bg-primary-500/20 rounded-lg text-primary-400">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                    </div>
                </div>
            </AppCard>
        </div>

        <!-- Recent Messages & Project Requests -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Project Requests -->
            <AppCard>
                <template #header>
                    <div class="flex justify-between items-center w-full">
                        <h2 class="text-lg font-semibold text-white">{{ $t('admin.project_requests') }}</h2>
                        <Link :href="route('admin.project-requests.index')" class="text-xs text-primary-400 hover:text-primary-300 font-medium">
                            {{ $t('common.view_all') }} &rarr;
                        </Link>
                    </div>
                </template>
                <div class="space-y-3">
                    <div v-for="req in recentRequests" :key="req.id" class="p-4 rounded-xl bg-white/5 border border-white/5 flex justify-between items-center hover:bg-white/10 transition-colors">
                        <div class="flex-1 min-w-0 pr-4 rtl:pr-0 rtl:pl-4">
                            <span class="text-sm font-semibold text-white block truncate">{{ req.name }}</span>
                            <span class="text-xs text-gray-400 block truncate">{{ req.project_type }} — {{ req.budget_range }}</span>
                        </div>
                        <Link :href="route('admin.project-requests.show', req.id)" class="text-xs text-blue-400 hover:text-blue-300 font-medium shrink-0">
                            {{ $t('common.view') }}
                        </Link>
                    </div>
                    <div v-if="recentRequests.length === 0" class="text-center py-6 text-gray-500 text-sm">
                        No requests found / لا يوجد طلبات حالياً.
                    </div>
                </div>
            </AppCard>

            <!-- Recent Messages -->
            <AppCard>
                <template #header>
                    <div class="flex justify-between items-center w-full">
                        <h2 class="text-lg font-semibold text-white">{{ $t('admin.messages') }}</h2>
                        <Link :href="route('admin.messages.index')" class="text-xs text-primary-400 hover:text-primary-300 font-medium">
                            {{ $t('common.view_all') }} &rarr;
                        </Link>
                    </div>
                </template>
                <div class="space-y-3">
                    <div v-for="msg in recentMessages" :key="msg.id" class="p-4 rounded-xl bg-white/5 border border-white/5 flex justify-between items-center hover:bg-white/10 transition-colors">
                        <div class="flex-1 min-w-0 pr-4 rtl:pr-0 rtl:pl-4">
                            <span class="text-sm font-semibold text-white block truncate">{{ msg.name }}</span>
                            <span class="text-xs text-gray-400 block truncate">{{ msg.subject || $t('admin.no_subject') }}</span>
                        </div>
                        <Link :href="route('admin.messages.index')" class="text-xs text-blue-400 hover:text-blue-300 font-medium shrink-0">
                            {{ $t('common.view') }}
                        </Link>
                    </div>
                    <div v-if="recentMessages.length === 0" class="text-center py-6 text-gray-500 text-sm">
                        No messages found / لا يوجد رسائل حالياً.
                    </div>
                </div>
            </AppCard>
        </div>
    </AdminLayout>
</template>

<script setup>
import AdminLayout from '../../../Core/Layouts/AdminLayout.vue';
import AppCard from '../../../Components/AppCard.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    stats: {
        type: Object,
        required: true
    },
    recentRequests: {
        type: Array,
        default: () => []
    },
    recentMessages: {
        type: Array,
        default: () => []
    }
});
</script>
