<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { useI18n } from '@/composables/useI18n';
import { cn } from '@/lib/utils';

const page = usePage();
const { t } = useI18n();

const tabs = [
    { key: 'products', label: () => t('catalog.products'), href: '/products' },
    {
        key: 'categories',
        label: () => t('catalog.categories'),
        href: '/categories',
    },
    { key: 'brands', label: () => t('catalog.brands'), href: '/brands' },
    { key: 'units', label: () => t('catalog.units'), href: '/units' },
];

const isActive = (href) => page.url.startsWith(href);
</script>

<template>
    <nav class="flex flex-wrap gap-1 border-b border-border">
        <Link
            v-for="tab in tabs"
            :key="tab.key"
            :href="tab.href"
            :class="
                cn(
                    'border-b-2 px-3 py-2 text-sm font-medium transition-colors',
                    isActive(tab.href)
                        ? 'border-primary text-foreground'
                        : 'border-transparent text-muted-foreground hover:text-foreground',
                )
            "
        >
            {{ tab.label() }}
        </Link>
    </nav>
</template>
