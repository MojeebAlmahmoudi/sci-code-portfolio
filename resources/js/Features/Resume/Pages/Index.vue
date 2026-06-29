<template>
    <AdminLayout>
        <Head :title="$t('admin.resume')" />

        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-white mb-2">{{ $t('admin.resume') }}</h1>
                <p class="text-gray-400">{{ $t('admin.resume_desc') }}</p>
            </div>
            <AppButton @click="openCreateModal" variant="primary">
                {{ $t('admin.upload_resume') }}
            </AppButton>
        </div>

        <AppCard>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-white/10 text-gray-400 text-sm">
                            <th class="py-4 px-4 font-medium">{{ $t('common.title') }}</th>
                            <th class="py-4 px-4 font-medium">{{ $t('admin.file_name') }}</th>
                            <th class="py-4 px-4 font-medium">{{ $t('admin.downloads') }}</th>
                            <th class="py-4 px-4 font-medium">{{ $t('common.status') }}</th>
                            <th class="py-4 px-4 font-medium text-right">{{ $t('common.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <tr v-for="resume in resumes" :key="resume.id" class="border-b border-white/5 hover:bg-white/5 transition-colors">
                            <td class="py-4 px-4 text-white font-medium">{{ resume.title || '-' }}</td>
                            <td class="py-4 px-4 text-gray-300">
                                <a :href="'/storage/' + resume.file_path" target="_blank" class="text-blue-400 hover:underline">
                                    {{ resume.file_name }}
                                </a>
                            </td>
                            <td class="py-4 px-4 text-gray-400">{{ resume.downloads }}</td>
                            <td class="py-4 px-4">
                                <span class="px-2 py-1 text-xs rounded-full" :class="resume.is_active ? 'bg-green-500/10 text-green-400' : 'bg-gray-500/10 text-gray-400'">
                                    {{ resume.is_active ? $t('common.active') : $t('common.inactive') }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-right space-x-2 rtl:space-x-reverse">
                                <button v-if="!resume.is_active" @click="activateResume(resume)" class="text-green-400 hover:text-green-300">{{ $t('admin.set_active') }}</button>
                                <button @click="deleteResume(resume)" class="text-red-400 hover:text-red-300">{{ $t('common.delete') }}</button>
                            </td>
                        </tr>
                        <tr v-if="resumes.length === 0">
                            <td colspan="5" class="py-8 text-center text-gray-500">{{ $t('admin.no_resumes') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppCard>

        <!-- Modal (Upload) -->
        <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm">
            <AppCard class="w-full max-w-md">
                <template #header>
                    <h2 class="text-xl font-semibold text-white">{{ $t('admin.upload_resume') }}</h2>
                </template>
                <form @submit.prevent="submitForm" class="space-y-4 mt-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">{{ $t('common.title') }} ({{ $t('common.optional') }})</label>
                        <AppInput v-model="form.title" type="text" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">{{ $t('admin.file_name') }} (PDF)</label>
                        <input type="file" @change="handleFileChange" accept="application/pdf" class="w-full bg-black/20 border border-white/10 rounded-xl px-4 py-2.5 text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50" required />
                        <p class="text-red-400 text-xs mt-1" v-if="form.errors.file">{{ form.errors.file }}</p>
                    </div>
                    <div class="flex justify-end space-x-3 rtl:space-x-reverse pt-4 border-t border-white/10">
                        <AppButton type="button" @click="closeModal" variant="secondary">{{ $t('common.cancel') }}</AppButton>
                        <AppButton type="submit" variant="primary" :disabled="form.processing">{{ $t('common.upload') }}</AppButton>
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

const props = defineProps({ resumes: Array });
const isModalOpen = ref(false);
const form = useForm({ title: '', file: null });

const openCreateModal = () => { form.reset(); isModalOpen.value = true; };
const closeModal = () => { isModalOpen.value = false; };
const handleFileChange = (e) => { form.file = e.target.files[0]; };
const submitForm = () => { form.post(route('admin.resume.store'), { onSuccess: () => closeModal() }); };
const activateResume = (resume) => { router.post(route('admin.resume.activate', resume.id), {}, { preserveScroll: true }); };
const deleteResume = (resume) => {
    if (confirm('Are you sure?')) {
        router.delete(route('admin.resume.destroy', resume.id), { preserveScroll: true });
    }
};
</script>
