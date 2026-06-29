<template>
    <AuthLayout>
        <Head :title="$t('auth.login')" />

        <div v-if="status" class="mb-4 font-medium text-sm text-green-400">
            {{ status }}
        </div>

        <form @submit.prevent="submit">
            <div class="space-y-6">
                <!-- Email -->
                <AppInput 
                    id="email" 
                    type="email" 
                    v-model="form.email" 
                    :label="$t('auth.email')" 
                    :error="form.errors.email" 
                    required 
                    autofocus 
                    autocomplete="username" 
                />

                <!-- Password -->
                <AppInput 
                    id="password" 
                    type="password" 
                    v-model="form.password" 
                    :label="$t('auth.password')" 
                    :error="form.errors.password" 
                    required 
                    autocomplete="current-password" 
                />

                <!-- Remember Me -->
                <div class="flex items-center justify-between">
                    <label class="flex items-center">
                        <input type="checkbox" name="remember" v-model="form.remember" class="rounded border-white/20 bg-black/20 text-primary-500 shadow-sm focus:ring-primary-500/50" />
                        <span class="ml-2 rtl:ml-0 rtl:mr-2 text-sm text-gray-400">{{ $t('auth.remember_me') }}</span>
                    </label>

                    <Link
                        v-if="canResetPassword"
                        :href="route('password.request')"
                        class="text-sm text-primary-400 hover:text-primary-300 transition-colors"
                    >
                        {{ $t('auth.forgot_password') }}
                    </Link>
                </div>

                <!-- Submit Button -->
                <AppButton class="w-full" :loading="form.processing" type="submit">
                    {{ $t('auth.login_button') }}
                </AppButton>
            </div>
        </form>
    </AuthLayout>
</template>

<script setup>
import AuthLayout from '../../../Core/Layouts/AuthLayout.vue';
import AppInput from '../../../Components/AppInput.vue';
import AppButton from '../../../Components/AppButton.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>
