<template>
    <AdminLayout>
        <Head :title="$t('admin.testimonials')" />

        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-white mb-2">{{ $t('admin.testimonials') }}</h1>
                <p class="text-gray-400">Manage client reviews and testimonials.</p>
            </div>
            <AppButton @click="openCreateModal" variant="primary">
                Add Testimonial
            </AppButton>
        </div>

        <AppCard>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-white/10 text-gray-400 text-sm">
                            <th class="py-4 px-4 font-medium">Client</th>
                            <th class="py-4 px-4 font-medium">Rating</th>
                            <th class="py-4 px-4 font-medium">Order</th>
                            <th class="py-4 px-4 font-medium text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <tr v-for="test in testimonials" :key="test.id" class="border-b border-white/5 hover:bg-white/5 transition-colors">
                            <td class="py-4 px-4 text-white">
                                <span class="font-medium block">{{ test.client_name }}</span>
                                <span class="text-xs text-gray-400">{{ test.client_title }}</span>
                            </td>
                            <td class="py-4 px-4 text-gray-300">
                                {{ test.rating }} / 5
                            </td>
                            <td class="py-4 px-4 text-gray-400">{{ test.sort_order }}</td>
                            <td class="py-4 px-4 text-right space-x-2 rtl:space-x-reverse">
                                <button @click="toggleTest(test)" class="text-sm px-2 py-1 rounded" :class="test.is_visible ? 'text-green-400 bg-green-400/10' : 'text-gray-400 bg-gray-400/10'">
                                    {{ test.is_visible ? 'Visible' : 'Hidden' }}
                                </button>
                                <button @click="openEditModal(test)" class="text-blue-400 hover:text-blue-300">Edit</button>
                                <button @click="deleteTest(test)" class="text-red-400 hover:text-red-300">Delete</button>
                            </td>
                        </tr>
                        <tr v-if="testimonials.length === 0">
                            <td colspan="4" class="py-8 text-center text-gray-500">No testimonials found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppCard>

        <!-- Modal (Create/Edit) -->
        <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm">
            <AppCard class="w-full max-w-lg max-h-[90vh] overflow-y-auto">
                <template #header>
                    <h2 class="text-xl font-semibold text-white">{{ editingTest ? 'Edit Testimonial' : 'Add Testimonial' }}</h2>
                </template>
                <form @submit.prevent="submitForm" class="space-y-4 mt-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Client Name</label>
                            <AppInput v-model="form.client_name" type="text" required />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Client Title</label>
                            <AppInput v-model="form.client_title" type="text" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Content</label>
                        <textarea v-model="form.content" rows="4" class="w-full bg-black/20 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50" required></textarea>
                    </div>
                    
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Rating (1-5)</label>
                            <AppInput v-model="form.rating" type="number" min="1" max="5" required />
                        </div>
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
    testimonials: Array
});

const isModalOpen = ref(false);
const editingTest = ref(null);

const form = useForm({
    client_name: '',
    client_title: '',
    client_image: '',
    content: '',
    rating: 5,
    sort_order: 0,
    is_visible: true,
});

const openCreateModal = () => {
    editingTest.value = null;
    form.reset();
    isModalOpen.value = true;
};

const openEditModal = (test) => {
    editingTest.value = test;
    form.client_name = test.client_name;
    form.client_title = test.client_title || '';
    form.client_image = test.client_image || '';
    form.content = test.content;
    form.rating = test.rating;
    form.sort_order = test.sort_order;
    form.is_visible = test.is_visible;
    isModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
};

const submitForm = () => {
    if (editingTest.value) {
        form.put(route('admin.testimonials.update', editingTest.value.id), {
            onSuccess: () => closeModal()
        });
    } else {
        form.post(route('admin.testimonials.store'), {
            onSuccess: () => closeModal()
        });
    }
};

const toggleTest = (test) => {
    router.post(route('admin.testimonials.toggle', test.id), {}, { preserveScroll: true });
};

const deleteTest = (test) => {
    if (confirm('Are you sure you want to delete this testimonial?')) {
        router.delete(route('admin.testimonials.destroy', test.id), { preserveScroll: true });
    }
};
</script>
