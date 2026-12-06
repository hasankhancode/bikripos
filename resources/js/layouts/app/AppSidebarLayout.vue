<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import AppContent from '@/components/AppContent.vue';
import AppShell from '@/components/AppShell.vue';
import AppSidebar from '@/components/AppSidebar.vue';
import AppSidebarHeader from '@/components/AppSidebarHeader.vue';
import { Toaster } from '@/components/ui/sonner';

defineProps({
    breadcrumbs: { type: Array, default: () => [] },
});

const page = usePage();
const subscription = computed(() => page.props.auth?.subscription ?? null);
const announcements = computed(() => page.props.announcements ?? []);
</script>

<template>
    <AppShell variant="sidebar">
        <AppSidebar />
        <AppContent variant="sidebar" class="min-w-0 overflow-x-clip">
            <AppSidebarHeader :breadcrumbs="breadcrumbs" />

            <div
                v-if="subscription?.on_trial"
                class="flex flex-wrap items-center justify-between gap-2 border-b border-border bg-accent/60 px-4 py-2 text-xs md:px-6"
            >
                <span class="font-medium text-accent-foreground">
                    7-Day Free Trial ({{ subscription.plan_name }}) —
                    {{ subscription.days_left }} day(s) remaining.
                </span>
                <Link
                    href="/billing"
                    class="font-semibold text-primary hover:underline"
                >
                    Subscribe Now
                </Link>
            </div>

            <div
                v-for="notice in announcements"
                :key="notice.id"
                class="border-b border-border bg-muted/50 px-4 py-2 text-xs md:px-6"
            >
                <span class="font-semibold">{{ notice.title }}:</span>
                <span class="ml-1 text-muted-foreground">{{
                    notice.message
                }}</span>
            </div>

            <slot />
        </AppContent>
        <Toaster />
    </AppShell>
</template>
