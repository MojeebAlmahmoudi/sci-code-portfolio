<template>
    <AdminLayout>
        <Head :title="$t('admin.skills')" />

        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-white mb-2">{{ $t('admin.skills') }}</h1>
                <p class="text-gray-400">{{ $t('admin.skills_desc') }}</p>
            </div>
            <AppButton @click="openCreateModal" variant="primary">
                {{ $t('admin.add_skill') }}
            </AppButton>
        </div>

        <AppCard>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-white/10 text-gray-400 text-sm">
                            <th class="py-4 px-4 font-medium">{{ $t('common.name') }}</th>
                            <th class="py-4 px-4 font-medium">{{ $t('admin.categories') }}</th>
                            <th class="py-4 px-4 font-medium">Proficiency</th>
                            <th class="py-4 px-4 font-medium">{{ $t('admin.order') }}</th>
                            <th class="py-4 px-4 font-medium text-right">{{ $t('common.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <tr v-for="skill in skills" :key="skill.id" class="border-b border-white/5 hover:bg-white/5 transition-colors">
                            <td class="py-4 px-4 text-white">
                                <div class="flex items-center space-x-3 rtl:space-x-reverse">
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-white/10" :style="{ color: skill.color }">
                                        <span class="font-bold">{{ skill.name.charAt(0) }}</span>
                                    </div>
                                    <span class="font-medium">{{ skill.name }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-4 text-gray-300 capitalize">{{ skill.category }}</td>
                            <td class="py-4 px-4">
                                <div class="flex items-center space-x-2 rtl:space-x-reverse">
                                    <div class="flex-1 h-2 bg-white/10 rounded-full overflow-hidden w-24">
                                        <div class="h-full bg-primary-500 rounded-full" :style="`width: ${skill.proficiency}%`"></div>
                                    </div>
                                    <span class="text-gray-400 text-xs">{{ skill.proficiency }}%</span>
                                </div>
                            </td>
                            <td class="py-4 px-4 text-gray-400">{{ skill.sort_order }}</td>
                            <td class="py-4 px-4 text-right space-x-2 rtl:space-x-reverse">
                                <button @click="toggleSkill(skill)" class="text-sm px-2 py-1 rounded" :class="skill.is_visible ? 'text-green-400 bg-green-400/10' : 'text-gray-400 bg-gray-400/10'">
                                    {{ skill.is_visible ? $t('common.active') : $t('common.inactive') }}
                                </button>
                                <button @click="openEditModal(skill)" class="text-blue-400 hover:text-blue-300">{{ $t('common.edit') }}</button>
                                <button @click="deleteSkill(skill)" class="text-red-400 hover:text-red-300">{{ $t('common.delete') }}</button>
                            </td>
                        </tr>
                        <tr v-if="skills.length === 0">
                            <td colspan="5" class="py-8 text-center text-gray-500">{{ $t('admin.no_skills') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppCard>

        <!-- Skill Modal (Create/Edit) -->
        <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm">
            <AppCard class="w-full max-w-md">
                <template #header>
                    <h2 class="text-xl font-semibold text-white">{{ editingSkill ? $t('common.edit') + ' ' + $t('admin.skills') : $t('admin.add_skill') }}</h2>
                </template>
                <form @submit.prevent="submitForm" class="space-y-4 mt-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">{{ $t('common.name') }}</label>
                        <AppInput v-model="form.name" type="text" required />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">{{ $t('admin.categories') }}</label>
                        <select v-model="form.category" class="w-full bg-black/20 border border-white/10 rounded-xl px-4 py-2.5 text-white focus:outline-none focus:ring-2 focus:ring-primary-500/50" required>
                            <option value="frontend">Frontend</option>
                            <option value="backend">Backend</option>
                            <option value="tools">Tools & DevOps</option>
                            <option value="soft">Soft Skills</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Proficiency (%)</label>
                        <AppInput v-model="form.proficiency" type="number" min="0" max="100" required />
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Color (Hex)</label>
                            <AppInput v-model="form.color" type="text" placeholder="#3b82f6" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">{{ $t('admin.order') }}</label>
                            <AppInput v-model="form.sort_order" type="number" required />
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

const props = defineProps({ skills: Array });
const isModalOpen = ref(false);
const editingSkill = ref(null);

const form = useForm({ name: '', category: 'frontend', proficiency: 80, color: '', icon: '', sort_order: 0, is_visible: true });

const openCreateModal = () => { editingSkill.value = null; form.reset(); isModalOpen.value = true; };
const openEditModal = (skill) => {
    editingSkill.value = skill;
    Object.assign(form, { name: skill.name, category: skill.category, proficiency: skill.proficiency, color: skill.color, icon: skill.icon, sort_order: skill.sort_order, is_visible: skill.is_visible });
    isModalOpen.value = true;
};
const closeModal = () => { isModalOpen.value = false; };
const submitForm = () => {
    if (editingSkill.value) {
        form.put(route('admin.skills.update', editingSkill.value.id), { onSuccess: () => closeModal() });
    } else {
        form.post(route('admin.skills.store'), { onSuccess: () => closeModal() });
    }
};
const toggleSkill = (skill) => { router.post(route('admin.skills.toggle', skill.id), {}, { preserveScroll: true }); };
const deleteSkill = (skill) => {
    if (confirm('Are you sure?')) { router.delete(route('admin.skills.destroy', skill.id), { preserveScroll: true }); }
};
</script>
