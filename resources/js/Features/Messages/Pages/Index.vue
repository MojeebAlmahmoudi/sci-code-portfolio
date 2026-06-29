<template>
    <AdminLayout>
        <Head :title="$t('admin.messages')" />

        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-white mb-2">{{ $t('admin.messages') }}</h1>
                <p class="text-gray-400">{{ $t('admin.messages_desc') }}</p>
            </div>
        </div>

        <AppCard>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-white/10 text-gray-400 text-sm">
                            <th class="py-4 px-4 font-medium">{{ $t('admin.sender') }}</th>
                            <th class="py-4 px-4 font-medium">{{ $t('admin.subject') }}</th>
                            <th class="py-4 px-4 font-medium">{{ $t('common.date') }}</th>
                            <th class="py-4 px-4 font-medium">{{ $t('common.status') }}</th>
                            <th class="py-4 px-4 font-medium text-right">{{ $t('common.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <tr v-for="msg in messages" :key="msg.id" class="border-b border-white/5 hover:bg-white/5 transition-colors" :class="!msg.is_read ? 'bg-primary-500/5' : ''">
                            <td class="py-4 px-4 text-white">
                                <span class="font-medium block" :class="!msg.is_read ? 'font-bold' : ''">{{ msg.name }}</span>
                                <a :href="'mailto:' + msg.email" class="text-xs text-gray-400 hover:text-primary-400">{{ msg.email }}</a>
                            </td>
                            <td class="py-4 px-4 text-gray-300" :class="!msg.is_read ? 'font-bold text-white' : ''">
                                {{ msg.subject || $t('admin.no_subject') }}
                            </td>
                            <td class="py-4 px-4 text-gray-400">
                                {{ new Date(msg.created_at).toLocaleDateString() }}
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2 py-1 text-xs rounded-full" :class="msg.is_read ? 'bg-gray-500/10 text-gray-400' : 'bg-green-500/10 text-green-400'">
                                    {{ msg.is_read ? $t('admin.read_message') : $t('admin.new_message') }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-right space-x-2 rtl:space-x-reverse">
                                <button @click="viewMessage(msg)" class="text-blue-400 hover:text-blue-300">{{ $t('common.view') }}</button>
                                <button @click="toggleRead(msg)" class="text-gray-400 hover:text-white">
                                    {{ msg.is_read ? $t('admin.mark_unread') : $t('admin.mark_read') }}
                                </button>
                                <button @click="deleteMessage(msg)" class="text-red-400 hover:text-red-300">{{ $t('common.delete') }}</button>
                            </td>
                        </tr>
                        <tr v-if="messages.length === 0">
                            <td colspan="5" class="py-8 text-center text-gray-500">{{ $t('admin.no_messages') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppCard>

        <!-- View Message Modal -->
        <div v-if="viewingMessage" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm">
            <AppCard class="w-full max-w-2xl max-h-[90vh] flex flex-col">
                <template #header>
                    <div class="flex justify-between items-start">
                        <div>
                            <h2 class="text-xl font-semibold text-white mb-1">{{ viewingMessage.subject || $t('admin.no_subject') }}</h2>
                            <p class="text-sm text-gray-400">
                                {{ $t('admin.from') }}: <span class="text-white">{{ viewingMessage.name }}</span> &lt;<a :href="'mailto:' + viewingMessage.email" class="text-primary-400 hover:underline">{{ viewingMessage.email }}</a>&gt;
                            </p>
                        </div>
                        <span class="text-xs text-gray-500">{{ new Date(viewingMessage.created_at).toLocaleString() }}</span>
                    </div>
                </template>
                
                <div class="mt-6 p-6 bg-white/5 rounded-xl text-gray-300 whitespace-pre-wrap flex-1 overflow-y-auto">
                    {{ viewingMessage.message }}
                </div>
                
                <div class="flex justify-end space-x-3 rtl:space-x-reverse mt-6">
                    <AppButton type="button" @click="closeModal" variant="secondary">{{ $t('common.close') }}</AppButton>
                    <a :href="'mailto:' + viewingMessage.email + '?subject=Re: ' + (viewingMessage.subject || 'Your message')" class="px-4 py-2 bg-primary-600 hover:bg-primary-500 text-white rounded-xl transition-colors font-medium">
                        {{ $t('admin.reply_email') }}
                    </a>
                </div>
            </AppCard>
        </div>
    </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AdminLayout from '../../../Core/Layouts/AdminLayout.vue';
import AppCard from '../../../Components/AppCard.vue';
import AppButton from '../../../Components/AppButton.vue';

const props = defineProps({
    messages: Array
});

const viewingMessage = ref(null);

const viewMessage = (msg) => {
    viewingMessage.value = msg;
    if (!msg.is_read) {
        toggleRead(msg);
    }
};

const closeModal = () => {
    viewingMessage.value = null;
};

const toggleRead = (msg) => {
    router.post(route('admin.messages.toggle-read', msg.id), {}, { preserveScroll: true });
};

const deleteMessage = (msg) => {
    if (confirm('Are you sure you want to delete this message?')) {
        router.delete(route('admin.messages.destroy', msg.id), { preserveScroll: true });
        if (viewingMessage.value && viewingMessage.value.id === msg.id) {
            closeModal();
        }
    }
};
</script>
