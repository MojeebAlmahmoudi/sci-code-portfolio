<template>
    <AdminLayout>
        <Head :title="'Edit Section: ' + section.title" />

        <div class="mb-8 flex items-center space-x-4 rtl:space-x-reverse">
            <Link :href="route('admin.sections.index')" class="text-gray-400 hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </Link>
            <div>
                <h1 class="text-3xl font-bold text-white mb-2">Edit Section: {{ section.title }}</h1>
                <p class="text-gray-400">Update the content and settings for this section.</p>
            </div>
        </div>

        <form @submit.prevent="submit" class="space-y-6">
            <AppCard>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="col-span-1">
                        <label class="block text-sm font-medium text-gray-300 mb-1">Section Title</label>
                        <TranslatableInput 
                            v-model="form.title" 
                            placeholder="Section Title"
                        />
                        <div v-if="form.errors.title" class="text-red-400 text-xs mt-1">{{ form.errors.title }}</div>
                    </div>
                    
                    <AppInput 
                        id="sort_order" 
                        type="number" 
                        v-model="form.sort_order" 
                        label="Sort Order" 
                        :error="form.errors.sort_order" 
                        required 
                    />
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-300 mb-1">Status</label>
                        <select v-model="form.status" class="glass-input w-full">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="draft">Draft</option>
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-300 mb-1">Content</label>
                        <TranslatableTextarea 
                            v-model="form.content"
                            :rows="6"
                            placeholder="Section text or HTML content..."
                        />
                        <div v-if="form.errors.content" class="text-red-400 text-xs mt-1">{{ form.errors.content }}</div>
                    </div>

                    <!-- Image Upload with Live Preview -->
                    <div class="md:col-span-2 border-t border-white/5 pt-6 mt-2">
                        <label class="block text-sm font-medium text-gray-300 mb-2">Section Image / صورة القسم</label>
                        
                        <div class="flex flex-col md:flex-row gap-6 items-start">
                            <!-- Image Preview Container -->
                            <div class="relative w-full md:w-48 aspect-video md:aspect-square rounded-2xl overflow-hidden bg-white/5 border border-white/10 flex items-center justify-center shrink-0">
                                <img 
                                    v-if="imagePreviewUrl" 
                                    :src="imagePreviewUrl" 
                                    class="w-full h-full object-cover" 
                                    alt="Preview"
                                />
                                <span v-else class="text-4xl text-gray-600">🖼️</span>
                            </div>

                            <!-- Image Controls -->
                            <div class="space-y-4 flex-1">
                                <p class="text-xs text-gray-400">
                                    {{ $t('site.max_file_size') || 'Max size: 5MB' }} (WEBP, PNG, JPG, JPEG)
                                </p>
                                
                                <div class="flex flex-wrap gap-2">
                                    <!-- Upload Button -->
                                    <label class="glass-button cursor-pointer flex items-center gap-2">
                                        <span>📂 Choose Image / اختر صورة</span>
                                        <input 
                                            type="file" 
                                            accept="image/webp,image/png,image/jpeg,image/jpg" 
                                            class="hidden" 
                                            @change="handleFileChange"
                                        />
                                    </label>

                                    <!-- Delete Image Button -->
                                    <button 
                                        type="button" 
                                        v-if="section.image && !form.delete_image" 
                                        @click="deleteExistingImage" 
                                        class="px-4 py-2 bg-red-500/10 border border-red-500/20 hover:bg-red-500/20 text-red-400 rounded-lg text-sm transition-all"
                                    >
                                        🗑️ Delete Current / حذف الحالية
                                    </button>

                                    <!-- Undo Delete Button -->
                                    <button 
                                        type="button" 
                                        v-if="form.delete_image" 
                                        @click="undoDeleteImage" 
                                        class="px-4 py-2 bg-yellow-500/10 border border-yellow-500/20 hover:bg-yellow-500/20 text-yellow-400 rounded-lg text-sm transition-all"
                                    >
                                        ↩️ Undo Delete / تراجع عن الحذف
                                    </button>
                                </div>
                                <span v-if="form.errors.image" class="text-xs text-red-400 block">{{ form.errors.image }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- SEO Accessibility Fields -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:col-span-2 border-t border-white/5 pt-6 mt-2">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Image Alt Text (SEO) / النص البديل للصورة</label>
                            <input 
                                v-model="form.settings.image_alt" 
                                type="text" 
                                class="glass-input" 
                                placeholder="Alternative description for accessibility"
                            />
                            <span v-if="form.errors['settings.image_alt']" class="text-xs text-red-400 block mt-1">{{ form.errors['settings.image_alt'] }}</span>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Image Caption / تعليق مصاحب للصورة</label>
                            <input 
                                v-model="form.settings.image_caption" 
                                type="text" 
                                class="glass-input" 
                                placeholder="Caption text displayed with the image"
                            />
                            <span v-if="form.errors['settings.image_caption']" class="text-xs text-red-400 block mt-1">{{ form.errors['settings.image_caption'] }}</span>
                        </div>
                    </div>
                </div>
            </AppCard>

            <div class="flex justify-end space-x-4 rtl:space-x-reverse">
                <Link :href="route('admin.sections.index')" class="glass-button">
                    Cancel
                </Link>
                <AppButton type="submit" :loading="form.processing">
                    Save Changes
                </AppButton>
            </div>
        </form>
    </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import AdminLayout from '../../../Core/Layouts/AdminLayout.vue';
import AppCard from '../../../Components/AppCard.vue';
import AppInput from '../../../Components/AppInput.vue';
import AppButton from '../../../Components/AppButton.vue';
import TranslatableInput from '../../../Core/Components/TranslatableInput.vue';
import TranslatableTextarea from '../../../Core/Components/TranslatableTextarea.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';

const props = defineProps({
    section: Object
});

const form = useForm({
    _method: 'PUT',
    title: (typeof props.section.title === 'object' && props.section.title !== null) ? props.section.title : { en: props.section.title || '', ar: props.section.title || '' },
    content: (typeof props.section.content === 'object' && props.section.content !== null) ? props.section.content : { en: props.section.content || '', ar: props.section.content || '' },
    status: props.section.status || 'active',
    sort_order: props.section.sort_order || 0,
    settings: {
        image_alt: props.section.settings?.image_alt || '',
        image_caption: props.section.settings?.image_caption || '',
    },
    image: null,
    delete_image: false,
});

const imagePreviewUrl = ref(props.section.image ? `/storage/${props.section.image}` : null);

const compressImage = (file, maxWidth = 1000, maxHeight = 1000, quality = 0.7) => {
    return new Promise((resolve, reject) => {
        if (!file.type.startsWith('image/')) {
            reject(new Error('File is not an image'));
            return;
        }

        const reader = new FileReader();
        reader.onload = (event) => {
            const img = new Image();
            img.onload = () => {
                try {
                    const canvas = document.createElement('canvas');
                    let width = img.width;
                    let height = img.height;

                    if (!width || !height) {
                        reject(new Error('Invalid image dimensions'));
                        return;
                    }

                    if (width > height) {
                        if (width > maxWidth) {
                            height = Math.round((height * maxWidth) / width);
                            width = maxWidth;
                        }
                    } else {
                        if (height > maxHeight) {
                            width = Math.round((width * maxHeight) / height);
                            height = maxHeight;
                        }
                    }

                    canvas.width = width;
                    canvas.height = height;

                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(img, 0, 0, width, height);

                    const mimeType = 'image/jpeg';
                    canvas.toBlob(
                        (blob) => {
                            if (!blob) {
                                reject(new Error('Canvas toBlob returned null'));
                                return;
                            }
                            const name = file.name.substring(0, file.name.lastIndexOf('.')) || 'image';
                            const compressedFile = new File([blob], name + '.jpg', {
                                type: mimeType,
                                lastModified: Date.now()
                            });
                            resolve(compressedFile);
                        },
                        mimeType,
                        quality
                    );
                } catch (e) {
                    reject(e);
                }
            };
            img.onerror = (err) => reject(new Error('Failed to load image element'));
            img.src = event.target.result;
        };
        reader.onerror = (err) => reject(new Error('Failed to read file'));
        reader.readAsDataURL(file);
    });
};

const handleFileChange = async (e) => {
    const file = e.target.files[0];
    if (!file) return;

    imagePreviewUrl.value = URL.createObjectURL(file);

    try {
        const compressed = await compressImage(file);
        form.image = compressed;
        form.delete_image = false;
        imagePreviewUrl.value = URL.createObjectURL(compressed);
    } catch (error) {
        console.error('Image compression failed, using original:', error);
        form.image = file;
        form.delete_image = false;
    }
};

const deleteExistingImage = () => {
    form.image = null;
    form.delete_image = true;
    imagePreviewUrl.value = null;
};

const undoDeleteImage = () => {
    form.delete_image = false;
    imagePreviewUrl.value = props.section.image ? `/storage/${props.section.image}` : null;
};

const submit = () => {
    form.post(route('admin.sections.update', props.section.id));
};
</script>
