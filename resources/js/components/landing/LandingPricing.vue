<script setup>
import { ref } from 'vue';
import PlanCard from '@/components/landing/PlanCard.vue';
import { useLandingContent } from '@/composables/useLandingContent';

defineProps({
    plans: { type: Array, default: () => [] },
});

const { copy } = useLandingContent();

const billingCycle = ref('monthly');
</script>

<template>
    <section
        id="pricing"
        class="border-t border-[#E7E2D6] bg-[#F8F6F1] py-16 sm:py-20"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div
                class="flex flex-col justify-between gap-6 sm:flex-row sm:items-baseline"
            >
                <div class="max-w-xl">
                    <h2
                        class="text-3xl font-semibold tracking-tight text-[#0F172A] sm:text-4xl"
                    >
                        {{ copy.pricingHeading }}
                    </h2>
                    <p class="mt-2.5 text-base leading-[1.6] text-[#475569]">
                        {{ copy.pricingSub }}
                    </p>
                </div>

                <div
                    class="inline-flex shrink-0 items-center gap-1 self-start rounded-[10px] border border-[#E7E2D6] bg-white p-1 sm:self-auto"
                >
                    <button
                        type="button"
                        class="rounded-[8px] px-4 py-2 text-sm font-medium transition-colors"
                        :class="
                            billingCycle === 'monthly'
                                ? 'bg-[#0F172A] text-white'
                                : 'text-[#475569] hover:text-[#0F172A]'
                        "
                        @click="billingCycle = 'monthly'"
                    >
                        {{ copy.monthly }}
                    </button>
                    <button
                        type="button"
                        class="inline-flex items-center gap-2 rounded-[8px] px-4 py-2 text-sm font-medium transition-colors"
                        :class="
                            billingCycle === 'yearly'
                                ? 'bg-[#0F172A] text-white'
                                : 'text-[#475569] hover:text-[#0F172A]'
                        "
                        @click="billingCycle = 'yearly'"
                    >
                        <span>{{ copy.yearly }}</span>
                        <span
                            class="rounded bg-[#ECFDF5] px-2 py-0.5 text-xs font-semibold text-[#059669]"
                        >
                            Save 17%
                        </span>
                    </button>
                </div>
            </div>

            <div class="mt-12 grid items-stretch gap-6 lg:grid-cols-3">
                <PlanCard
                    v-for="(plan, index) in plans"
                    :key="plan.id"
                    :plan="plan"
                    :index="index"
                    :billing-cycle="billingCycle"
                />
            </div>

            <div
                class="mt-8 flex flex-wrap items-center justify-center gap-x-3 gap-y-2 text-xs font-medium text-[#475569]"
            >
                <span>{{ copy.pricingTrust }}</span>
                <span class="inline-flex items-center gap-2">
                    <span
                        class="inline-flex items-center rounded-md border border-[#E2E8F0] bg-white px-2 py-0.5"
                    >
                        <img
                            src="/images/bkash-logo.svg"
                            alt="bKash"
                            class="h-7 w-auto"
                        />
                    </span>
                    <span
                        class="inline-flex items-center rounded-md border border-[#E2E8F0] bg-white px-2 py-0.5"
                    >
                        <img
                            src="/images/nagad-logo.svg"
                            alt="Nagad"
                            class="h-7 w-auto"
                        />
                    </span>
                </span>
            </div>
        </div>
    </section>
</template>
