<script setup>
import { Link } from '@inertiajs/vue3';
import { useLandingContent } from '@/composables/useLandingContent';
import { dashboard, login, register } from '@/routes';

const { copy, isLoggedIn, isSuperAdmin } = useLandingContent();

const productLinks = [
    { href: '#features', key: 'navFeatures' },
    { href: '#showcase', key: 'navShowcase' },
    { href: '#about', key: 'navAbout' },
    { href: '#pricing', key: 'navPricing' },
    { href: '#faq', key: 'navFaq' },
];

const dashboardHref = () => (isSuperAdmin.value ? '/admin' : dashboard());
</script>

<template>
    <footer class="border-t border-[#E2E8F0] bg-[#F8FAFC] text-[#0F172A]">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:py-16">
            <div
                class="grid gap-10 border-b border-[#E2E8F0] pb-12 sm:grid-cols-2 lg:grid-cols-12"
            >
                <div class="lg:col-span-5">
                    <Link href="/" class="inline-flex items-center">
                        <img
                            src="/images/bikripos-logo.svg"
                            alt="BikriPOS — Smart Retail & Inventory"
                            class="h-12 w-auto sm:h-14"
                        />
                    </Link>
                    <p
                        class="mt-4 max-w-sm text-sm leading-relaxed text-[#475569]"
                    >
                        Cloud Point-of-Sale, Customer Due (Baki) Ledger,
                        Multi-Branch Inventory, and Cash Register software built
                        for Bangladeshi retail shops and super shops.
                    </p>
                    <div class="mt-5 space-y-1.5 text-sm text-[#475569]">
                        <div>
                            <span class="font-medium text-[#0F172A]"
                                >Office:</span
                            >
                            House 18, Road 11, Banani, Dhaka 1213, Bangladesh
                        </div>
                        <div>
                            <span class="font-medium text-[#0F172A]"
                                >Support Hours:</span
                            >
                            Saturday – Thursday, 9:00 AM – 10:00 PM BST
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-2">
                    <h3 class="text-sm font-semibold text-[#0F172A]">
                        Product
                    </h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-[#475569]">
                        <li v-for="link in productLinks" :key="link.key">
                            <a :href="link.href" class="hover:text-[#059669]">{{
                                copy[link.key]
                            }}</a>
                        </li>
                    </ul>
                </div>

                <div class="lg:col-span-3">
                    <h3 class="text-sm font-semibold text-[#0F172A]">
                        Account &amp; Support
                    </h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-[#475569]">
                        <li v-if="isLoggedIn">
                            <Link
                                :href="dashboardHref()"
                                class="font-medium text-[#059669] hover:underline"
                            >
                                {{ copy.dashboardBtn }}
                            </Link>
                        </li>
                        <template v-else>
                            <li>
                                <Link
                                    :href="register()"
                                    class="font-medium text-[#059669] hover:underline"
                                >
                                    {{ copy.startTrial }}
                                </Link>
                            </li>
                            <li>
                                <Link
                                    :href="login()"
                                    class="hover:text-[#0F172A]"
                                >
                                    {{ copy.signIn }}
                                </Link>
                            </li>
                        </template>
                        <li>Email: support@bikripos.com</li>
                        <li>Phone: +880 1700-000000</li>
                    </ul>
                </div>

                <div class="lg:col-span-2">
                    <h3 class="text-sm font-semibold text-[#0F172A]">
                        Ready For
                    </h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-[#475569]">
                        <li class="flex flex-wrap items-center gap-2">
                            <span
                                class="inline-flex items-center rounded border border-[#E2E8F0] bg-white px-2 py-0.5"
                            >
                                <img
                                    src="/images/bkash-logo.svg"
                                    alt="bKash"
                                    class="h-6 w-auto"
                                />
                            </span>
                            <span
                                class="inline-flex items-center rounded border border-[#E2E8F0] bg-white px-2 py-0.5"
                            >
                                <img
                                    src="/images/nagad-logo.svg"
                                    alt="Nagad"
                                    class="h-6 w-auto"
                                />
                            </span>
                        </li>
                        <li>58mm / 80mm Thermal</li>
                        <li>USB Barcode Scanners</li>
                        <li>EN &amp; বাংলা Counter</li>
                    </ul>
                </div>
            </div>

            <div
                class="mt-8 flex flex-col justify-between gap-4 text-xs text-[#64748B] sm:flex-row sm:items-center"
            >
                <span
                    >© {{ new Date().getFullYear() }} BikriPOS Technologies. All
                    rights reserved.</span
                >
                <span>Multi-Tenant Cloud POS · Built in Dhaka, Bangladesh</span>
            </div>
        </div>
    </footer>
</template>
