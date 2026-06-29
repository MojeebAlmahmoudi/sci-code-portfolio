import './bootstrap';
import '../css/app.css';

import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createPinia } from 'pinia';
import i18n from './Core/Plugins/i18n';
import { ZiggyVue } from 'ziggy-js';

const appName = import.meta.env.VITE_APP_NAME || 'Sci Code | Mojeeb';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) => resolvePageComponent(`./Features/${name}.vue`, import.meta.glob('./Features/**/*.vue')),
    setup({ el, App, props, plugin }) {
        const pinia = createPinia();
        
        const app = createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(pinia)
            .use(i18n)
            .use(ZiggyVue);

        app.config.globalProperties.$tVar = (field) => {
            if (!field) return '';
            if (typeof field === 'string') return field;
            // Get current locale from i18n
            const locale = i18n.global.locale.value || 'en';
            return field[locale] || field['en'] || Object.values(field)[0] || '';
        };

        app.mount(el);
    },
    progress: {
        color: '#6366f1', // Primary color
        showSpinner: true,
    },
});
