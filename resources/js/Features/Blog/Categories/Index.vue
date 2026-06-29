<template>
    <AdminLayout>
        <Head :title="$t('admin.categories')" />

        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-white mb-2">{{ $t('admin.categories') }}</h1>
                <p class="text-gray-400">{{ $t('admin.categories_desc') }}</p>
            </div>
            <AppButton @click="openCreateModal" variant="primary">
                {{ $t('admin.add_category') }}
            </AppButton>
        </div>

        <AppCard>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-white/10 text-gray-400 text-sm">
                            <th class="py-4 px-4 font-medium">{{ $t('admin.categories') }}</th>
                            <th class="py-4 px-4 font-medium">Slug</th>
                            <th class="py-4 px-4 font-medium">{{ $t('admin.order') }}</th>
                            <th class="py-4 px-4 font-medium text-right">{{ $t('common.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <tr v-for="cat in categories" :key="cat.id" class="border-b border-white/5 hover:bg-white/5 transition-colors">
                            <td class="py-4 px-4 text-white">
                                <span class="font-medium block">{{ cat.name }}</span>
                            </td>
                            <td class="py-4 px-4 text-gray-400">
                                {{ cat.slug }}
                            </td>
                            <td class="py-4 px-4 text-gray-400">{{ cat.sort_order }}</td>
                            <td class="py-4 px-4 text-right space-x-2 rtl:space-x-reverse">
                                <button @click="toggleCat(cat)" class="text-sm px-2 py-1 rounded" :class="cat.is_active ? 'text-green-400 bg-green-400/10' : 'text-gray-400 bg-gray-400/10'">
                                    {{ cat.is_active ? $t('common.active') : $t('common.inactive') }}
                                </button>
                                <button @click="openEditModal(cat)" class="text-blue-400 hover:text-blue-300">{{ $t('common.edit') }}</button>
                                <button @click="deleteCat(cat)" class="text-red-400 hover:text-red-300">{{ $t('common.delete') }}</button>
                            </td>
                        </tr>
                        <tr v-if="categories.length === 0">
                            <td colspan="4" class="py-8 text-center text-gray-500">{{ $t('admin.no_categories') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppCard>

        <!-- Modal (Create/Edit) -->
        <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm">
            <AppCard class="w-full max-w-lg max-h-[90vh] overflow-y-auto">
                <template #header>
                    <h2 class="text-xl font-semibold text-white">{{ editingCat ? $t('common.edit') + ' ' + $t('admin.categories') : $t('admin.add_category') }}</h2>
                </template>
                <form @submit.prevent="submitForm" class="space-y-4 mt-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">{{ $t('common.name') }}</label>
                            <AppInput v-model="form.name" type="text" required @input="generateSlug" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Slug</label>
                            <AppInput v-model="form.slug" type="text" required />
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">{{ $t('common.description') }}</label>
                        <textarea v-model="form.description" rows="3" class="w-full bg-black/20 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50"></textarea>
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
    categories: Array
});

const isModalOpen = ref(false);
const editingCat = ref(null);

const form = useForm({
    name: '',
    slug: '',
    description: '',
    sort_order: 0,
    is_active: true,
});

const generateSlug = () => {
    if (!form.slug || form.slug === form.name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, '')) {
        form.slug = form.name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, '');
    }
};

const openCreateModal = () => {
    editingCat.value = null;
    form.reset();
    isModalOpen.value = true;
};

const openEditModal = (cat) => {
    editingCat.value = cat;
    form.name = cat.name;
    form.slug = cat.slug;
    form.description = cat.description || '';
    form.sort_order = cat.sort_order;
    form.is_active = cat.is_active;
    isModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
};

const submitForm = () => {
    if (editingCat.value) {
        form.put(route('admin.categories.update', editingCat.value.id), {
            onSuccess: () => closeModal()
        });
    } else {
        form.post(route('admin.categories.store'), {
            onSuccess: () => closeModal()
        });
    }
};

const toggleCat = (cat) => {
    router.post(route('admin.categories.toggle', cat.id), {}, { preserveScroll: true });
};

const deleteCat = (cat) => {
    if (confirm('Are you sure you want to delete this category?')) {
        router.delete(route('admin.categories.destroy', cat.id), { preserveScroll: true });
    }
};
</script>
