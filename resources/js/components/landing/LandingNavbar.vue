<script setup>
import { Link } from '@inertiajs/vue3';
import { ArrowRight, Globe, Menu, X } from '@lucide/vue';
import { ref } from 'vue';
import { useLandingContent } from '@/composables/useLandingContent';
import { dashboard, login, register } from '@/routes';

const { copy, locale, setLocale, isLoggedIn, isSuperAdmin } =
    useLandingContent();

const mobileMenuOpen = ref(false);

const navLinks = [
    { href: '#features', key: 'navFeatures' },
    { href: '#showcase', key: 'navShowcase' },
    { href: '#about', key: 'navAbout' },
    { href: '#pricing', key: 'navPricing' },
    { href: '#faq', key: 'navFaq' },
];

const dashboardHref = () => (isSuperAdmin.value ? '/admin' : dashboard());
</script>

<template>
    <header class="sticky top-0 z-40 border-b border-[#E2E8F0] bg-white">
        <div
            class="mx-auto flex h-[72px] max-w-7xl items-center justify-between px-4 sm:h-20 sm:px-6"
        >
            <Link href="/" class="flex items-center">
                <img
                    src="/images/bikripos-logo.svg"
                    alt="BikriPOS — Smart Retail & Inventory"
                    class="h-12 w-auto sm:h-14"
                />
            </Link>

            <nav
                class="hidden items-center gap-7 text-[15px] font-semibold text-[#334155] md:flex"
            >
                <a
                    v-for="link in navLinks"
                    :key="link.key"
                    :href="link.href"
                    class="transition-colors hover:text-[#0F172A]"
                >
                    {{ copy[link.key] }}
                </a>
            </nav>

            <div class="hidden items-center gap-3 md:flex">
                <button
                    type="button"
                    class="inline-flex items-center gap-1.5 rounded-md px-2.5 py-1.5 text-sm font-semibold text-[#334155] transition-colors hover:bg-[#F8FAFC] hover:text-[#0F172A]"
                    @click="setLocale(locale === 'bn' ? 'en' : 'bn')"
                >
                    <Globe class="h-4 w-4" />
                    {{ locale === 'bn' ? 'EN' : 'বাংলা' }}
                </button>

                <Link
                    v-if="isLoggedIn"
                    :href="dashboardHref()"
                    class="inline-flex items-center gap-1.5 rounded-md bg-[#059669] px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-[#047857]"
                >
                    {{ copy.dashboardBtn }}
                    <ArrowRight class="h-4 w-4" />
                </Link>

                <template v-else>
                    <Link
                        :href="login()"
                        class="rounded-md px-3.5 py-2 text-sm font-semibold text-[#0F172A] transition-colors hover:bg-[#F8FAFC]"
                    >
                        {{ copy.signIn }}
                    </Link>
                    <Link
                        :href="register()"
                        class="inline-flex items-center rounded-md bg-[#059669] px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-[#047857]"
                    >
                        {{ copy.signUp }}
                    </Link>
                </template>
            </div>

            <button
                type="button"
                class="inline-flex items-center justify-center rounded-md border border-[#E2E8F0] p-2 text-[#475569] md:hidden"
                @click="mobileMenuOpen = !mobileMenuOpen"
            >
                <X v-if="mobileMenuOpen" class="h-5 w-5" />
                <Menu v-else class="h-5 w-5" />
            </button>
        </div>

        <div
            v-if="mobileMenuOpen"
            class="border-t border-[#E2E8F0] bg-white px-4 py-4 md:hidden"
        >
            <div
                class="flex flex-col gap-3 text-[15px] font-semibold text-[#334155]"
            >
                <a
                    v-for="link in navLinks"
                    :key="link.key"
                    :href="link.href"
                    @click="mobileMenuOpen = false"
                >
                    {{ copy[link.key] }}
                </a>
                <div
                    class="mt-2 flex items-center gap-2 border-t border-[#E2E8F0] pt-3"
                >
                    <button
                        type="button"
                        class="rounded-md border border-[#E2E8F0] px-3 py-1.5 text-sm font-medium text-[#475569]"
                        @click="setLocale(locale === 'bn' ? 'en' : 'bn')"
                    >
                        {{ locale === 'bn' ? 'EN' : 'বাংলা' }}
                    </button>
                    <Link
                        v-if="isLoggedIn"
                        :href="dashboardHref()"
                        class="flex-1 rounded-md bg-[#059669] px-3 py-2 text-center text-sm font-medium text-white"
                    >
                        {{ copy.dashboardBtn }}
                    </Link>
                    <template v-else>
                        <Link
                            :href="login()"
                            class="rounded-md border border-[#E2E8F0] px-3 py-2 text-sm font-medium text-[#0F172A]"
                        >
                            {{ copy.signIn }}
                        </Link>
                        <Link
                            :href="register()"
                            class="flex-1 rounded-md bg-[#059669] px-3 py-2 text-center text-sm font-medium text-white"
                        >
                            {{ copy.signUp }}
                        </Link>
                    </template>
                </div>
            </div>
        </div>
    </header>
</template>
