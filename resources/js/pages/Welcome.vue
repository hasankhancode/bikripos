<script setup>
import { Head } from '@inertiajs/vue3';
import LandingAbout from '@/components/landing/LandingAbout.vue';
import LandingClientsMarquee from '@/components/landing/LandingClientsMarquee.vue';
import LandingFaq from '@/components/landing/LandingFaq.vue';
import LandingFeatures from '@/components/landing/LandingFeatures.vue';
import LandingFooter from '@/components/landing/LandingFooter.vue';
import LandingHero from '@/components/landing/LandingHero.vue';
import LandingNavbar from '@/components/landing/LandingNavbar.vue';
import LandingPricing from '@/components/landing/LandingPricing.vue';
import LandingShowcase from '@/components/landing/LandingShowcase.vue';
import LandingSolutions from '@/components/landing/LandingSolutions.vue';

defineProps({
    plans: { type: Array, default: () => [] },
});
</script>

<template>
    <Head title="BikriPOS — Smart Multi-Branch POS & Due Ledger for Bangladesh">
        <meta
            head-key="description"
            name="description"
            content="BikriPOS is a multi-branch cloud POS built for Bangladeshi retail shops, super shops, and pharmacies — barcode billing, Due (Baki) ledger, thermal receipts, and bKash/Nagad reconciliation. Start your 7-day free trial."
        />
        <meta
            head-key="keywords"
            name="keywords"
            content="POS software Bangladesh, BikriPOS, supershop POS BD, pharmacy POS Bangladesh, baki ledger software, bKash POS, multi-branch inventory BD"
        />
        <meta head-key="robots" name="robots" content="index, follow" />
        <meta
            head-key="og:title"
            property="og:title"
            content="BikriPOS — Smart Multi-Branch POS for Bangladesh"
        />
        <meta
            head-key="og:description"
            property="og:description"
            content="Run your shop sales, stock, and customer dues from one calm ledger. 7-day free trial on signup."
        />
        <meta head-key="og:type" property="og:type" content="website" />
        <meta
            head-key="og:image"
            property="og:image"
            content="/images/pos-checkout.jpg"
        />
        <meta
            head-key="twitter:card"
            name="twitter:card"
            content="summary_large_image"
        />
    </Head>

    <div class="min-h-screen bg-[#FFFFFF] text-[#0F172A] antialiased">
        <LandingNavbar />
        <LandingHero />
        <LandingClientsMarquee />
        <LandingSolutions />
        <LandingFeatures />
        <LandingShowcase />
        <LandingAbout />
        <LandingPricing :plans="plans" />
        <LandingFaq />
        <LandingFooter />
    </div>
</template>
