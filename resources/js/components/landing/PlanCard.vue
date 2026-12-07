<script setup>
import { Link } from '@inertiajs/vue3';
import { ArrowRight, Check } from '@lucide/vue';
import { useLandingContent } from '@/composables/useLandingContent';

const props = defineProps({
    plan: { type: Object, required: true },
    index: { type: Number, required: true },
    billingCycle: { type: String, required: true },
});

const {
    copy,
    isLoggedIn,
    formatPrice,
    planDisplayName,
    planSubtitle,
    planExtras,
} = useLandingContent();

const isPopular = () => props.index === 1;
</script>

<template>
    <div
        class="relative flex flex-col justify-between overflow-hidden rounded-[12px] border bg-white p-7 transition-colors"
        :class="
            isPopular()
                ? 'border-[#059669] ring-1 ring-[#059669] lg:-translate-y-1.5'
                : 'border-[#E7E2D6] hover:border-[#CBD5E1]'
        "
    >
        <div
            v-if="isPopular()"
            class="absolute inset-x-0 top-0 h-1 bg-[#059669]"
        />

        <div>
            <div class="flex items-start justify-between gap-2">
                <div>
                    <h3 class="text-xl font-semibold text-[#0F172A]">
                        {{ planDisplayName(plan) }}
                    </h3>
                    <p class="mt-1 text-xs text-[#64748B]">
                        {{ planSubtitle(index) }}
                    </p>
                </div>
                <span
                    v-if="isPopular()"
                    class="shrink-0 rounded-full bg-[#ECFDF5] px-3 py-1 text-xs font-semibold text-[#059669]"
                >
                    Most Popular
                </span>
            </div>

            <div class="mt-5 flex flex-wrap items-baseline gap-2">
                <span
                    class="text-4xl font-semibold tracking-tight text-[#0F172A] tabular-nums"
                >
                    {{
                        billingCycle === 'yearly'
                            ? formatPrice(Math.round(plan.price_yearly / 12))
                            : formatPrice(plan.price_monthly)
                    }}
                </span>
                <span class="text-sm text-[#64748B]">
                    {{ copy.perMonth }}
                </span>
                <span
                    v-if="billingCycle === 'yearly'"
                    class="text-sm text-[#94A3B8] tabular-nums line-through"
                >
                    {{ formatPrice(plan.price_monthly) }}
                </span>
            </div>
            <p
                v-if="billingCycle === 'yearly'"
                class="mt-1 text-xs font-medium text-[#059669] tabular-nums"
            >
                {{ formatPrice(plan.price_yearly) }}{{ copy.perYear }}
            </p>

            <dl
                class="mt-6 space-y-3 border-t border-dashed border-[#E7E2D6] pt-5 text-sm"
            >
                <div class="flex items-center justify-between">
                    <dt class="text-[#475569]">{{ copy.branches }}</dt>
                    <dd class="font-semibold text-[#0F172A] tabular-nums">
                        {{ plan.max_branches }}
                    </dd>
                </div>
                <div class="flex items-center justify-between">
                    <dt class="text-[#475569]">{{ copy.staff }}</dt>
                    <dd class="font-semibold text-[#0F172A] tabular-nums">
                        {{ plan.max_users }}
                    </dd>
                </div>
                <div class="flex items-center justify-between">
                    <dt class="text-[#475569]">{{ copy.products }}</dt>
                    <dd class="font-semibold text-[#0F172A] tabular-nums">
                        {{ Number(plan.max_products).toLocaleString('en-BD') }}
                    </dd>
                </div>
                <div
                    v-for="extra in planExtras(index)"
                    :key="extra"
                    class="flex items-center gap-2 text-[#0F172A]"
                >
                    <Check class="h-4 w-4 shrink-0 text-[#059669]" />
                    <span>{{ extra }}</span>
                </div>
            </dl>
        </div>

        <div class="mt-8">
            <Link
                :href="isLoggedIn ? '/billing' : `/register?plan=${plan.id}`"
                class="flex w-full items-center justify-center gap-2 rounded-[10px] px-4 py-3 text-sm font-semibold transition-colors"
                :class="
                    isPopular()
                        ? 'bg-[#059669] text-white hover:bg-[#047857]'
                        : 'border border-[#CBD5E1] bg-white text-[#0F172A] hover:border-[#0F172A] hover:bg-[#F8FAFC]'
                "
            >
                {{ isLoggedIn ? copy.manageBilling : copy.choosePlan }}
                <ArrowRight class="h-4 w-4" />
            </Link>
        </div>
    </div>
</template>
