<template>
    <SiteLayout>
        <Head :title="`${$t('nav.start_project')} | Sci Code`" />

        <div class="max-w-6xl mx-auto px-4 py-8 lg:py-16 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center mb-10">
                <span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-full text-xs font-medium bg-primary-500/10 text-primary-400 border border-primary-500/20 mb-3">
                    ✨ {{ $t('site.form_duration_note') }}
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-white mb-3 tracking-tight">
                    {{ $t('nav.start_project') }}
                </h1>
                <p class="text-gray-400 max-w-xl mx-auto text-sm sm:text-base">
                    {{ $t('site.start_project_desc') }}
                </p>
            </div>

            <!-- Grid Layout: Mobile-First (Stacked) -> Desktop (2 Columns) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                
                <!-- COLUMN 1: Sidebar (What happens next) - Shown below form on mobile (order-last) and left/right side on desktop -->
                <div class="lg:col-span-5 space-y-6 order-last lg:order-first">
                    <div class="p-8 bg-white/5 border border-white/10 rounded-3xl relative overflow-hidden backdrop-blur-md">
                        <!-- Decorative background glow -->
                        <div class="absolute -top-24 -left-24 w-48 h-48 bg-primary-500/10 rounded-full blur-3xl pointer-events-none"></div>
                        <div class="absolute -bottom-24 -right-24 w-48 h-48 bg-secondary-500/10 rounded-full blur-3xl pointer-events-none"></div>

                        <h2 class="text-xl font-bold text-white mb-2 flex items-center gap-2">
                            <span>📋</span> {{ $t('site.sidebar_new_title') }}
                        </h2>
                        <p class="text-gray-400 text-sm mb-8 leading-relaxed">
                            {{ $t('site.sidebar_new_desc') }}
                        </p>

                        <!-- Steps Timeline -->
                        <div class="space-y-8 relative before:absolute before:top-2 before:bottom-2 before:left-[17px] rtl:before:left-auto rtl:before:right-[17px] before:w-[2px] before:bg-white/10">
                            
                            <!-- Step 1 -->
                            <div class="flex items-start gap-4 relative">
                                <div class="w-9 h-9 rounded-full bg-primary-500/20 border border-primary-500/30 flex items-center justify-center text-primary-400 font-bold text-sm z-10 shrink-0">
                                    1
                                </div>
                                <div>
                                    <h3 class="text-sm font-semibold text-white mb-1">{{ $t('site.step_1_how') }}</h3>
                                    <p class="text-xs text-gray-400 leading-relaxed">{{ $t('site.step_1_how_desc') }}</p>
                                </div>
                            </div>

                            <!-- Step 2 -->
                            <div class="flex items-start gap-4 relative">
                                <div class="w-9 h-9 rounded-full bg-primary-500/20 border border-primary-500/30 flex items-center justify-center text-primary-400 font-bold text-sm z-10 shrink-0">
                                    2
                                </div>
                                <div>
                                    <h3 class="text-sm font-semibold text-white mb-1">{{ $t('site.step_2_how') }}</h3>
                                    <p class="text-xs text-gray-400 leading-relaxed">{{ $t('site.step_2_how_desc') }}</p>
                                </div>
                            </div>

                            <!-- Step 3 -->
                            <div class="flex items-start gap-4 relative">
                                <div class="w-9 h-9 rounded-full bg-primary-500/20 border border-primary-500/30 flex items-center justify-center text-primary-400 font-bold text-sm z-10 shrink-0">
                                    3
                                </div>
                                <div>
                                    <h3 class="text-sm font-semibold text-white mb-1">{{ $t('site.step_3_how') }}</h3>
                                    <p class="text-xs text-gray-400 leading-relaxed">{{ $t('site.step_3_how_desc') }}</p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- COLUMN 2: Form Card / Success Card -->
                <div class="lg:col-span-7 space-y-6">
                    
                    <!-- Form Card Wrapper -->
                    <div class="p-6 sm:p-8 bg-white/5 border border-white/10 rounded-3xl relative overflow-hidden backdrop-blur-md">
                        
                        <!-- Success State -->
                        <div v-if="recentlySubmitted" class="text-center py-12 space-y-6">
                            <div class="w-20 h-20 bg-emerald-500/10 border border-emerald-500/20 rounded-full flex items-center justify-center text-4xl mx-auto animate-bounce">
                                🎉
                            </div>
                            <div class="space-y-2">
                                <h3 class="text-2xl font-bold text-white">{{ $t('site.request_submitted') }}</h3>
                                <p class="text-gray-400 max-w-md mx-auto text-sm sm:text-base leading-relaxed">
                                    {{ $t('site.request_success_message') }}
                                </p>
                            </div>
                            
                            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center pt-4">
                                <Link href="/" class="w-full sm:w-auto inline-flex items-center justify-center py-3.5 px-6 bg-white/10 hover:bg-white/20 text-white rounded-xl text-sm font-semibold transition-all">
                                    {{ $t('site.return_home') }}
                                </Link>
                                <a :href="getWhatsappUrl()" target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 py-3.5 px-6 bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-600 hover:to-green-700 text-white rounded-xl text-sm font-semibold shadow-lg shadow-green-500/10 hover:shadow-green-500/20 transition-all duration-200">
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M12.004 2C6.48 2 2 6.48 2 12c0 1.76.46 3.42 1.27 4.96L2 22l5.23-1.37c1.47.8 3.14 1.26 4.9 1.26 5.52 0 10-4.48 10-10S17.524 2 12.004 2zm0 1.64c4.61 0 8.36 3.75 8.36 8.36S16.614 20.36 12 20.36c-1.63 0-3.15-.47-4.45-1.28l-.32-.19-3.09.81.82-3.01-.21-.33a8.31 8.31 0 0 1-1.12-4.17c0-4.61 3.75-8.36 8.36-8.36zm-3.41 4.79c-.19 0-.37.07-.51.21-.21.21-.73.71-.73 1.74s.75 2.02.86 2.17c.1.15 1.48 2.26 3.59 3.17.5.21.89.35 1.2.45.51.16.97.14 1.34.08.41-.06 1.27-.52 1.45-1.02.18-.5.18-.93.13-1.02-.05-.09-.19-.14-.4-.25-.21-.1-.19-.87-.24-.97a.49.49 0 0 0-.36-.26c-.11-.02-.21.01-.3.08l-.34.34c-.1.1-.22.11-.36.03a5.41 5.41 0 0 1-1.36-.84c-.38-.33-.63-.74-.71-.87-.08-.14-.01-.21.06-.28l.24-.28c.08-.09.1-.15.15-.25.05-.1.02-.19-.01-.24-.03-.05-.29-.7-.4-1.01a.34.34 0 0 0-.33-.23z"/>
                                    </svg>
                                    {{ $t('site.whatsapp_contact') }}
                                </a>
                            </div>
                        </div>

                        <!-- Form Content -->
                        <form v-else @submit.prevent="submitProjectRequest" class="space-y-6">
                            
                            <!-- Global Error Alert -->
                            <div v-if="page.props.flash?.error" class="p-4 bg-red-500/10 border border-red-500/20 text-red-400 rounded-xl text-sm font-medium">
                                {{ page.props.flash.error }}
                            </div>

                            <!-- Trust Cards Section inside the form card -->
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-8">
                                <div class="p-3 bg-white/5 border border-white/10 rounded-2xl text-center space-y-1.5 backdrop-blur-sm hover:border-primary-500/20 transition-all duration-300">
                                    <div class="text-xl">⚡</div>
                                    <div class="text-[10px] sm:text-xs font-bold text-white tracking-wide leading-tight">
                                        {{ $t('site.trust_response_24h') }}
                                    </div>
                                </div>
                                <div class="p-3 bg-white/5 border border-white/10 rounded-2xl text-center space-y-1.5 backdrop-blur-sm hover:border-primary-500/20 transition-all duration-300">
                                    <div class="text-xl">🎁</div>
                                    <div class="text-[10px] sm:text-xs font-bold text-white tracking-wide leading-tight">
                                        {{ $t('site.trust_free_consultation') }}
                                    </div>
                                </div>
                                <div class="p-3 bg-white/5 border border-white/10 rounded-2xl text-center space-y-1.5 backdrop-blur-sm hover:border-primary-500/20 transition-all duration-300">
                                    <div class="text-xl">🔄</div>
                                    <div class="text-[10px] sm:text-xs font-bold text-white tracking-wide leading-tight">
                                        {{ $t('site.trust_follow_up') }}
                                    </div>
                                </div>
                                <div class="p-3 bg-white/5 border border-white/10 rounded-2xl text-center space-y-1.5 backdrop-blur-sm hover:border-primary-500/20 transition-all duration-300">
                                    <div class="text-xl">⭐</div>
                                    <div class="text-[10px] sm:text-xs font-bold text-white tracking-wide leading-tight">
                                        {{ $t('site.trust_professional_execution') }}
                                    </div>
                                </div>
                            </div>

                            <!-- Honeypot Input (hidden from users, targeted by spam bots) -->
                            <div class="hidden" style="display: none;">
                                <label for="spam_detector">Spam Detector (Please leave blank)</label>
                                <input id="spam_detector" v-model="form.spam_detector" type="text" name="spam_detector" tabindex="-1" autocomplete="off" />
                            </div>

                            <!-- Form Section 1: Contact Details -->
                            <div class="space-y-4">
                                <h3 class="text-sm font-semibold text-primary-400 uppercase tracking-wider">
                                    {{ $t('common.sender') }}
                                </h3>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-400 mb-1.5">
                                            {{ $t('site.full_name') }} <span class="text-red-400">*</span>
                                        </label>
                                        <input v-model="form.name" type="text" required class="w-full bg-white/5 border border-white/10 rounded-xl text-white py-3 px-4 focus:ring-primary-500 focus:border-primary-500 text-sm" :placeholder="$t('site.full_name')" />
                                        <span v-if="form.errors.name" class="text-xs text-red-400 block mt-1">{{ form.errors.name }}</span>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-400 mb-1.5">
                                            {{ $t('common.email') }} <span class="text-red-400">*</span>
                                        </label>
                                        <input v-model="form.email" type="email" required class="w-full bg-white/5 border border-white/10 rounded-xl text-white py-3 px-4 focus:ring-primary-500 focus:border-primary-500 text-sm" placeholder="johndoe@example.com" />
                                        <span v-if="form.errors.email" class="text-xs text-red-400 block mt-1">{{ form.errors.email }}</span>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-400 mb-1.5">
                                            {{ $t('site.phone_whatsapp') }} <span class="text-red-400">*</span>
                                        </label>
                                        <input v-model="form.phone" type="text" required class="w-full bg-white/5 border border-white/10 rounded-xl text-white py-3 px-4 focus:ring-primary-500 focus:border-primary-500 text-sm" placeholder="+1 (555) 000-0000" />
                                        <span v-if="form.errors.phone" class="text-xs text-red-400 block mt-1">{{ form.errors.phone }}</span>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-400 mb-1.5">
                                            {{ $t('site.company_optional') }}
                                        </label>
                                        <input v-model="form.company" type="text" class="w-full bg-white/5 border border-white/10 rounded-xl text-white py-3 px-4 focus:ring-primary-500 focus:border-primary-500 text-sm" placeholder="Tech Solutions Ltd." />
                                        <span v-if="form.errors.company" class="text-xs text-red-400 block mt-1">{{ form.errors.company }}</span>
                                    </div>
                                </div>
                            </div>

                            <hr class="border-white/10 my-6" />

                            <!-- Form Section 2: Project Details -->
                            <div class="space-y-4">
                                <h3 class="text-sm font-semibold text-primary-400 uppercase tracking-wider">
                                    {{ $t('admin.projects') }}
                                </h3>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-400 mb-1.5">
                                            {{ $t('site.project_type') }} <span class="text-red-400">*</span>
                                        </label>
                                        <select v-model="form.project_type" required class="w-full bg-white/5 border border-white/10 rounded-xl text-white py-3 px-4 text-sm focus:ring-primary-500 focus:border-primary-500">
                                            <option value="" disabled>{{ $t('site.select_project_type') }}</option>
                                            <option value="Web Development">{{ $t('site.project_type_web') }}</option>
                                            <option value="Custom Systems">{{ $t('site.project_type_custom') }}</option>
                                            <option value="E-Commerce Solutions">{{ $t('site.project_type_ecommerce') }}</option>
                                            <option value="AI Integration">{{ $t('site.project_type_ai') }}</option>
                                            <option value="Automation">{{ $t('site.project_type_automation') }}</option>
                                            <option value="Technical Consulting">{{ $t('site.project_type_consulting') }}</option>
                                        </select>
                                        <span v-if="form.errors.project_type" class="text-xs text-red-400 block mt-1">{{ form.errors.project_type }}</span>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-400 mb-1.5">
                                            {{ $t('site.budget_range') }} <span class="text-red-400">*</span>
                                        </label>
                                        <select v-model="form.budget_range" required class="w-full bg-white/5 border border-white/10 rounded-xl text-white py-3 px-4 text-sm focus:ring-primary-500 focus:border-primary-500">
                                            <option value="" disabled>{{ $t('site.select_budget_range') }}</option>
                                            <option value="$1,000 - $3,000">$1,000 - $3,000</option>
                                            <option value="$3,000 - $5,000">$3,000 - $5,000</option>
                                            <option value="$5,000 - $10,000">$5,000 - $10,000</option>
                                            <option value="$10,000+">$10,000+</option>
                                        </select>
                                        <span v-if="form.errors.budget_range" class="text-xs text-red-400 block mt-1">{{ form.errors.budget_range }}</span>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-400 mb-1.5">
                                        {{ $t('site.target_deadline') }}
                                    </label>
                                    <input v-model="form.deadline" type="date" class="w-full bg-white/5 border border-white/10 rounded-xl text-white py-3 px-4 focus:ring-primary-500 focus:border-primary-500 text-sm" />
                                    <span v-if="form.errors.deadline" class="text-xs text-red-400 block mt-1">{{ form.errors.deadline }}</span>
                                </div>
                            </div>

                            <hr class="border-white/10 my-6" />

                            <!-- Form Section 3: Description & File -->
                            <div class="space-y-4">
                                <h3 class="text-sm font-semibold text-primary-400 uppercase tracking-wider">
                                    {{ $t('common.description') }}
                                </h3>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-400 mb-1.5">
                                        {{ $t('site.describe_project') }} <span class="text-red-400">*</span>
                                    </label>
                                    <textarea 
                                        v-model="form.description" 
                                        rows="5" 
                                        required
                                        class="w-full bg-white/5 border border-white/10 rounded-xl text-white p-4 focus:ring-primary-500 focus:border-primary-500 text-sm leading-relaxed"
                                        :placeholder="$t('site.describe_placeholder')"
                                    ></textarea>
                                    <span v-if="form.errors.description" class="text-xs text-red-400 block mt-1">{{ form.errors.description }}</span>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-400 mb-1.5">
                                        {{ $t('site.attach_brief') }}
                                    </label>
                                    <input @change="handleFileUpload" type="file" class="w-full text-sm text-gray-400 file:mr-4 file:py-3 file:px-6 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-primary-600/20 file:text-primary-400 hover:file:bg-primary-600/30 cursor-pointer" />
                                    <span class="text-[10px] text-gray-500 block mt-1">{{ $t('site.max_file_size') }}</span>
                                    <span v-if="form.errors.file" class="text-xs text-red-400 block mt-1">{{ form.errors.file }}</span>
                                </div>
                            </div>

                            <!-- Submit button -->
                            <div class="pt-4 border-t border-white/10 flex justify-end">
                                <button 
                                    type="submit" 
                                    :disabled="form.processing"
                                    class="w-full sm:w-auto py-3.5 px-8 bg-gradient-to-r from-primary-500 to-secondary-500 hover:from-primary-600 hover:to-secondary-600 disabled:opacity-50 text-white rounded-xl text-sm font-semibold shadow-lg shadow-primary-500/10 hover:shadow-primary-500/20 hover:-translate-y-0.5 transition-all duration-200"
                                >
                                    {{ form.processing ? $t('site.submitting') : $t('site.submit_request') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </SiteLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import SiteLayout from '../../../Core/Layouts/SiteLayout.vue';

const props = defineProps({
    settings: Object
});

const recentlySubmitted = ref(false);
const page = usePage();

const form = useForm({
    name: '',
    email: '',
    phone: '',
    company: '',
    project_type: '',
    budget_range: '',
    deadline: '',
    description: '',
    file: null,
    spam_detector: '' // Honeypot field
});

// Resolve pre-selected project type if present in URL
onMounted(() => {
    const params = new URLSearchParams(window.location.search);
    const selectedType = params.get('type');
    if (selectedType) {
        form.project_type = selectedType;
    }
});

const handleFileUpload = (e) => {
    const file = e.target.files[0];
    if (file && file.size > 10 * 1024 * 1024) { // 10MB limit
        alert(page.props.locale === 'ar' 
            ? 'حجم الملف كبير جداً. الحد الأقصى المسموح به هو 10 ميجابايت.' 
            : 'File is too large. Maximum allowed size is 10MB.');
        e.target.value = ''; // Clear the input field
        form.file = null;
        return;
    }
    form.file = file;
};

const getWhatsappUrl = () => {
    const phone = props.settings?.contact_phone || '+123456789';
    // Remove non-numeric characters for the link except the plus
    const cleanPhone = phone.replace(/[^0-9+]/g, '');
    const text = encodeURIComponent(page.props.locale === 'ar' ? 'مرحباً، لقد أرسلت للتو طلب مشروع عبر موقعكم وأود مناقشته.' : 'Hello, I just submitted a project request on your website and would like to discuss it.');
    return `https://wa.me/${cleanPhone.replace('+', '')}?text=${text}`;
};

const submitProjectRequest = () => {
    form.post(route('project-requests.store'), {
        preserveScroll: true,
        onSuccess: () => {
            recentlySubmitted.value = true;
            form.reset();
        }
    });
};
</script>
