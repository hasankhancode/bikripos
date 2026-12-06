<script setup>
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import AppLogoIcon from '@/components/AppLogoIcon.vue';

const page = usePage();
const tenant = computed(() => page.props.auth?.tenant ?? null);
const displayName = computed(
    () => tenant.value?.name || page.props.name || 'BikriPOS',
);
</script>

<template>
    <img
        v-if="tenant?.logo_url"
        :src="tenant.logo_url"
        :alt="displayName"
        class="size-8 shrink-0 rounded-md border border-border object-cover"
    />
    <AppLogoIcon v-else class="size-8 shrink-0" />
    <div class="ml-1.5 grid flex-1 text-left text-sm">
        <span class="truncate leading-tight font-semibold tracking-tight">
            {{ displayName }}
        </span>
    </div>
</template>
