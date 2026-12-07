<script setup>
import { ref } from 'vue';
import DueLedgerPreview from '@/components/landing/DueLedgerPreview.vue';
import PosPreview from '@/components/landing/PosPreview.vue';
import SalesPreview from '@/components/landing/SalesPreview.vue';
import { useLandingContent } from '@/composables/useLandingContent';

const { copy } = useLandingContent();

const activeShowcaseTab = ref('pos');

const showcaseTabs = [
    { key: 'pos', label: 'POS Cart' },
    { key: 'due', label: 'Due Ledger' },
    { key: 'sales', label: '7-Day Sales' },
];
</script>

<template>
    <section
        id="showcase"
        class="border-t border-[#E2E8F0] bg-white py-24 sm:py-28"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div
                class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end"
            >
                <div class="max-w-xl">
                    <h2
                        class="text-3xl font-medium tracking-tight text-[#0F172A] sm:text-4xl"
                    >
                        {{ copy.showcaseHeading }}
                    </h2>
                    <p class="mt-3 text-[17px] leading-[1.5] text-[#475569]">
                        {{ copy.showcaseSub }}
                    </p>
                </div>

                <div
                    class="inline-flex rounded-md border border-[#E2E8F0] bg-[#F8FAFC] p-1"
                    role="tablist"
                    aria-label="Product showcase tabs"
                >
                    <button
                        v-for="tab in showcaseTabs"
                        :key="tab.key"
                        type="button"
                        role="tab"
                        :aria-selected="activeShowcaseTab === tab.key"
                        class="rounded px-3.5 py-1.5 text-sm font-medium transition-colors"
                        :class="
                            activeShowcaseTab === tab.key
                                ? 'bg-white text-[#0F172A]'
                                : 'text-[#475569] hover:text-[#0F172A]'
                        "
                        @click="activeShowcaseTab = tab.key"
                    >
                        {{ tab.label }}
                    </button>
                </div>
            </div>

            <PosPreview v-if="activeShowcaseTab === 'pos'" />
            <DueLedgerPreview v-else-if="activeShowcaseTab === 'due'" />
            <SalesPreview v-else />
        </div>
    </section>
</template>
