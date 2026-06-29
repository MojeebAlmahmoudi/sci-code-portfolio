<template>
    <AdminLayout>
        <Head title="Resources Management | إدارة الموارد" />

        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-white mb-2">Resources Management | إدارة الموارد</h1>
                <p class="text-gray-400">Add, edit, or configure free and email-gated downloadable resources.</p>
            </div>
            <AppButton @click="openCreateModal" variant="primary">Add New Resource / إضافة مورد جديد</AppButton>
        </div>

        <AppCard>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-white/10 text-gray-400 text-sm">
                            <th class="py-4 px-4 font-medium">Title / العنوان</th>
                            <th class="py-4 px-4 font-medium">File Path / الملف</th>
                            <th class="py-4 px-4 font-medium">Downloads / التحميلات</th>
                            <th class="py-4 px-4 font-medium">Type / النوع</th>
                            <th class="py-4 px-4 font-medium">Status / الحالة</th>
                            <th class="py-4 px-4 font-medium text-right">Actions / إجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <tr v-for="res in resources" :key="res.id" class="border-b border-white/5 hover:bg-white/5 transition-colors">
                            <td class="py-4 px-4 text-white">
                                <span class="font-medium block">{{ $tVar(res.title) }}</span>
                                <span class="text-xs text-gray-400 block">slug: {{ res.slug }}</span>
                            </td>
                            <td class="py-4 px-4 text-gray-300 font-mono text-xs">
                                {{ res.file_path }}
                            </td>
                            <td class="py-4 px-4 text-white font-mono">
                                {{ res.download_count }}
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2 py-1 text-xs rounded-full" :class="res.is_gated ? 'bg-purple-500/10 text-purple-400 border border-purple-500/20' : 'bg-green-500/10 text-green-400 border border-green-500/20'">
                                    {{ res.is_gated ? 'Gated (Email Capture) / مغلق' : 'Free Direct / مجاني' }}
                                </span>
                            </td>
                            <td class="py-4 px-4">
                                <button @click="toggleStatus(res)" class="px-2 py-1 text-xs rounded-full transition-colors" :class="res.is_active ? 'bg-green-500/10 text-green-400 hover:bg-green-500/20' : 'bg-red-500/10 text-red-400 hover:bg-red-500/20'">
                                    {{ res.is_active ? 'Active / نشط' : 'Inactive / معطل' }}
                                </button>
                            </td>
                            <td class="py-4 px-4 text-right space-x-2 rtl:space-x-reverse">
                                <button @click="openEditModal(res)" class="text-blue-400 hover:text-blue-300 font-medium">
                                    {{ $t('common.edit') || 'Edit' }}
                                </button>
                                <button @click="deleteResource(res)" class="text-red-400 hover:text-red-300">
                                    {{ $t('common.delete') || 'Delete' }}
                                </button>
                            </td>
                        </tr>
                        <tr v-if="resources.length === 0">
                            <td colspan="6" class="py-8 text-center text-gray-500">No resources found / لا يوجد موارد حالياً.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppCard>

        <!-- Create/Edit Modal -->
        <div v-if="modalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm overflow-y-auto p-4">
            <AppCard class="w-full max-w-2xl max-h-[90vh] flex flex-col overflow-y-auto">
                <template #header>
                    <div class="flex justify-between items-center">
                        <h2 class="text-xl font-semibold text-white">
                            {{ isEdit ? 'Edit Resource / تعديل المورد' : 'Add New Resource / إضافة مورد جديد' }}
                        </h2>
                        <button @click="closeModal" class="text-gray-400 hover:text-white">&times;</button>
                    </div>
                </template>

                <form @submit.prevent="submitForm" class="space-y-6 mt-4 p-2">
                    <!-- Title EN & AR -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-400 mb-1">Title (EN) / العنوان بالإنجليزي</label>
                            <input v-model="form.title.en" type="text" required class="w-full bg-white/5 border border-white/10 rounded-xl text-white py-2 px-4 focus:ring-primary-500 focus:border-primary-500 text-sm" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-400 mb-1">Title (AR) / العنوان بالعربي</label>
                            <input v-model="form.title.ar" type="text" required dir="rtl" class="w-full bg-white/5 border border-white/10 rounded-xl text-white py-2 px-4 focus:ring-primary-500 focus:border-primary-500 text-sm" />
                        </div>
                    </div>

                    <!-- Slug -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 mb-1">Slug (URL link)</label>
                        <input v-model="form.slug" type="text" required class="w-full bg-white/5 border border-white/10 rounded-xl text-white py-2 px-4 focus:ring-primary-500 focus:border-primary-500 text-sm" placeholder="e.g. laravel-cheat-sheet" />
                    </div>

                    <!-- Description EN & AR -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-400 mb-1">Description (EN)</label>
                            <textarea v-model="form.description.en" rows="3" class="w-full bg-white/5 border border-white/10 rounded-xl text-white py-2 px-4 focus:ring-primary-500 focus:border-primary-500 text-sm"></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-400 mb-1">Description (AR)</label>
                            <textarea v-model="form.description.ar" rows="3" dir="rtl" class="w-full bg-white/5 border border-white/10 rounded-xl text-white py-2 px-4 focus:ring-primary-500 focus:border-primary-500 text-sm"></textarea>
                        </div>
                    </div>

                    <!-- File Source (Upload vs URL) -->
                    <div class="space-y-3">
                        <label class="block text-xs font-semibold text-gray-400">File Source / مصدر الملف</label>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">Upload File / رفع ملف</label>
                                <input @change="handleFileUpload" type="file" class="w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-primary-600/20 file:text-primary-400 hover:file:bg-primary-600/30" />
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">Or External File URL / أو رابط ملف خارجي</label>
                                <input v-model="form.file_url" type="url" class="w-full bg-white/5 border border-white/10 rounded-xl text-white py-2 px-4 focus:ring-primary-500 focus:border-primary-500 text-sm" placeholder="https://example.com/file.zip" />
                            </div>
                        </div>
                    </div>

                    <!-- Switches & Sort Order -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-400 mb-1">Type / نوع الملف</label>
                            <select v-model="form.is_gated" class="w-full bg-white/5 border border-white/10 rounded-xl text-white py-2 px-4 text-sm">
                                <option :value="false">Free Direct / مجاني مباشر</option>
                                <option :value="true">Gated (Email Capture) / مغلق بالبريد</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-400 mb-1">Status / الحالة</label>
                            <select v-model="form.is_active" class="w-full bg-white/5 border border-white/10 rounded-xl text-white py-2 px-4 text-sm">
                                <option :value="true">Active / نشط</option>
                                <option :value="false">Inactive / معطل</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-400 mb-1">Sort Order / الترتيب</label>
                            <input v-model="form.sort_order" type="number" required class="w-full bg-white/5 border border-white/10 rounded-xl text-white py-2 px-4 focus:ring-primary-500 focus:border-primary-500 text-sm" />
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 rtl:space-x-reverse mt-6">
                        <AppButton type="button" @click="closeModal" variant="secondary">Cancel</AppButton>
                        <AppButton type="submit" :disabled="form.processing" variant="primary">
                            {{ isEdit ? 'Save Changes' : 'Create Resource' }}
                        </AppButton>
                    </div>
                </form>
            </AppCard>
        </div>
    </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import AdminLayout from '../../../../Core/Layouts/AdminLayout.vue';
