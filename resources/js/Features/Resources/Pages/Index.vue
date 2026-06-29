<template>
    <SiteLayout>
        <Head :title="`${$t('nav.resources')} | Sci Code`" />

        <div class="max-w-6xl mx-auto px-4 py-16 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h1 class="text-4xl sm:text-5xl font-extrabold text-white mb-6 tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-primary-400 to-secondary-400">
                    {{ $t('nav.resources') }}
                </h1>
                <p class="text-lg text-gray-400 leading-relaxed">
                    {{ $t('site.resources_desc') }}
                </p>
            </div>

            <!-- Resources Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div 
                    v-for="res in resources" 
                    :key="res.id" 
                    class="p-6 bg-white/5 border border-white/10 rounded-3xl flex flex-col justify-between hover:bg-white/10 hover:border-white/20 transition-all duration-300 relative group"
                >
                    <div>
                        <!-- Icon -->
                        <span class="text-3xl mb-4 block">📁</span>
                        <h2 class="text-xl font-bold text-white mb-2 group-hover:text-primary-400 transition-colors">
                            {{ $tVar(res.title) }}
                        </h2>
                        <p class="text-sm text-gray-400 leading-relaxed mb-6">
                            {{ $tVar(res.description) }}
                        </p>
                    </div>

                    <div class="space-y-4">
                        <div class="flex items-center justify-between text-xs text-gray-500 font-mono">
                            <span>{{ $t('site.downloads') }}: {{ res.download_count }}</span>
                            <span class="px-2 py-0.5 rounded bg-white/5 text-gray-300">
                                {{ res.is_gated ? $t('site.email_required') : $t('site.free') }}
                            </span>
                        </div>
                        
                        <button 
                            @click="triggerDownload(res)"
                            class="w-full py-3 px-4 bg-white/10 hover:bg-white/20 text-white rounded-xl text-sm font-semibold transition-all duration-200 text-center"
                        >
                            {{ res.is_gated ? $t('site.unlock_download') : $t('site.download_now') }}
                        </button>
                    </div>
                </div>
                <div v-if="resources.length === 0" class="col-span-full py-16 text-center text-gray-500">
                    {{ $t('site.no_resources') }}
                </div>
            </div>
        </div>

        <!-- Gated Email Modal -->
        <div v-if="activeResource" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
            <AppCard class="w-full max-w-md">
                <template #header>
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-white">{{ $t('site.unlock_download') }}</h3>
                        <button @click="closeModal" class="text-gray-400 hover:text-white">&times;</button>
                    </div>
                </template>

                <div class="mt-4 space-y-4">
                    <p class="text-sm text-gray-400">
                        {{ $t('site.unlock_modal_desc') }} <strong class="text-white">"{{ $tVar(activeResource.title) }}"</strong>.
                    </p>

                    <form @submit.prevent="submitGatedDownload" class="space-y-4">
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">{{ $t('common.name') }}</label>
                            <input v-model="gatedForm.name" type="text" class="w-full bg-white/5 border border-white/10 rounded-xl text-white py-2.5 px-4 focus:ring-primary-500 focus:border-primary-500 text-sm" :placeholder="$t('common.name')" />
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">{{ $t('common.email') }} <span class="text-red-400">*</span></label>
                            <input v-model="gatedForm.email" type="email" required class="w-full bg-white/5 border border-white/10 rounded-xl text-white py-2.5 px-4 focus:ring-primary-500 focus:border-primary-500 text-sm" placeholder="johndoe@example.com" />
                            <span v-if="gatedForm.errors.email" class="text-xs text-red-400 block mt-1">{{ gatedForm.errors.email }}</span>
                        </div>
                        
                        <button 
                            type="submit" 
                            :disabled="gatedForm.processing"
                            class="w-full py-3 px-4 bg-gradient-to-r from-primary-500 to-secondary-500 hover:from-primary-600 hover:to-secondary-600 text-white rounded-xl text-sm font-semibold hover:-translate-y-0.5 transition-all duration-200"
                        >
                            {{ gatedForm.processing ? $t('site.unlocking') : $t('site.unlock_download') }}
                        </button>
                    </form>
                </div>
            </AppCard>
        </div>
    </SiteLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import SiteLayout from '../../../Core/Layouts/SiteLayout.vue';
import AppCard from '../../../Components/AppCard.vue';

const props = defineProps({
    resources: Array
});

const activeResource = ref(null);

const gatedForm = useForm({
    name: '',
    email: ''
});

const triggerDownload = (res) => {
    if (res.is_gated) {
        activeResource.value = res;
    } else {
        // Direct download using raw window form submit to trigger native file downloads
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = route('resources.download', res.id);
        
        // Add CSRF token
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (csrfToken) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = '_token';
            input.value = csrfToken;
            form.appendChild(input);
        }
        
        document.body.appendChild(form);
        form.submit();
        document.body.removeChild(form);
        
        // Optimistic counter increment for instantaneous UX feedback!
        res.download_count++;
    }
};

const closeModal = () => {
    activeResource.value = null;
    gatedForm.reset();
};

const submitGatedDownload = () => {
    gatedForm.post(route('resources.download', activeResource.value.id), {
        onSuccess: () => {
            // Initiate actual download stream
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = route('resources.download', activeResource.value.id);
            
            // Add inputs
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (csrfToken) {
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = csrfToken;
                form.appendChild(csrfInput);
            }

            const emailInput = document.createElement('input');
            emailInput.type = 'hidden';
            emailInput.name = 'email';
            emailInput.value = gatedForm.email;
            form.appendChild(emailInput);

            const nameInput = document.createElement('input');
            nameInput.type = 'hidden';
            nameInput.name = 'name';
            nameInput.value = gatedForm.name;
            form.appendChild(nameInput);

            document.body.appendChild(form);
            form.submit();
            document.body.removeChild(form);

            // Increment count on frontend
            activeResource.value.download_count++;
            closeModal();
        }
    });
};
</script>
