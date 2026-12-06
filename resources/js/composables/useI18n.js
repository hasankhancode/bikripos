import { computed } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import bn from '@/locales/bn';
import en from '@/locales/en';

const dictionaries = { en, bn };

export function useI18n() {
    const page = usePage();

    const locale = computed(() =>
        page.props.locale === 'bn' ? 'bn' : 'en',
    );

    const t = (key) => {
        const [group, item] = key.split('.');
        const dict = dictionaries[locale.value];
        return dict?.[group]?.[item] ?? key;
    };

    const setLocale = (next) => {
        if (next === locale.value) {
            return;
        }
        router.post(
            '/locale',
            { locale: next },
            { preserveScroll: true, preserveState: true },
        );
    };

    return {
        locale,
        t,
        setLocale,
    };
}