import AppCard from '../../../../Components/AppCard.vue';
import AppButton from '../../../../Components/AppButton.vue';

const props = defineProps({
    resources: Array
});

const modalOpen = ref(false);
const isEdit = ref(false);
const currentResourceId = ref(null);

const form = useForm({
    title: { en: '', ar: '' },
    slug: '',
    description: { en: '', ar: '' },
    file: null,
    file_url: '',
    is_gated: false,
    is_active: true,
    sort_order: 0
});

const handleFileUpload = (e) => {
    form.file = e.target.files[0];
};

const openCreateModal = () => {
    isEdit.value = false;
    currentResourceId.value = null;
    form.reset();
    modalOpen.value = true;
};

const openEditModal = (res) => {
    isEdit.value = true;
    currentResourceId.value = res.id;
    
    form.title = { 
        en: res.title.en || '', 
        ar: res.title.ar || '' 
    };
    form.slug = res.slug;
    form.description = { 
        en: res.description?.en || '', 
        ar: res.description?.ar || '' 
    };
    form.file = null;
    form.file_url = filterVarUrl(res.file_path) ? res.file_path : '';
    form.is_gated = res.is_gated;
    form.is_active = res.is_active;
    form.sort_order = res.sort_order;
    
    modalOpen.value = true;
};

const closeModal = () => {
    modalOpen.value = false;
};

const filterVarUrl = (path) => {
    return path.startsWith('http://') || path.startsWith('https://');
};

const submitForm = () => {
    if (isEdit.value) {
        // Since Laravel has issues processing multipart/form-data on PUT/PATCH requests directly,
        // we can use POST method with _method: 'PUT' parameter
        form.transform((data) => ({
            ...data,
            _method: 'PUT'
        })).post(route('admin.resources.update', currentResourceId.value), {
            onSuccess: () => closeModal(),
            preserveScroll: true
        });
    } else {
        form.post(route('admin.resources.store'), {
            onSuccess: () => closeModal(),
            preserveScroll: true
        });
    }
};

const toggleStatus = (res) => {
    router.post(route('admin.resources.toggle', res.id), {}, { preserveScroll: true });
};

const deleteResource = (res) => {
    if (confirm('Are you sure you want to delete this resource?')) {
        router.delete(route('admin.resources.destroy', res.id), { preserveScroll: true });
    }
};
</script>
