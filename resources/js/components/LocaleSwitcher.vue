<script setup>
import { Button } from '@/components/ui/button';
import { useI18n } from '@/composables/useI18n';

const { locale, setLocale } = useI18n();

const toggle = () => {
    setLocale(locale.value === 'en' ? 'bn' : 'en');
};
</script>

<template>
    <Button
        type="button"
        variant="outline"
        size="sm"
        class="h-8 px-2.5 text-xs font-medium"
        @click="toggle"
    >
        {{ locale === 'en' ? 'বাংলা' : 'English' }}
    </Button>
</template>
