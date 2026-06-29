<template>
    <AdminLayout>
        <Head :title="$t('admin.certifications')" />

        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-white mb-2">{{ $t('admin.certifications') }}</h1>
                <p class="text-gray-400">Manage your certifications and credentials.</p>
            </div>
            <AppButton @click="openCreateModal" variant="primary">
                Add Certification
            </AppButton>
        </div>

        <AppCard>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-white/10 text-gray-400 text-sm">
                            <th class="py-4 px-4 font-medium">Certification</th>
                            <th class="py-4 px-4 font-medium">Issue Date</th>
                            <th class="py-4 px-4 font-medium">Order</th>
                            <th class="py-4 px-4 font-medium text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <tr v-for="cert in certifications" :key="cert.id" class="border-b border-white/5 hover:bg-white/5 transition-colors">
                            <td class="py-4 px-4 text-white">
                                <span class="font-medium block">{{ cert.name }}</span>
                                <span class="text-xs text-gray-400">{{ cert.organization }}</span>
                            </td>
                            <td class="py-4 px-4 text-gray-300">
                                {{ cert.issue_date }}
                            </td>
                            <td class="py-4 px-4 text-gray-400">{{ cert.sort_order }}</td>
                            <td class="py-4 px-4 text-right space-x-2 rtl:space-x-reverse">
                                <button @click="toggleCert(cert)" class="text-sm px-2 py-1 rounded" :class="cert.is_visible ? 'text-green-400 bg-green-400/10' : 'text-gray-400 bg-gray-400/10'">
                                    {{ cert.is_visible ? 'Visible' : 'Hidden' }}
                                </button>
                                <button @click="openEditModal(cert)" class="text-blue-400 hover:text-blue-300">Edit</button>
                                <button @click="deleteCert(cert)" class="text-red-400 hover:text-red-300">Delete</button>
                            </td>
                        </tr>
                        <tr v-if="certifications.length === 0">
                            <td colspan="4" class="py-8 text-center text-gray-500">No certifications found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppCard>

        <!-- Modal (Create/Edit) -->
        <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm">
            <AppCard class="w-full max-w-lg max-h-[90vh] overflow-y-auto">
                <template #header>
                    <h2 class="text-xl font-semibold text-white">{{ editingCert ? 'Edit Certification' : 'Add Certification' }}</h2>
                </template>
                <form @submit.prevent="submitForm" class="space-y-4 mt-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Name</label>
                            <AppInput v-model="form.name" type="text" required />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Organization</label>
                            <AppInput v-model="form.organization" type="text" required />
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Issue Date</label>
                            <AppInput v-model="form.issue_date" type="date" required />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Expiration Date</label>
                            <AppInput v-model="form.expiration_date" type="date" />
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Credential ID</label>
                            <AppInput v-model="form.credential_id" type="text" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Credential URL</label>
                            <AppInput v-model="form.credential_url" type="url" />
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Sort Order</label>
                            <AppInput v-model="form.sort_order" type="number" required />
                        </div>
                        <div class="flex items-center space-x-2 rtl:space-x-reverse pt-8">
                            <input type="checkbox" id="is_visible" v-model="form.is_visible" class="w-4 h-4 rounded border-gray-300 text-primary-600 shadow-sm focus:ring-primary-500">
                            <label for="is_visible" class="text-sm text-gray-300">Visible</label>
                        </div>
                    </div>
                    
                    <div class="flex justify-end space-x-3 rtl:space-x-reverse pt-4 border-t border-white/10">
                        <AppButton type="button" @click="closeModal" variant="secondary">Cancel</AppButton>
                        <AppButton type="submit" variant="primary" :disabled="form.processing">Save</AppButton>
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
    certifications: Array
});

const isModalOpen = ref(false);
const editingCert = ref(null);

const form = useForm({
    name: '',
    organization: '',
    issue_date: '',
    expiration_date: '',
    credential_id: '',
    credential_url: '',
    image: '',
    sort_order: 0,
    is_visible: true,
});

const openCreateModal = () => {
    editingCert.value = null;
    form.reset();
    isModalOpen.value = true;
};

const openEditModal = (cert) => {
    editingCert.value = cert;
    form.name = cert.name;
    form.organization = cert.organization;
    form.issue_date = cert.issue_date;
    form.expiration_date = cert.expiration_date || '';
    form.credential_id = cert.credential_id || '';
    form.credential_url = cert.credential_url || '';
    form.image = cert.image || '';
    form.sort_order = cert.sort_order;
    form.is_visible = cert.is_visible;
    isModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
};

const submitForm = () => {
    if (editingCert.value) {
        form.put(route('admin.certifications.update', editingCert.value.id), {
            onSuccess: () => closeModal()
        });
    } else {
        form.post(route('admin.certifications.store'), {
            onSuccess: () => closeModal()
        });
    }
};

const toggleCert = (cert) => {
    router.post(route('admin.certifications.toggle', cert.id), {}, { preserveScroll: true });
};

const deleteCert = (cert) => {
    if (confirm('Are you sure you want to delete this certification?')) {
        router.delete(route('admin.certifications.destroy', cert.id), { preserveScroll: true });
    }
};
</script>
