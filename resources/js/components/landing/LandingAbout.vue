<script setup>
import { ArrowRight } from '@lucide/vue';
import WhatsAppIcon from '@/components/landing/WhatsAppIcon.vue';
import { useLandingContent } from '@/composables/useLandingContent';

const { copy, locale } = useLandingContent();

const stats = [
    { value: '7 Days', label: 'Free Trial', accent: true },
    { value: '58/80mm', label: 'Thermal Receipt', accent: false },
    { value: '4 Roles', label: 'Staff Access', accent: false },
    { value: '2 Langs', label: 'EN & বাংলা UI', accent: false },
];
</script>

<template>
    <section
        id="about"
        class="border-t border-[#E2E8F0] bg-[#F8FAFC] py-14 sm:py-16"
    >
        <div
            class="mx-auto grid max-w-7xl items-stretch gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:gap-12"
        >
            <div class="lg:col-span-5">
                <div
                    class="h-full overflow-hidden rounded-[12px] border border-[#E2E8F0] bg-white"
                >
                    <img
                        src="/images/about-shopkeeper.jpg"
                        alt="Bangladeshi shopkeeper handing thermal POS receipt to a customer"
                        class="h-full min-h-[340px] w-full object-cover"
                    />
                </div>
            </div>

            <div class="flex flex-col justify-center lg:col-span-7">
                <h2
                    class="text-3xl font-semibold tracking-tight text-[#0F172A] sm:text-4xl"
                >
                    {{ copy.aboutHeading }}
                </h2>

                <div class="mt-4 space-y-3 text-base">
                    <p class="leading-[1.6] text-[#0F172A]">
                        {{ copy.aboutP1 }}
                    </p>
                    <p class="leading-[1.5] text-[#475569]">
                        {{ copy.aboutP2 }}
                    </p>
                </div>

                <div
                    class="mt-5 flex items-start gap-3 rounded-[10px] border border-[#E2E8F0] bg-white p-4"
                >
                    <div
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#059669] text-xs font-semibold text-white"
                    >
                        HK
                    </div>
                    <div class="text-sm">
                        <p class="leading-[1.5] text-[#0F172A]">
                            "We built BikriPOS after watching local shopkeepers
                            spend every night reconciling paper khata ledgers by
                            hand."
                        </p>
                        <p class="mt-1 text-xs font-medium text-[#64748B]">
                            Hasan Khan · Founder, BikriPOS
                        </p>
                    </div>
                </div>

                <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
                    <div
                        v-for="stat in stats"
                        :key="stat.label"
                        class="rounded-[10px] border border-[#E2E8F0] bg-white p-3.5"
                    >
                        <div
                            class="text-lg font-semibold tabular-nums"
                            :class="
                                stat.accent
                                    ? 'text-[#059669]'
                                    : 'text-[#0F172A]'
                            "
                        >
                            {{ stat.value }}
                        </div>
                        <div class="mt-0.5 text-xs text-[#64748B]">
                            {{ stat.label }}
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <a
                        href="#showcase"
                        class="inline-flex items-center gap-2 rounded-[10px] bg-[#059669] px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#047857]"
                    >
                        {{ copy.navShowcase }}
                        <ArrowRight class="h-4 w-4" />
                    </a>
                    <a
                        href="https://wa.me/8801700000000"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 rounded-[10px] border border-[#E2E8F0] bg-white px-5 py-2.5 text-sm font-medium text-[#0F172A] transition-colors hover:border-[#CBD5E1] hover:bg-[#F8FAFC]"
                    >
                        <WhatsAppIcon />
                        <span>{{
                            locale === 'bn'
                                ? 'WhatsApp-এ কথা বলুন'
                                : 'Talk on WhatsApp'
                        }}</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
</template>
