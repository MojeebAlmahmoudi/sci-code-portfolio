<template>
    <AdminLayout>
        <Head :title="$t('admin.services')" />

        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-white mb-2">{{ $t('admin.services') }}</h1>
                <p class="text-gray-400">{{ $t('admin.services_desc') }}</p>
            </div>
            <AppButton @click="openCreateModal" variant="primary">
                {{ $t('admin.add_service') }}
            </AppButton>
        </div>

        <AppCard>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-white/10 text-gray-400 text-sm">
                            <th class="py-4 px-4 font-medium">{{ $t('admin.services') }}</th>
                            <th class="py-4 px-4 font-medium">Starting Price</th>
                            <th class="py-4 px-4 font-medium">{{ $t('admin.order') }}</th>
                            <th class="py-4 px-4 font-medium text-right">{{ $t('common.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <tr v-for="service in services" :key="service.id" class="border-b border-white/5 hover:bg-white/5 transition-colors">
                            <td class="py-4 px-4 text-white"><span class="font-medium">{{ service.title }}</span></td>
                            <td class="py-4 px-4 text-gray-300">{{ service.starting_price ? '$' + service.starting_price : 'Custom' }}</td>
                            <td class="py-4 px-4 text-gray-400">{{ service.sort_order }}</td>
                            <td class="py-4 px-4 text-right space-x-2 rtl:space-x-reverse">
                                <button @click="toggleService(service)" class="text-sm px-2 py-1 rounded" :class="service.is_active ? 'text-green-400 bg-green-400/10' : 'text-gray-400 bg-gray-400/10'">
                                    {{ service.is_active ? $t('common.active') : $t('common.inactive') }}
                                </button>
                                <button @click="openEditModal(service)" class="text-blue-400 hover:text-blue-300">{{ $t('common.edit') }}</button>
                                <button @click="deleteService(service)" class="text-red-400 hover:text-red-300">{{ $t('common.delete') }}</button>
                            </td>
                        </tr>
                        <tr v-if="services.length === 0">
                            <td colspan="4" class="py-8 text-center text-gray-500">{{ $t('admin.no_services') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppCard>

        <!-- Service Modal -->
        <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm">
            <AppCard class="w-full max-w-lg">
                <template #header>
                    <h2 class="text-xl font-semibold text-white">{{ editingService ? $t('common.edit') + ' ' + $t('admin.services') : $t('admin.add_service') }}</h2>
                </template>
                <form @submit.prevent="submitForm" class="space-y-4 mt-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">{{ $t('common.title') }}</label>
                        <AppInput v-model="form.title" type="text" required />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">{{ $t('common.description') }}</label>
                        <textarea v-model="form.description" rows="3" class="w-full bg-black/20 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50" required></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Starting Price ($)</label>
                            <AppInput v-model="form.starting_price" type="number" step="0.01" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Icon</label>
                            <AppInput v-model="form.icon" type="text" />
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">{{ $t('admin.order') }}</label>
                            <AppInput v-model="form.sort_order" type="number" required />
                        </div>
                        <div class="flex items-center space-x-2 rtl:space-x-reverse pt-8">
                            <input type="checkbox" id="is_active" v-model="form.is_active" class="w-4 h-4 rounded border-gray-300 text-primary-600 shadow-sm focus:ring-primary-500">
                            <label for="is_active" class="text-sm text-gray-300">{{ $t('common.active') }}</label>
                        </div>
                    </div>
                    <div class="flex justify-end space-x-3 rtl:space-x-reverse pt-4">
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

const props = defineProps({ services: Array });
const isModalOpen = ref(false);
const editingService = ref(null);
const form = useForm({ title: '', description: '', icon: '', starting_price: null, sort_order: 0, is_active: true });

const openCreateModal = () => { editingService.value = null; form.reset(); isModalOpen.value = true; };
const openEditModal = (service) => {
    editingService.value = service;
    Object.assign(form, { title: service.title, description: service.description, icon: service.icon, starting_price: service.starting_price, sort_order: service.sort_order, is_active: service.is_active });
    isModalOpen.value = true;
};
const closeModal = () => { isModalOpen.value = false; };
const submitForm = () => {
    if (editingService.value) {
        form.put(route('admin.services.update', editingService.value.id), { onSuccess: () => closeModal() });
    } else {
        form.post(route('admin.services.store'), { onSuccess: () => closeModal() });
    }
};
const toggleService = (service) => { router.post(route('admin.services.toggle', service.id), {}, { preserveScroll: true }); };
const deleteService = (service) => {
    if (confirm('Are you sure?')) { router.delete(route('admin.services.destroy', service.id), { preserveScroll: true }); }
};
</script>
