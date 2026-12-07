<script setup>
import { Link } from '@inertiajs/vue3';
import { ArrowRight } from '@lucide/vue';
import { useLandingContent } from '@/composables/useLandingContent';
import { dashboard, register } from '@/routes';

const { copy, isLoggedIn, isSuperAdmin } = useLandingContent();

const primaryHref = () => {
    if (!isLoggedIn.value) {
        return register();
    }
    return isSuperAdmin.value ? '/admin' : dashboard();
};
</script>

<template>
    <section
        class="border-b border-[#E2E8F0] bg-[#F8FAFC] py-12 sm:py-14 lg:py-16"
    >
        <div
            class="mx-auto grid max-w-7xl items-center gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:gap-12"
        >
            <div class="lg:col-span-5">
                <h1
                    class="text-3xl font-semibold tracking-[-0.03em] text-[#0F172A] sm:text-[38px] xl:text-[42px] xl:leading-[1.12]"
                >
                    <span class="sm:whitespace-nowrap">{{
                        copy.heroTitleLine1
                    }}</span>
                    <span class="block text-[#059669]">{{
                        copy.heroTitleLine2
                    }}</span>
                </h1>

                <p class="mt-3.5 text-base font-medium text-slate-700">
                    দোকানের বিক্রি, বাকি, স্টক — এক স্ক্রিনে।
                </p>

                <p
                    class="mt-3.5 max-w-md text-[15px] leading-[1.6] text-[#475569] sm:text-base"
                >
                    {{ copy.heroSubtitle }}
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <Link
                        :href="primaryHref()"
                        class="inline-flex items-center gap-2 rounded-[10px] bg-[#059669] px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#047857]"
                    >
                        {{ isLoggedIn ? copy.dashboardBtn : copy.startTrial }}
                        <ArrowRight class="h-4 w-4" />
                    </Link>
                    <a
                        href="#showcase"
                        class="inline-flex items-center gap-2 rounded-[10px] border border-[#E2E8F0] bg-white px-5 py-3 text-sm font-medium text-[#0F172A] transition-colors hover:border-[#CBD5E1] hover:bg-[#F8FAFC]"
                    >
                        {{ copy.navShowcase }}
                    </a>
                </div>

                <div
                    class="mt-6 flex flex-wrap items-center gap-x-2 gap-y-1.5 text-xs font-medium text-[#475569]"
                >
                    <span>7-day free trial · No credit card ·</span>
                    <span class="inline-flex items-center gap-1.5">
                        <span
                            class="inline-flex items-center rounded border border-[#E2E8F0] bg-white px-1.5 py-0.5"
                        >
                            <img
                                src="/images/bkash-logo.svg"
                                alt="bKash"
                                class="h-5 w-auto"
                            />
                        </span>
                        <span
                            class="inline-flex items-center rounded border border-[#E2E8F0] bg-white px-1.5 py-0.5"
                        >
                            <img
                                src="/images/nagad-logo.svg"
                                alt="Nagad"
                                class="h-5 w-auto"
                            />
                        </span>
                    </span>
                    <span>· 58/80mm print</span>
                </div>
                <p class="mt-2 text-xs text-[#64748B]">
                    Trusted by
                    <span class="font-medium text-[#0F172A]">Poddo Shop</span>
                    &amp; retail counters across Bangladesh.
                </p>
            </div>

            <div class="lg:col-span-7">
                <div
                    class="overflow-hidden rounded-[12px] border border-[#E2E8F0] bg-white"
                >
                    <img
                        src="/images/pos-terminal-crop.jpg"
                        alt="BikriPOS Terminal product grid and cart billing screen"
                        class="w-full object-cover"
                    />
                    <div
                        class="flex flex-wrap items-center justify-between gap-2 border-t border-[#E2E8F0] bg-[#F8FAFC] px-4 py-2.5 text-xs text-[#475569]"
                    >
                        <span
                            class="inline-flex items-center gap-2 font-medium text-[#0F172A]"
                        >
                            <span class="h-2 w-2 rounded-full bg-[#059669]" />
                            Poddo Shop · Main Branch POS
                        </span>
                        <span
                            class="inline-flex flex-wrap items-center gap-1.5"
                        >
                            <span>Cash ·</span>
                            <img
                                src="/images/bkash-logo.svg"
                                alt="bKash"
                                class="h-5 w-auto"
                            />
                            <span>·</span>
                            <img
                                src="/images/nagad-logo.svg"
                                alt="Nagad"
                                class="h-5 w-auto"
                            />
                            <span>· Customer Due</span>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
