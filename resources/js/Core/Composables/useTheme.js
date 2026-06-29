import { ref, onMounted, watch } from 'vue';

export function useTheme() {
    const theme = ref(localStorage.getItem('theme') || 'dark');

    const toggleTheme = () => {
        theme.value = theme.value === 'dark' ? 'light' : 'dark';
    };

    watch(theme, (newTheme) => {
        localStorage.setItem('theme', newTheme);
        if (newTheme === 'dark') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    });

    onMounted(() => {
        if (theme.value === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
            theme.value = 'dark';
        } else {
            document.documentElement.classList.remove('dark');
            theme.value = 'light';
        }
    });

    return {
        theme,
        toggleTheme,
    };
}
