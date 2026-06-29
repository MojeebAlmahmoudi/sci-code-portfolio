<template>
    <AdminLayout>
        <Head title="Settings" />

        <div class="mb-8">
            <h1 class="text-3xl font-bold text-white mb-2">General Settings</h1>
            <p class="text-gray-400">Manage your portfolio's main configuration and design variables.</p>
        </div>

        <form @submit.prevent="submit" class="space-y-6">
            <!-- General Info -->
            <AppCard>
                <template #header>
                    <h2 class="text-xl font-semibold text-white">Basic Information</h2>
                </template>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <AppInput 
                        id="site_name" 
                        v-model="form.site_name" 
                        label="Site Name" 
                        :error="form.errors.site_name" 
                        required 
                    />
                    
                    <AppInput 
                        id="contact_email" 
                        type="email" 
                        v-model="form.contact_email" 
                        label="Contact Email" 
                        :error="form.errors.contact_email" 
                        required 
                    />
                    
                    <AppInput 
                        id="contact_phone" 
                        v-model="form.contact_phone" 
                        label="Contact Phone" 
                        :error="form.errors.contact_phone" 
                    />
                    
                    <AppInput 
                        id="location" 
                        v-model="form.location" 
                        label="Location" 
                        :error="form.errors.location" 
                    />
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-300 mb-1">Site Description</label>
                        <textarea 
                            v-model="form.site_description"
                            class="glass-input h-32"
                            placeholder="A brief description of your portfolio..."
                        ></textarea>
                    </div>
                </div>
            </AppCard>

            <!-- Design Settings -->
            <AppCard>
                <template #header>
                    <h2 class="text-xl font-semibold text-white">Design Preferences</h2>
                </template>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end">
                    <AppInput 
                        id="primary_color" 
                        type="color" 
                        v-model="form.primary_color" 
                        label="Primary Color" 
                        :error="form.errors.primary_color" 
                        class="h-12 w-full cursor-pointer p-1"
                    />
                    
                    <AppInput 
                        id="secondary_color" 
                        type="color" 
                        v-model="form.secondary_color" 
                        label="Secondary Color" 
                        :error="form.errors.secondary_color" 
                        class="h-12 w-full cursor-pointer p-1"
                    />
                    
                    <div class="flex items-center h-12">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" v-model="form.dark_mode_default" class="rounded border-white/20 bg-black/20 text-primary-500 shadow-sm focus:ring-primary-500/50 w-5 h-5" />
                            <span class="ml-3 text-gray-300">Default to Dark Mode</span>
                        </label>
                    </div>
                </div>
            </AppCard>

            <div class="flex justify-end">
                <AppButton type="submit" :loading="form.processing" size="lg">
                    Save Changes
                </AppButton>
            </div>
        </form>
    </AdminLayout>
</template>

<script setup>
import AdminLayout from '../../../Core/Layouts/AdminLayout.vue';
import AppCard from '../../../Components/AppCard.vue';
import AppInput from '../../../Components/AppInput.vue';
import AppButton from '../../../Components/AppButton.vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { watch } from 'vue';
import { useToast } from '../../../Core/Composables/useToast';

const props = defineProps({
    settings: Object
});

const page = usePage();
const toast = useToast();

const form = useForm({
    site_name: props.settings.site_name || '',
    site_description: props.settings.site_description || '',
    contact_email: props.settings.contact_email || '',
    contact_phone: props.settings.contact_phone || '',
    location: props.settings.location || '',
    primary_color: props.settings.primary_color || '#6366f1',
    secondary_color: props.settings.secondary_color || '#06b6d4',
    dark_mode_default: props.settings.dark_mode_default === 'true' || props.settings.dark_mode_default === true,
});

const submit = () => {
    form.post(route('admin.settings.update'), {
        preserveScroll: true,
        onSuccess: () => {
            if (page.props.flash.success) {
                toast.success('Settings updated successfully!');
            }
        }
    });
};
</script>
