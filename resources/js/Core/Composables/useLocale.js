import { router, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import { computed, watch } from 'vue';

export function useLocale() {
    const page = usePage();
    const { locale } = useI18n();

    // Sync vue-i18n locale with Laravel session locale on every page load
    watch(() => page.props.locale, (newLocale) => {
        if (newLocale && newLocale !== locale.value) {
            locale.value = newLocale;
            document.documentElement.lang = newLocale;
            document.documentElement.dir = newLocale === 'ar' ? 'rtl' : 'ltr';
            localStorage.setItem('locale', newLocale);
        }
    }, { immediate: true });

    const currentLocale = computed(() => page.props.locale || locale.value);
    const isRtl = computed(() => currentLocale.value === 'ar');

    const switchLocale = (newLocale) => {
        router.post(`/locale`, { locale: newLocale }, {
            preserveScroll: true,
            onSuccess: () => {
                locale.value = newLocale;
                document.documentElement.lang = newLocale;
                document.documentElement.dir = newLocale === 'ar' ? 'rtl' : 'ltr';
                localStorage.setItem('locale', newLocale);
            }
        });
    };

    return {
        currentLocale,
        isRtl,
        switchLocale
    };
}
