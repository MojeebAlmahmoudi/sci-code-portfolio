<template>
    <AdminLayout>
        <Head :title="$t('admin.newsletter')" />

        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-white mb-2">{{ $t('admin.newsletter') }}</h1>
                <p class="text-gray-400">{{ $t('admin.newsletter_desc') }}</p>
            </div>
            <AppButton @click="openCreateModal" variant="primary">
                {{ $t('admin.add_subscriber') }}
            </AppButton>
        </div>

        <AppCard>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-white/10 text-gray-400 text-sm">
                            <th class="py-4 px-4 font-medium">{{ $t('common.email') }}</th>
                            <th class="py-4 px-4 font-medium">{{ $t('common.name') }}</th>
                            <th class="py-4 px-4 font-medium">{{ $t('common.status') }}</th>
                            <th class="py-4 px-4 font-medium">{{ $t('admin.subscribed_at') }}</th>
                            <th class="py-4 px-4 font-medium text-right">{{ $t('common.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <tr v-for="sub in subscribers" :key="sub.id" class="border-b border-white/5 hover:bg-white/5 transition-colors">
                            <td class="py-4 px-4 text-white font-medium">{{ sub.email }}</td>
                            <td class="py-4 px-4 text-gray-300">{{ sub.name || '-' }}</td>
                            <td class="py-4 px-4">
                                <span class="px-2 py-1 text-xs rounded-full" :class="sub.status === 'active' ? 'bg-green-500/10 text-green-400' : 'bg-red-500/10 text-red-400'">
                                    {{ sub.status === 'active' ? $t('common.active') : $t('common.inactive') }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-gray-400">
                                {{ new Date(sub.subscribed_at).toLocaleDateString() }}
                            </td>
                            <td class="py-4 px-4 text-right space-x-2 rtl:space-x-reverse">
                                <button @click="toggleStatus(sub)" class="text-gray-400 hover:text-white">
                                    {{ sub.status === 'active' ? $t('admin.unsubscribe') : $t('admin.subscribe') }}
                                </button>
                                <button @click="deleteSubscriber(sub)" class="text-red-400 hover:text-red-300">{{ $t('common.delete') }}</button>
                            </td>
                        </tr>
                        <tr v-if="subscribers.length === 0">
                            <td colspan="5" class="py-8 text-center text-gray-500">{{ $t('admin.no_subscribers') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppCard>

        <!-- Modal (Create) -->
        <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm">
            <AppCard class="w-full max-w-md">
                <template #header>
                    <h2 class="text-xl font-semibold text-white">{{ $t('admin.add_subscriber') }}</h2>
                </template>
                <form @submit.prevent="submitForm" class="space-y-4 mt-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">{{ $t('common.email') }}</label>
                        <AppInput v-model="form.email" type="email" required />
                        <p class="text-red-400 text-xs mt-1" v-if="form.errors.email">{{ form.errors.email }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">{{ $t('common.name') }} ({{ $t('common.optional') }})</label>
                        <AppInput v-model="form.name" type="text" />
                    </div>
                    
                    <div class="flex justify-end space-x-3 rtl:space-x-reverse pt-4 border-t border-white/10">
                        <AppButton type="button" @click="closeModal" variant="secondary">{{ $t('common.cancel') }}</AppButton>
                        <AppButton type="submit" variant="primary" :disabled="form.processing">{{ $t('common.save') }}</AppButton>
                    </div>
                </form>
            </AppCard>
        </div>
    </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import AdminLayout from '../../../Core/Layouts/AdminLayout.vue';
import AppCard from '../../../Components/AppCard.vue';
import AppButton from '../../../Components/AppButton.vue';
import AppInput from '../../../Components/AppInput.vue';

const props = defineProps({
    subscribers: Array
});

const isModalOpen = ref(false);
const form = useForm({ email: '', name: '' });

const openCreateModal = () => { form.reset(); isModalOpen.value = true; };
const closeModal = () => { isModalOpen.value = false; };
const submitForm = () => { form.post(route('admin.newsletter.subscribers.store'), { onSuccess: () => closeModal() }); };
const toggleStatus = (sub) => { router.post(route('admin.newsletter.subscribers.toggle', sub.id), {}, { preserveScroll: true }); };
const deleteSubscriber = (sub) => {
    if (confirm('Are you sure?')) {
        router.delete(route('admin.newsletter.subscribers.destroy', sub.id), { preserveScroll: true });
    }
};
</script>
