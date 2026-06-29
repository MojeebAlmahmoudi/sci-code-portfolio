import { createI18n } from 'vue-i18n';
import en from '../../i18n/en.json';
import ar from '../../i18n/ar.json';

// Read locale from HTML lang attribute or localStorage fallback
const savedLocale = localStorage.getItem('locale') || document.documentElement.lang || 'en';

const i18n = createI18n({
    legacy: false,
    locale: savedLocale,
    fallbackLocale: 'en',
    messages: {
        en,
        ar
    }
});

export default i18n;
