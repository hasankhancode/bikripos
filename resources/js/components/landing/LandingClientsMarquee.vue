<script setup>
import ClientLogoCard from '@/components/ClientLogoCard.vue';
import { useLandingContent } from '@/composables/useLandingContent';

const { copy } = useLandingContent();

const clientsRow1 = [
    'poddo-shop',
    'dhaka-basket',
    'lazz-care',
    'padma-mart',
    'goodlife',
    'banani-store',
    'deshi-pharma',
    'metro-bazaar',
];

const clientsRow2 = [
    'virgo',
    'miclo',
    'bengal-rise',
    'sailor',
    'green-valley',
    'crescent-tech',
    'sonargaon',
];
</script>

<template>
    <section
        class="overflow-hidden border-t border-[#E2E8F0] bg-white py-10 sm:py-12"
    >
        <div class="mx-auto max-w-7xl px-4 text-center sm:px-6">
            <h2
                class="text-2xl font-medium tracking-tight text-[#0F172A] sm:text-3xl"
            >
                {{ copy.clientsHeading }}
            </h2>
            <p class="mt-2 text-sm text-[#64748B] sm:text-base">
                {{ copy.clientsSub }}
            </p>
        </div>

        <div class="relative mt-10 space-y-4">
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-y-0 left-0 z-10 w-16 bg-linear-to-r from-white to-transparent sm:w-28"
            />
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-y-0 right-0 z-10 w-16 bg-linear-to-l from-white to-transparent sm:w-28"
            />

            <div class="marquee-group flex overflow-hidden">
                <div
                    v-for="copyIndex in 2"
                    :key="`r1-track-${copyIndex}`"
                    class="marquee-track marquee-left flex shrink-0 items-center gap-4 pr-4"
                    :aria-hidden="copyIndex === 2 ? 'true' : undefined"
                >
                    <ClientLogoCard
                        v-for="(brand, idx) in [...clientsRow1, ...clientsRow1]"
                        :key="`r1-${copyIndex}-${idx}-${brand}`"
                        :brand="brand"
                    />
                </div>
            </div>

            <div class="marquee-group flex overflow-hidden">
                <div
                    v-for="copyIndex in 2"
                    :key="`r2-track-${copyIndex}`"
                    class="marquee-track marquee-right flex shrink-0 items-center gap-4 pr-4"
                    :aria-hidden="copyIndex === 2 ? 'true' : undefined"
                >
                    <ClientLogoCard
                        v-for="(brand, idx) in [...clientsRow2, ...clientsRow2]"
                        :key="`r2-${copyIndex}-${idx}-${brand}`"
                        :brand="brand"
                    />
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
.marquee-left {
    animation: marquee-scroll-left 22s linear infinite;
    will-change: transform;
}

.marquee-right {
    animation: marquee-scroll-right 24s linear infinite;
    will-change: transform;
}

@keyframes marquee-scroll-left {
    0% {
        transform: translate3d(0, 0, 0);
    }
    100% {
        transform: translate3d(-100%, 0, 0);
    }
}

@keyframes marquee-scroll-right {
    0% {
        transform: translate3d(-100%, 0, 0);
    }
    100% {
        transform: translate3d(0, 0, 0);
    }
}

@media (prefers-reduced-motion: reduce) {
    .marquee-left,
    .marquee-right {
        animation: none;
    }
}
</style>
