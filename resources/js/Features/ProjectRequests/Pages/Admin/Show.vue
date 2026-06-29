<template>
    <AdminLayout>
        <Head title="Request Details | تفاصيل الطلب" />

        <div class="mb-8">
            <Link :href="route('admin.project-requests.index')" class="text-sm text-gray-400 hover:text-white flex items-center gap-1 mb-4">
                <span>&larr;</span> Back to list / العودة للقائمة
            </Link>
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-3xl font-bold text-white mb-2">Project Request Details</h1>
                    <p class="text-gray-400">Review project requirements, download brief, and reply to client.</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-sm text-gray-400">Status / الحالة:</span>
                    <select 
                        v-model="statusForm.status" 
                        @change="updateStatus" 
                        class="bg-white/5 border border-white/10 rounded-xl text-white py-2 px-4 focus:ring-primary-500 focus:border-primary-500 text-sm"
                    >
                        <option value="pending">Pending / معلق</option>
                        <option value="in_discussion">In Discussion / قيد النقاش</option>
                        <option value="accepted">Accepted / مقبول</option>
                        <option value="rejected">Rejected / مرفوض</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left 2 Cols: Details & Reply -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Project Description Card -->
                <AppCard>
                    <template #header>
                        <h2 class="text-lg font-semibold text-white">Project Description / وصف المشروع</h2>
                    </template>
                    <div class="p-6 bg-white/5 rounded-xl text-gray-300 whitespace-pre-wrap leading-relaxed">
                        {{ projectRequest.description }}
                    </div>
                </AppCard>

                <!-- Reply Form Card -->
                <AppCard>
                    <template #header>
                        <h2 class="text-lg font-semibold text-white">Send Email Reply / الرد عبر البريد الإلكتروني</h2>
                    </template>
                    
                    <form @submit.prevent="submitReply" class="space-y-4">
                        <div>
                            <textarea 
                                v-model="replyForm.reply" 
                                rows="6" 
                                class="w-full bg-white/5 border border-white/10 rounded-xl text-white p-4 focus:ring-primary-500 focus:border-primary-500 text-sm"
                                placeholder="Write your reply to the client here..."
                                required
                            ></textarea>
                            <span v-if="replyForm.errors.reply" class="text-xs text-red-400 block mt-1">{{ replyForm.errors.reply }}</span>
                        </div>
                        <div class="flex justify-end">
                            <AppButton type="submit" :disabled="replyForm.processing" variant="primary">
                                Send Reply / إرسال الرد
                            </AppButton>
                        </div>
                    </form>
                </AppCard>

                <!-- Previous Reply Log if exists -->
                <AppCard v-if="projectRequest.reply">
                    <template #header>
                        <div class="flex justify-between items-center">
                            <h2 class="text-lg font-semibold text-white">Previous Reply / الرد السابق</h2>
                            <span class="text-xs text-gray-500">{{ new Date(projectRequest.replied_at).toLocaleString() }}</span>
                        </div>
                    </template>
                    <div class="p-6 bg-primary-500/5 border border-primary-500/10 rounded-xl text-gray-300 whitespace-pre-wrap">
                        {{ projectRequest.reply }}
                    </div>
                </AppCard>
            </div>

            <!-- Right 1 Col: Client & File Info -->
            <div class="space-y-8">
                <!-- Client Details Card -->
                <AppCard>
                    <template #header>
                        <h2 class="text-lg font-semibold text-white">Client Info / بيانات العميل</h2>
                    </template>
                    <div class="space-y-4">
                        <div>
                            <span class="text-xs text-gray-500 block">Name / الاسم</span>
                            <span class="text-white font-medium">{{ projectRequest.name }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-gray-500 block">Email / البريد الإلكتروني</span>
                            <a :href="'mailto:' + projectRequest.email" class="text-primary-400 hover:underline font-mono text-sm">
                                {{ projectRequest.email }}
                            </a>
                        </div>
                        <div v-if="projectRequest.phone">
                            <span class="text-xs text-gray-500 block">Phone / الهاتف</span>
                            <span class="text-white font-mono">{{ projectRequest.phone }}</span>
                        </div>
                        <div v-if="projectRequest.company">
                            <span class="text-xs text-gray-500 block">Company / الشركة</span>
                            <span class="text-white">{{ projectRequest.company }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-gray-500 block">Project Type / نوع المشروع</span>
                            <span class="text-white font-medium bg-white/5 px-2.5 py-1 rounded text-xs">
                                {{ projectRequest.project_type }}
                            </span>
                        </div>
                        <div>
                            <span class="text-xs text-gray-500 block">Budget / الميزانية</span>
                            <span class="text-green-400 font-medium font-mono">{{ projectRequest.budget_range }}</span>
                        </div>
                        <div v-if="projectRequest.deadline">
                            <span class="text-xs text-gray-500 block">Target Deadline / الموعد النهائي</span>
                            <span class="text-white font-mono">{{ new Date(projectRequest.deadline).toLocaleDateString() }}</span>
                        </div>
                    </div>
                </AppCard>

                <!-- Attached Files Card -->
                <AppCard>
                    <template #header>
                        <h2 class="text-lg font-semibold text-white">Project Brief / مستند المشروع</h2>
                    </template>
                    <div v-if="projectRequest.file_path" class="space-y-4">
                        <div class="flex items-center gap-3 p-4 bg-white/5 rounded-xl border border-white/5">
                            <div class="p-2 bg-primary-600/20 text-primary-400 rounded-lg text-lg">📄</div>
                            <div class="flex-1 min-w-0">
                                <span class="text-xs text-gray-400 block">Brief Brief / ملف العرض</span>
                                <span class="text-sm text-white truncate block font-mono">
                                    {{ projectRequest.file_path.split('/').pop() }}
                                </span>
                            </div>
                        </div>
                        <a 
                            :href="'/storage/' + projectRequest.file_path" 
                            target="_blank" 
                            class="w-full block text-center py-2.5 bg-primary-600 hover:bg-primary-500 text-white rounded-xl transition-colors font-medium text-sm"
                        >
                            Download File / تحميل الملف
                        </a>
                    </div>
                    <div v-else class="text-center py-6 text-gray-500 text-sm">
                        No files attached / لا يوجد ملفات مرفقة.
                    </div>
                </AppCard>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import AdminLayout from '../../../../Core/Layouts/AdminLayout.vue';
import AppCard from '../../../../Components/AppCard.vue';
import AppButton from '../../../../Components/AppButton.vue';

const props = defineProps({
    projectRequest: Object
});

const statusForm = useForm({
    status: props.projectRequest.status
});

const replyForm = useForm({
    reply: ''
});

const updateStatus = () => {
    statusForm.post(route('admin.project-requests.status', props.projectRequest.id), {
        preserveScroll: true
    });
};

const submitReply = () => {
    replyForm.post(route('admin.project-requests.reply', props.projectRequest.id), {
        preserveScroll: true,
        onSuccess: () => {
            replyForm.reset('reply');
        }
    });
};
</script>
