<template>
    <AdminLayout>
        <Head :title="$t('admin.timeline')" />

        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-white mb-2">{{ $t('admin.timeline') }}</h1>
                <p class="text-gray-400">Manage your experience and education history.</p>
            </div>
            <AppButton @click="openCreateModal" variant="primary">
                Add Entry
            </AppButton>
        </div>

        <AppCard>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-white/10 text-gray-400 text-sm">
                            <th class="py-4 px-4 font-medium">Title & Company</th>
                            <th class="py-4 px-4 font-medium">Type</th>
                            <th class="py-4 px-4 font-medium">Duration</th>
                            <th class="py-4 px-4 font-medium">Order</th>
                            <th class="py-4 px-4 font-medium text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <tr v-for="entry in timelines" :key="entry.id" class="border-b border-white/5 hover:bg-white/5 transition-colors">
                            <td class="py-4 px-4 text-white">
                                <span class="font-medium block">{{ entry.title }}</span>
                                <span class="text-xs text-gray-400">{{ entry.company }}</span>
                            </td>
                            <td class="py-4 px-4 text-gray-300 capitalize">
                                <span class="px-2 py-1 text-xs rounded-full" :class="entry.type === 'experience' ? 'bg-blue-500/10 text-blue-400' : 'bg-purple-500/10 text-purple-400'">
                                    {{ entry.type }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-gray-300">
                                {{ entry.start_date }} - {{ entry.is_current ? 'Present' : entry.end_date }}
                            </td>
                            <td class="py-4 px-4 text-gray-400">{{ entry.sort_order }}</td>
                            <td class="py-4 px-4 text-right space-x-2 rtl:space-x-reverse">
                                <button @click="toggleEntry(entry)" class="text-sm px-2 py-1 rounded" :class="entry.is_active ? 'text-green-400 bg-green-400/10' : 'text-gray-400 bg-gray-400/10'">
                                    {{ entry.is_active ? 'Active' : 'Hidden' }}
                                </button>
                                <button @click="openEditModal(entry)" class="text-blue-400 hover:text-blue-300">Edit</button>
                                <button @click="deleteEntry(entry)" class="text-red-400 hover:text-red-300">Delete</button>
                            </td>
                        </tr>
                        <tr v-if="timelines.length === 0">
                            <td colspan="5" class="py-8 text-center text-gray-500">No timeline entries found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppCard>

        <!-- Timeline Modal (Create/Edit) -->
        <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm">
            <AppCard class="w-full max-w-lg max-h-[90vh] overflow-y-auto">
                <template #header>
                    <h2 class="text-xl font-semibold text-white">{{ editingEntry ? 'Edit Entry' : 'Add Entry' }}</h2>
                </template>
                <form @submit.prevent="submitForm" class="space-y-4 mt-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Title / Role</label>
                            <AppInput v-model="form.title" type="text" required />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Company / Institution</label>
                            <AppInput v-model="form.company" type="text" required />
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Type</label>
                        <select v-model="form.type" class="w-full bg-black/20 border border-white/10 rounded-xl px-4 py-2.5 text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50" required>
                            <option value="experience">Experience</option>
                            <option value="education">Education</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Start Date</label>
                            <AppInput v-model="form.start_date" type="date" required />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">End Date</label>
                            <AppInput v-model="form.end_date" type="date" :disabled="form.is_current" :required="!form.is_current" />
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center space-x-2 rtl:space-x-reverse">
                            <input type="checkbox" id="is_current" v-model="form.is_current" @change="handleCurrentChange" class="w-4 h-4 rounded border-gray-300 text-primary-600 shadow-sm focus:ring-primary-500">
                            <label for="is_current" class="text-sm text-gray-300">I currently work/study here</label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Description</label>
                        <textarea v-model="form.description" rows="3" class="w-full bg-black/20 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50"></textarea>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Sort Order</label>
                            <AppInput v-model="form.sort_order" type="number" required />
                        </div>
                        <div class="flex items-center space-x-2 rtl:space-x-reverse pt-8">
                            <input type="checkbox" id="is_active" v-model="form.is_active" class="w-4 h-4 rounded border-gray-300 text-primary-600 shadow-sm focus:ring-primary-500">
                            <label for="is_active" class="text-sm text-gray-300">Active</label>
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
    timelines: Array
});

const isModalOpen = ref(false);
const editingEntry = ref(null);

const form = useForm({
    title: '',
    company: '',
    type: 'experience',
    start_date: '',
    end_date: '',
    is_current: false,
    description: '',
    sort_order: 0,
    is_active: true,
});

const handleCurrentChange = () => {
    if (form.is_current) {
        form.end_date = '';
    }
};

const openCreateModal = () => {
    editingEntry.value = null;
    form.reset();
    isModalOpen.value = true;
};

const openEditModal = (entry) => {
    editingEntry.value = entry;
    form.title = entry.title;
    form.company = entry.company;
    form.type = entry.type;
    form.start_date = entry.start_date;
    form.end_date = entry.end_date || '';
    form.is_current = entry.is_current;
    form.description = entry.description;
    form.sort_order = entry.sort_order;
    form.is_active = entry.is_active;
    isModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
};

const submitForm = () => {
    if (editingEntry.value) {
        form.put(route('admin.timeline.update', editingEntry.value.id), {
            onSuccess: () => closeModal()
        });
    } else {
        form.post(route('admin.timeline.store'), {
            onSuccess: () => closeModal()
        });
    }
};

const toggleEntry = (entry) => {
    router.post(route('admin.timeline.toggle', entry.id), {}, { preserveScroll: true });
};

const deleteEntry = (entry) => {
    if (confirm('Are you sure you want to delete this entry?')) {
        router.delete(route('admin.timeline.destroy', entry.id), { preserveScroll: true });
    }
};
</script>
