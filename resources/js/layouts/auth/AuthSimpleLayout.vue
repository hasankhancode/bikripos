<script setup>
import { Link } from '@inertiajs/vue3';
import BikriPosLogo from '@/components/BikriPosLogo.vue';
import LocaleSwitcher from '@/components/LocaleSwitcher.vue';
import { home } from '@/routes';

defineProps({
    title: { type: String, default: '' },
    description: { type: String, default: '' },
});
</script>

<template>
    <div
        class="relative flex min-h-svh flex-col items-center justify-center gap-6 bg-background p-6 md:p-10"
    >
        <div class="absolute top-4 right-4">
            <LocaleSwitcher />
        </div>

        <div
            class="w-full max-w-sm rounded-lg border border-border bg-card p-6 sm:p-7"
        >
            <div class="flex flex-col gap-6">
                <div class="flex flex-col items-center gap-3">
                    <Link :href="home()" class="py-1">
                        <BikriPosLogo />
                    </Link>
                    <div class="space-y-1 text-center">
                        <h1
                            class="text-xl font-semibold tracking-tight text-foreground"
                        >
                            {{ title }}
                        </h1>
                        <p class="text-center text-sm text-muted-foreground">
                            {{ description }}
                        </p>
                    </div>
                </div>
                <slot />
            </div>
        </div>
    </div>
</template>
