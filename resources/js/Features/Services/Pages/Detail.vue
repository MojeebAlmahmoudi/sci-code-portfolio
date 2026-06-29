<template>
    <SiteLayout>
        <Head :title="`${$tVar(service.title)} | ${$t('admin.services')}`" />

        <div class="max-w-5xl mx-auto px-4 py-16 sm:px-6 lg:px-8">
            <!-- Header Section -->
            <div class="mb-16">
                <Link href="/#services" class="text-sm text-gray-400 hover:text-white flex items-center gap-1 mb-6">
                    <span>&larr;</span> {{ $t('site.back_to_services') }}
                </Link>
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div class="max-w-2xl">
                        <span class="text-3xl mb-4 block">{{ service.icon || '🚀' }}</span>
                        <h1 class="text-4xl font-extrabold text-white mb-4 tracking-tight">
                            {{ $tVar(service.title) }}
                        </h1>
                        <p class="text-lg text-gray-400 leading-relaxed">
                            {{ $tVar(service.description) }}
                        </p>
                    </div>
                    <div class="p-6 bg-white/5 border border-white/10 rounded-3xl text-center min-w-[220px] self-start md:self-auto">
                        <span class="text-xs text-gray-400 block mb-1">{{ $t('site.starting_from') }}</span>
                        <span class="text-3xl font-bold text-white font-mono">${{ Number(service.starting_price).toLocaleString() }}</span>
                        <Link 
                            :href="route('start-project', { type: $tVar(service.title) })" 
                            class="mt-4 w-full inline-flex justify-center py-2.5 px-4 bg-gradient-to-r from-primary-500 to-secondary-500 hover:from-primary-600 hover:to-secondary-600 text-white rounded-xl text-sm font-semibold hover:-translate-y-0.5 transition-all duration-200"
                        >
                            {{ $t('site.request_service') }}
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Main Sections Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <!-- Left 2 Cols: Benefits & Process -->
                <div class="md:col-span-2 space-y-12">
                    <!-- Benefits Section -->
                    <div v-if="benefitsList && benefitsList.length > 0" class="space-y-6">
                        <h2 class="text-2xl font-bold text-white">{{ $t('site.benefits') }}</h2>
                        <ul class="space-y-4">
                            <li v-for="(benefit, index) in benefitsList" :key="index" class="flex gap-3 text-gray-300">
                                <span class="text-primary-400 font-bold">✔</span>
                                <span>{{ benefit }}</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Process Section -->
                    <div v-if="processSteps && processSteps.length > 0" class="space-y-6">
                        <h2 class="text-2xl font-bold text-white">{{ $t('site.dev_process') }}</h2>
                        <div class="relative border-l border-white/10 pl-6 space-y-8 ml-3 rtl:ml-0 rtl:mr-3 rtl:border-l-0 rtl:border-r rtl:pr-6">
                            <div v-for="(step, index) in processSteps" :key="index" class="relative">
                                <!-- Marker Dot -->
                                <span class="absolute -left-[31px] rtl:-right-[31px] top-1.5 w-3 h-3 rounded-full bg-primary-500 border-4 border-dark-bg"></span>
                                <h3 class="text-lg font-semibold text-white mb-2">{{ step.title }}</h3>
                                <p class="text-sm text-gray-400 leading-relaxed">{{ step.description }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Section -->
                    <div v-if="faqList && faqList.length > 0" class="space-y-6">
                        <h2 class="text-2xl font-bold text-white">{{ $t('site.faq') }}</h2>
                        <div class="space-y-4">
                            <div v-for="(faq, index) in faqList" :key="index" class="border border-white/10 rounded-2xl overflow-hidden bg-white/[0.02]">
                                <button 
                                    @click="toggleFaq(index)" 
                                    class="w-full text-left rtl:text-right p-5 text-white font-semibold flex justify-between items-center hover:bg-white/5 transition-colors"
                                >
                                    <span>{{ faq.question }}</span>
                                    <span class="text-gray-400 transition-transform duration-200" :class="activeFaq === index ? 'rotate-180' : ''">▼</span>
                                </button>
                                <div 
                                    v-show="activeFaq === index" 
                                    class="p-5 border-t border-white/10 text-gray-400 text-sm leading-relaxed whitespace-pre-line"
                                >
                                    {{ faq.answer }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Col: Technologies Badge list -->
                <div class="space-y-8">
                    <div class="p-6 bg-white/5 border border-white/5 rounded-3xl">
                        <h3 class="text-lg font-bold text-white mb-4">{{ $t('site.technologies') }}</h3>
                        <div class="flex flex-wrap gap-2">
                            <span 
                                v-for="tech in service.technologies" 
                                :key="tech" 
                                class="px-3 py-1.5 text-xs font-semibold rounded-xl bg-white/5 text-gray-300 border border-white/5"
                            >
                                {{ tech }}
                            </span>
                            <span v-if="!service.technologies || service.technologies.length === 0" class="text-sm text-gray-500">
                                Standard stack included.
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </SiteLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import SiteLayout from '../../../Core/Layouts/SiteLayout.vue';

const props = defineProps({
    service: Object,
    settings: Object
});

const activeFaq = ref(null);

const toggleFaq = (index) => {
    activeFaq.value = activeFaq.value === index ? null : index;
};

// Resolve JSON arrays safely using translated fields helpers or direct arrays
const benefitsList = computed(() => {
    return props.service.benefits ? getLocalizedData(props.service.benefits) : [];
});

const processSteps = computed(() => {
    return props.service.process ? getLocalizedData(props.service.process) : [];
});

const faqList = computed(() => {
    return props.service.faq ? getLocalizedData(props.service.faq) : [];
});

const getLocalizedData = (field) => {
    if (!field) return [];
    if (typeof field === 'string') {
        try {
            field = JSON.parse(field);
        } catch (e) {
            return [];
        }
    }
    // Get active locale
    const locale = document.documentElement.dir === 'rtl' ? 'ar' : 'en';
    return field[locale] || field['en'] || Object.values(field)[0] || [];
};
</script>
