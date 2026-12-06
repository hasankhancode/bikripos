<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    ArrowRight,
    BarChart3,
    BookOpenCheck,
    Check,
    Globe,
    Menu,
    Minus,
    MonitorSmartphone,
    Package,
    Pill,
    Plus,
    Printer,
    ShieldCheck,
    Smartphone,
    Store,
    Wallet,
    X,
} from '@lucide/vue';
import { computed, onMounted, onUnmounted, ref } from 'vue';
import ClientLogoCard from '@/components/ClientLogoCard.vue';
import SolutionCardIcon from '@/components/SolutionCardIcon.vue';
import { useI18n } from '@/composables/useI18n';
import { dashboard, login, register } from '@/routes';

defineProps({
    plans: { type: Array, default: () => [] },
});

const page = usePage();
const { locale, setLocale } = useI18n();

const billingCycle = ref('monthly');
const mobileMenuOpen = ref(false);
const activeShowcaseTab = ref('pos');
const activeHeroModule = ref('cloud-pos');
const openFaqIndex = ref(0);

const heroModules = computed(() =>
    locale.value === 'bn'
        ? [
              {
                  id: 'cloud-pos',
                  label: 'ক্লাউড POS',
                  icon: MonitorSmartphone,
                  badge: 'ক্লাউড POS · ৫৮/৮০mm রিসিট',
                  image: '/images/pos-checkout.jpg',
              },
              {
                  id: 'retail',
                  label: 'রিটেইল ও সুপারশপ',
                  icon: Store,
                  badge: 'সুপারশপ ও মাল্টি-কাউন্টার',
                  image: '/images/hero-shop.jpg',
              },
              {
                  id: 'due',
                  label: 'বাকি (Due) লেজার',
                  icon: BookOpenCheck,
                  badge: 'বাকি লেজার · ১ ক্লিকে আদায়',
                  image: '/images/pos-checkout.jpg',
              },
              {
                  id: 'inventory',
                  label: 'স্টক ও পার্চেস',
                  icon: Package,
                  badge: 'মাল্টি-ব্রাঞ্চ স্টক কন্ট্রোল',
                  image: '/images/inventory-stock.jpg',
              },
              {
                  id: 'pharmacy',
                  label: 'ফার্মেসি POS',
                  icon: Pill,
                  badge: 'ফার্মেসি ও দ্রুত SKU সার্চ',
                  image: '/images/pharmacy-pos.jpg',
              },
              {
                  id: 'reports',
                  label: 'ভ্যাট ও রিপোর্ট',
                  icon: BarChart3,
                  badge: 'দৈনিক লাভ-ক্ষতি ও CSV রিপোর্ট',
                  image: '/images/inventory-stock.jpg',
              },
          ]
        : [
              {
                  id: 'cloud-pos',
                  label: 'Cloud POS',
                  icon: MonitorSmartphone,
                  badge: 'Cloud POS · 58/80mm Receipt',
                  image: '/images/pos-checkout.jpg',
              },
              {
                  id: 'retail',
                  label: 'Retail & Super Shop',
                  icon: Store,
                  badge: 'Super Shop · Multi-Cashier',
                  image: '/images/hero-shop.jpg',
              },
              {
                  id: 'due',
                  label: 'Due (Baki) Ledger',
                  icon: BookOpenCheck,
                  badge: 'Due Ledger · One-Click Collect',
                  image: '/images/pos-checkout.jpg',
              },
              {
                  id: 'inventory',
                  label: 'Inventory & Stock',
                  icon: Package,
                  badge: 'Branch-Isolated Stock Sync',
                  image: '/images/inventory-stock.jpg',
              },
              {
                  id: 'pharmacy',
                  label: 'Pharmacy POS',
                  icon: Pill,
                  badge: 'Pharmacy · Fast SKU Lookup',
                  image: '/images/pharmacy-pos.jpg',
              },
              {
                  id: 'reports',
                  label: 'VAT & Reports',
                  icon: BarChart3,
                  badge: '7-Day Sales · P&L + CSV',
                  image: '/images/inventory-stock.jpg',
              },
          ],
);

const currentHeroModule = computed(
    () =>
        heroModules.value.find((m) => m.id === activeHeroModule.value) ||
        heroModules.value[0],
);

let heroSlideTimer = null;

const startHeroAutoSlide = () => {
    if (heroSlideTimer) {
        clearInterval(heroSlideTimer);
    }
    heroSlideTimer = setInterval(() => {
        const list = heroModules.value;
        const currentIndex = list.findIndex(
            (m) => m.id === activeHeroModule.value,
        );
        const nextIndex = (currentIndex + 1) % list.length;
        activeHeroModule.value = list[nextIndex].id;
    }, 3000);
};

const selectHeroModule = (id) => {
    activeHeroModule.value = id;
    startHeroAutoSlide();
};

onMounted(() => {
    startHeroAutoSlide();
});

onUnmounted(() => {
    if (heroSlideTimer) {
        clearInterval(heroSlideTimer);
    }
});

const demoCatalog = [
    {
        id: 1,
        name: 'Miniket Rice 5kg',
        sku: 'GRC-101',
        price: 390,
        bg: '#FEF3C7',
        accent: '#D97706',
        kind: 'rice',
    },
    {
        id: 2,
        name: 'Rupchanda Oil 2L',
        sku: 'GRC-104',
        price: 345,
        bg: '#FEF9C3',
        accent: '#CA8A04',
        kind: 'oil',
    },
    {
        id: 3,
        name: 'Aarong Milk 1L',
        sku: 'DRY-202',
        price: 95,
        bg: '#EFF6FF',
        accent: '#2563EB',
        kind: 'milk',
    },
    {
        id: 4,
        name: 'Ispahani Tea 400g',
        sku: 'BEV-305',
        price: 210,
        bg: '#ECFDF5',
        accent: '#059669',
        kind: 'tea',
    },
];

const demoCart = ref([
    { id: 1, name: 'Miniket Rice 5kg', price: 390, qty: 1 },
    { id: 2, name: 'Rupchanda Oil 2L', price: 345, qty: 1 },
]);

const addDemoItem = (item) => {
    const existing = demoCart.value.find((row) => row.id === item.id);
    if (existing) {
        existing.qty += 1;
        return;
    }
    demoCart.value.push({
        id: item.id,
        name: item.name,
        price: item.price,
        qty: 1,
    });
};

const updateDemoQty = (id, delta) => {
    const idx = demoCart.value.findIndex((row) => row.id === id);
    if (idx === -1) return;
    const nextQty = demoCart.value[idx].qty + delta;
    if (nextQty <= 0) {
        demoCart.value.splice(idx, 1);
    } else {
        demoCart.value[idx].qty = nextQty;
    }
};

const demoSubtotal = computed(() =>
    demoCart.value.reduce((sum, item) => sum + item.price * item.qty, 0),
);

const isLoggedIn = computed(() => Boolean(page.props.auth?.user));
const isSuperAdmin = computed(
    () => page.props.auth?.user?.role === 'super_admin',
);

const copy = computed(() =>
    locale.value === 'bn'
        ? {
              navFeatures: 'ফিচার',
              navShowcase: 'ডেমো',
              navAbout: 'আমাদের সম্পর্কে',
              navPricing: 'প্রাইসিং',
              navFaq: 'প্রশ্নোত্তর',
              signIn: 'সাইন ইন',
              signUp: 'ফ্রি ট্রায়াল',
              dashboardBtn: 'ড্যাশবোর্ড',
              heroTitleLine1: 'দোকানের বিক্রি, স্টক ও বাকি',
              heroTitleLine2: 'সব হিসাব এক জায়গায়।',
              heroSubtitle:
                  'বাংলাদেশের সুপারশপ, মুদি দোকান ও রিটেইল কাউন্টারের জন্য তৈরি ক্লাউড POS। ৭ দিনের ফ্রি ট্রায়াল দিয়ে আজই শুরু করুন।',
              startTrial: '৭ দিনের ফ্রি ট্রায়াল শুরু করুন',
              viewPricing: 'প্রাইসিং দেখুন',
              clientsHeading: 'আমাদের সন্তুষ্ট ক্লায়েন্ট',
              clientsSub:
                  'সারা দেশের খুচরা দোকান, সুপারশপ ও ফার্মেসিগুলো প্রতিদিন BikriPOS ব্যবহার করছে।',
              solutionsHeading: 'সব ধরনের খুচরা ব্যবসার জন্য সেরা POS সলিউশন',
              exploreMore: 'আরও দেখুন',
              featuresHeading: 'কাউন্টারের প্রয়োজনীয় সবকিছু',
              showcaseHeading: 'সফটওয়্যারটি যাচাই করুন',
              showcaseSub:
                  'নিচের তিনটি অবস্থা থেকে POS কার্ট, বাকি লেজার অথবা ৭ দিনের বিক্রির হিসাব দেখুন।',
              aboutHeading: 'BikriPOS সম্পর্কে',
              aboutP1:
                  'BikriPOS Technologies ঢাকার বনানীতে গড়ে ওঠা একটি রিটেইল সফটওয়্যার কোম্পানি। সারা দেশের মুদি দোকান, সুপারশপ, ফার্মেসি ও মাল্টি-ব্রাঞ্চ ব্যবসার খাতা-কলমের ঝামেলা দূর করাই আমাদের লক্ষ্য।',
              aboutP2:
                  'দ্রুত বারকোড বিলিং, কাস্টমার বাকি লেজার, ক্যাশ রেজিস্টার ও bKash/Nagad হিসাব — সবই ইংরেজি এবং বাংলা ভাষায় পাওয়া যায়।',
              pricingHeading: 'সহজ ও স্বচ্ছ প্রাইসিং',
              pricingSub:
                  'প্রতিটি নতুন দোকানে ৭ দিনের ফ্রি ট্রায়াল। ট্রায়াল শেষে bKash, Nagad, Rocket বা ব্যাংক ট্রান্সফারে পেমেন্ট করুন।',
              monthly: 'মাসিক',
              yearly: 'বাৎসরিক',
              perMonth: '/ মাস',
              perYear: '/ বছর',
              branches: 'ব্রাঞ্চ',
              staff: 'স্টাফ ইউজার',
              products: 'প্রোডাক্ট',
              choosePlan: 'প্ল্যান বেছে নিন',
              manageBilling: 'বিলিং দেখুন',
              faqHeading: 'সচরাচর জিজ্ঞাসিত প্রশ্ন',
          }
        : {
              navFeatures: 'Features',
              navShowcase: 'Live Demo',
              navAbout: 'About',
              navPricing: 'Pricing',
              navFaq: 'FAQ',
              signIn: 'Sign In',
              signUp: 'Start Free Trial',
              dashboardBtn: 'Dashboard',
              heroTitleLine1: 'Calm, fast POS for',
              heroTitleLine2: 'Bangladeshi retail.',
              heroSubtitle:
                  'Manage counter billing, customer Due (Baki), multi-branch stock, and bKash or Nagad reconciliation in one quiet ledger.',
              startTrial: 'Start 7-Day Free Trial',
              viewPricing: 'View Pricing',
              clientsHeading: 'Some of Our Happy Clients',
              clientsSub:
                  'Trusted by neighborhood super shops, pharmacies, and retail counters across Bangladesh.',
              solutionsHeading:
                  'The Best POS Software & Solutions for Every Retail Business',
              exploreMore: 'Explore More',
              featuresHeading: 'What your counter gets',
              showcaseHeading: 'One counter, three daily views',
              showcaseSub:
                  'Test the interactive POS cart below, or switch to the Due ledger and 7-day sales view.',
              aboutHeading: 'About BikriPOS',
              aboutP1:
                  'BikriPOS Technologies is built in Dhaka for independent grocery stores, mini-marts, pharmacies, and multi-branch retailers across all 64 districts.',
              aboutP2:
                  'Instead of noisy ERP screens, every workflow stays focused on what happens at the counter: fast barcode scans, locked inventory counts, clear Due ledgers, and accurate register closing.',
              pricingHeading: 'Itemised, transparent pricing',
              pricingSub:
                  'Every new shop starts with a 7-day free trial. Activate any plan afterward via bKash, Nagad, Rocket, or Bank.',
              monthly: 'Monthly',
              yearly: 'Yearly',
              perMonth: '/ month',
              perYear: '/ year',
              branches: 'Branches',
              staff: 'Staff Users',
              products: 'Products',
              choosePlan: 'Start 7-Day Free Trial',
              manageBilling: 'Go to Billing',
              faqHeading: 'Questions & Answers',
          },
);

const solutions = computed(() =>
    locale.value === 'bn'
        ? [
              {
                  type: 'pharmacy',
                  title: 'ফার্মেসি ম্যানেজমেন্ট POS',
                  href: '#showcase',
              },
              {
                  type: 'due',
                  title: 'কাস্টমার বাকি (Due) ও ভ্যাট',
                  href: '#showcase',
              },
              {
                  type: 'inventory',
                  title: 'মাল্টি-ব্রাঞ্চ ইনভেন্টরি ও স্টক',
                  href: '#features',
              },
              {
                  type: 'apparel',
                  title: 'ফ্যাশন ও ইলেকট্রনিক্স স্টোর',
                  href: '#features',
              },
              {
                  type: 'supershop',
                  title: 'সুপারশপ ও মিনি-মার্ট POS',
                  href: '#showcase',
              },
              {
                  type: 'reports',
                  title: 'ক্যাশ রেজিস্টার ও P&L রিপোর্ট',
                  href: '#pricing',
              },
          ]
        : [
              {
                  type: 'pharmacy',
                  title: 'Pharmacy Management POS',
                  href: '#showcase',
              },
              {
                  type: 'due',
                  title: 'Due (Baki) & VAT Management',
                  href: '#showcase',
              },
              {
                  type: 'inventory',
                  title: 'Multi-Branch Inventory & Stock',
                  href: '#features',
              },
              {
                  type: 'apparel',
                  title: 'Apparel & Electronics Store POS',
                  href: '#features',
              },
              {
                  type: 'supershop',
                  title: 'Supershop Management Software',
                  href: '#showcase',
              },
              {
                  type: 'reports',
                  title: 'Cash Register & P&L Reports',
                  href: '#pricing',
              },
          ],
);

const features = computed(() =>
    locale.value === 'bn'
        ? [
              {
                  icon: Printer,
                  title: 'দ্রুত POS ও থার্মাল রিসিট',
                  desc: 'বারকোড স্ক্যান, ডিসকাউন্ট, স্প্লিট পেমেন্ট এবং 58mm/80mm রিসিট প্রিন্ট।',
              },
              {
                  icon: BookOpenCheck,
                  title: 'কাস্টমার বাকি (Due) লেজার',
                  desc: 'প্রতিটি কাস্টমারের বাকি হিসাব এবং আংশিক বা পূর্ণ টাকা সংগ্রহ।',
              },
              {
                  icon: Package,
                  title: 'মাল্টি-ব্রাঞ্চ ইনভেন্টরি',
                  desc: 'ভ্যারিয়েন্ট, লো-স্টক অ্যালার্ট ও সাপ্লায়ার পার্চেস অর্ডার।',
              },
              {
                  icon: Wallet,
                  title: 'ক্যাশ রেজিস্টার ও শিফট',
                  desc: 'প্রতিদিনের ক্যাশ খোলা-বন্ধ ও হাতে থাকা টাকার নিখুঁত হিসাব।',
              },
              {
                  icon: BarChart3,
                  title: 'লাভ-ক্ষতি ও পেমেন্ট রিপোর্ট',
                  desc: 'Cash, bKash, Nagad, Rocket-এর আলাদা হিসাব ও CSV এক্সপোর্ট।',
              },
              {
                  icon: ShieldCheck,
                  title: 'স্টাফ রোল ও 2FA সিকিউরিটি',
                  desc: 'Owner, Manager, Cashier ও Accountant পারমিশন এবং এনক্রিপ্টেড সেশন।',
              },
          ]
        : [
              {
                  icon: Printer,
                  title: 'Fast POS & Thermal Print',
                  desc: 'Barcode scanning, item discounts, split payments, and crisp 58mm or 80mm receipts.',
              },
              {
                  icon: BookOpenCheck,
                  title: 'Customer Due (Baki) Ledger',
                  desc: 'Track customer balances clearly and collect partial or full dues in one click.',
              },
              {
                  icon: Package,
                  title: 'Multi-Branch Inventory',
                  desc: 'Manage variants, low-stock alerts, supplier purchases, and branch-isolated stock.',
              },
              {
                  icon: Wallet,
                  title: 'Cash Register & Shifts',
                  desc: 'Open daily shifts with a float and reconcile expected vs. counted cash at closing.',
              },
              {
                  icon: BarChart3,
                  title: 'P&L Reports & CSV Export',
                  desc: 'Track Cash, bKash, Nagad, Rocket, and Card alongside daily net profit reports.',
              },
              {
                  icon: ShieldCheck,
                  title: 'Role Permissions & 2FA',
                  desc: 'Owner, Manager, Cashier, and Accountant roles with audit logs and TOTP 2FA.',
              },
          ],
);

const faqs = computed(() =>
    locale.value === 'bn'
        ? [
              {
                  q: '৭ দিনের ফ্রি ট্রায়ালের পর কী হবে?',
                  a: 'সাইন আপ করার সাথে সাথেই আপনার সিলেক্ট করা প্ল্যানে ৭ দিনের ফ্রি ট্রায়াল চালু হবে। ৭ দিন শেষ হলে বিলিং পেজ থেকে bKash, Nagad, Rocket বা ব্যাংক ট্রান্সফারের মাধ্যমে পেমেন্ট করে পুনরায় সব অ্যাক্সেস চালু করতে পারবেন।',
              },
              {
                  q: 'কীভাবে পেমেন্ট করতে পারব?',
                  a: 'বিলিং পেজ থেকে পছন্দের প্ল্যান ও মেয়াদ সিলেক্ট করে bKash, Nagad, Rocket বা ব্যাংক ট্রান্সফারের Transaction ID সাবমিট করলেই Super Admin যাচাই করে অ্যাক্টিভ করে দেবে।',
              },
              {
                  q: 'বাংলা এবং ইংরেজি দুই ভাষাতেই কি ব্যবহার করা যাবে?',
                  a: 'হ্যাঁ, উপরের মেনু বা ড্যাশবোর্ড থেকে যেকোনো সময় এক ক্লিকে ইংরেজি ও বাংলা ভাষা পরিবর্তন করা যায়।',
              },
              {
                  q: 'একাধিক ব্রাঞ্চ ও আলাদা ক্যাশিয়ার কি একসাথে কাজ করতে পারবে?',
                  a: 'অবশ্যই। আপনার প্ল্যানের লিমিট অনুযায়ী একাধিক ব্রাঞ্চ এবং Owner, Manager, Cashier ও Accountant রোল দিয়ে আলাদা ইউজার তৈরি করা যাবে।',
              },
          ]
        : [
              {
                  q: 'How does the 7-day free trial work?',
                  a: 'Every new shop receives full access to its chosen plan for 7 days. Once the trial ends, your data remains safe and the app directs you to Billing to submit a plan payment before continuing POS operations.',
              },
              {
                  q: 'Which payment methods are accepted?',
                  a: 'You can pay via bKash, Nagad, Rocket, or Bank transfer from the Billing page and submit your Transaction ID for activation.',
              },
              {
                  q: 'Can staff switch between English and Bangla?',
                  a: 'Yes. Anyone on your team can switch between English and Bangla anytime from the top bar without affecting stored records.',
              },
              {
                  q: 'Is my shop data isolated from other businesses?',
                  a: 'Yes. Every record is strictly scoped by tenant and branch at the database, middleware, and policy layers, with encrypted sessions and optional 2FA.',
              },
          ],
);

const formatPrice = (value) => {
    const num = Number(value || 0);
    return `৳ ${num.toLocaleString('en-BD', { maximumFractionDigits: 0 })}`;
};

const clientsRow1 = [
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

const planPrice = (plan) =>
    billingCycle.value === 'yearly' ? plan.price_yearly : plan.price_monthly;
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
        <!-- Quiet Navigation -->
        <header
            class="sticky top-0 z-40 border-b border-[#E2E8F0] bg-white/95 backdrop-blur-xs"
        >
            <div
                class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6"
            >
                <Link href="/" class="flex items-center">
                    <img
                        src="/images/bikripos-logo.svg"
                        alt="BikriPOS — Smart Retail & Inventory"
                        class="h-10 w-auto"
                    />
                </Link>

                <nav
                    class="hidden items-center gap-7 text-sm font-medium text-[#475569] md:flex"
                >
                    <a
                        href="#features"
                        class="transition-colors hover:text-[#0F172A]"
                    >
                        {{ copy.navFeatures }}
                    </a>
                    <a
                        href="#showcase"
                        class="transition-colors hover:text-[#0F172A]"
                    >
                        {{ copy.navShowcase }}
                    </a>
                    <a
                        href="#about"
                        class="transition-colors hover:text-[#0F172A]"
                    >
                        {{ copy.navAbout }}
                    </a>
                    <a
                        href="#pricing"
                        class="transition-colors hover:text-[#0F172A]"
                    >
                        {{ copy.navPricing }}
                    </a>
                    <a
                        href="#faq"
                        class="transition-colors hover:text-[#0F172A]"
                    >
                        {{ copy.navFaq }}
                    </a>
                </nav>

                <div class="hidden items-center gap-3 md:flex">
                    <button
                        type="button"
                        class="inline-flex items-center gap-1.5 rounded-md px-2.5 py-1.5 text-sm font-medium text-[#475569] transition-colors hover:bg-[#F8FAFC] hover:text-[#0F172A]"
                        @click="setLocale(locale === 'bn' ? 'en' : 'bn')"
                    >
                        <Globe class="h-4 w-4" />
                        {{ locale === 'bn' ? 'EN' : 'বাংলা' }}
                    </button>

                    <Link
                        v-if="isLoggedIn"
                        :href="isSuperAdmin ? '/admin' : dashboard()"
                        class="inline-flex items-center gap-1.5 rounded-md bg-[#059669] px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-[#047857]"
                    >
                        {{ copy.dashboardBtn }}
                        <ArrowRight class="h-4 w-4" />
                    </Link>

                    <template v-else>
                        <Link
                            :href="login()"
                            class="rounded-md px-3.5 py-2 text-sm font-medium text-[#0F172A] transition-colors hover:bg-[#F8FAFC]"
                        >
                            {{ copy.signIn }}
                        </Link>
                        <Link
                            :href="register()"
                            class="inline-flex items-center rounded-md bg-[#059669] px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-[#047857]"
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

            <!-- Mobile Menu -->
            <div
                v-if="mobileMenuOpen"
                class="border-t border-[#E2E8F0] bg-white px-4 py-4 md:hidden"
            >
                <div
                    class="flex flex-col gap-3 text-sm font-medium text-[#475569]"
                >
                    <a href="#features" @click="mobileMenuOpen = false">{{
                        copy.navFeatures
                    }}</a>
                    <a href="#showcase" @click="mobileMenuOpen = false">{{
                        copy.navShowcase
                    }}</a>
                    <a href="#about" @click="mobileMenuOpen = false">{{
                        copy.navAbout
                    }}</a>
                    <a href="#pricing" @click="mobileMenuOpen = false">{{
                        copy.navPricing
                    }}</a>
                    <a href="#faq" @click="mobileMenuOpen = false">{{
                        copy.navFaq
                    }}</a>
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
                            :href="isSuperAdmin ? '/admin' : dashboard()"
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

        <!-- Hero: Selected Module Full-Bleed Background with Smooth Gradient Overlay -->
        <section
            class="relative overflow-hidden border-b border-[#E2E8F0] bg-white py-16 sm:py-24 lg:py-28"
        >
            <!-- Dynamic Background Image for Selected Module (Auto-slides every 3s with smooth fade) -->
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-0"
            >
                <Transition name="hero-fade">
                    <img
                        :key="currentHeroModule.id"
                        :src="currentHeroModule.image"
                        :alt="currentHeroModule.label"
                        class="absolute inset-0 h-full w-full object-cover object-center"
                    />
                </Transition>
                <!-- Smooth Left-to-Right Gradient for Crisp Text Readability -->
                <div
                    class="absolute inset-0 bg-linear-to-r from-white via-white/95 to-white/40 lg:via-white/90 lg:to-white/15"
                />
                <div
                    class="absolute inset-0 bg-linear-to-t from-white/80 via-transparent to-white/30 lg:hidden"
                />
            </div>

            <div
                class="relative mx-auto grid max-w-6xl items-end gap-10 px-4 sm:px-6 lg:grid-cols-12"
            >
                <div class="lg:col-span-7">
                    <div
                        class="inline-flex items-center gap-2 rounded-full border border-[#E2E8F0] bg-white/90 px-3.5 py-1 text-xs font-medium text-[#0F172A] backdrop-blur-xs"
                    >
                        <span class="h-2 w-2 rounded-full bg-[#059669]" />
                        <span>{{ currentHeroModule.badge }}</span>
                    </div>

                    <h1
                        class="mt-4 text-4xl font-semibold tracking-[-0.03em] text-[#0F172A] sm:text-5xl sm:leading-[1.1] lg:text-[54px]"
                    >
                        {{ copy.heroTitleLine1 }}
                        <span class="block text-[#059669]">{{
                            copy.heroTitleLine2
                        }}</span>
                    </h1>

                    <p
                        class="mt-4 max-w-xl text-base leading-[1.6] text-[#334155] sm:text-[17px]"
                    >
                        {{ copy.heroSubtitle }}
                    </p>

                    <!-- Interactive Module Selector Pills with Icons -->
                    <div class="mt-7 flex flex-wrap gap-2.5">
                        <button
                            v-for="mod in heroModules"
                            :key="mod.id"
                            type="button"
                            class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm font-medium transition-all"
                            :class="
                                activeHeroModule === mod.id
                                    ? 'border-[#059669] bg-[#059669] text-white shadow-xs'
                                    : 'border-[#E2E8F0] bg-white/90 text-[#0F172A] backdrop-blur-xs hover:border-[#CBD5E1] hover:bg-white'
                            "
                            @click="selectHeroModule(mod.id)"
                        >
                            <component
                                :is="mod.icon"
                                class="h-4 w-4 shrink-0"
                            />
                            <span>{{ mod.label }}</span>
                        </button>
                    </div>

                    <!-- Primary & Secondary CTAs -->
                    <div class="mt-8 flex flex-wrap items-center gap-3.5">
                        <Link
                            :href="
                                isLoggedIn
                                    ? isSuperAdmin
                                        ? '/admin'
                                        : dashboard()
                                    : register()
                            "
                            class="inline-flex items-center gap-2 rounded-md bg-[#0F172A] px-6 py-3 text-sm font-medium text-white transition-colors hover:bg-[#1E293B]"
                        >
                            {{
                                isLoggedIn ? copy.dashboardBtn : copy.startTrial
                            }}
                            <ArrowRight class="h-4 w-4" />
                        </Link>
                        <a
                            href="#pricing"
                            class="inline-flex items-center gap-2 rounded-md bg-[#059669] px-6 py-3 text-sm font-medium text-white transition-colors hover:bg-[#047857]"
                        >
                            {{ copy.viewPricing }}
                            <ArrowRight class="h-4 w-4" />
                        </a>
                    </div>

                    <!-- 3-Column Visual Trust Row -->
                    <div
                        class="mt-9 grid max-w-xl grid-cols-3 gap-4 border-t border-[#CBD5E1]/70 pt-6"
                    >
                        <div class="flex items-center gap-2.5">
                            <ShieldCheck
                                class="h-5 w-5 shrink-0 text-[#059669]"
                            />
                            <div>
                                <div
                                    class="text-sm font-semibold text-[#0F172A]"
                                >
                                    7-Day Trial
                                </div>
                                <div class="text-xs text-[#475569]">
                                    No card needed
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <Smartphone
                                class="h-5 w-5 shrink-0 text-[#059669]"
                            />
                            <div>
                                <div
                                    class="text-sm font-semibold text-[#0F172A]"
                                >
                                    bKash &amp; Nagad
                                </div>
                                <div class="text-xs text-[#475569]">
                                    Split &amp; Due
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <Printer class="h-5 w-5 shrink-0 text-[#059669]" />
                            <div>
                                <div
                                    class="text-sm font-semibold text-[#0F172A]"
                                >
                                    58 / 80mm
                                </div>
                                <div class="text-xs text-[#475569]">
                                    Thermal print
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side: Clean Floating Module Indicator over Background Image -->
                <div class="hidden justify-end lg:col-span-5 lg:flex">
                    <div
                        class="inline-flex items-center gap-2.5 rounded-full border border-[#E2E8F0] bg-white/95 px-4 py-2 text-sm font-medium text-[#0F172A] shadow-xs backdrop-blur-xs"
                    >
                        <component
                            :is="currentHeroModule.icon"
                            class="h-4 w-4 text-[#059669]"
                        />
                        <span>{{ currentHeroModule.badge }}</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Happy Clients: Smooth Dual-Direction Logo Marquee -->
        <section
            class="overflow-hidden border-t border-[#E2E8F0] bg-white py-14 sm:py-16"
        >
            <div class="mx-auto max-w-6xl px-4 text-center sm:px-6">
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
                <!-- Soft Edge Fades -->
                <div
                    aria-hidden="true"
                    class="pointer-events-none absolute inset-y-0 left-0 z-10 w-16 bg-linear-to-r from-white to-transparent sm:w-28"
                />
                <div
                    aria-hidden="true"
                    class="pointer-events-none absolute inset-y-0 right-0 z-10 w-16 bg-linear-to-l from-white to-transparent sm:w-28"
                />

                <!-- Row 1: Seamless Infinite Left Scroll -->
                <div class="marquee-group flex overflow-hidden">
                    <div
                        v-for="copyIndex in 2"
                        :key="`r1-track-${copyIndex}`"
                        class="marquee-track marquee-left flex shrink-0 items-center gap-4 pr-4"
                        :aria-hidden="copyIndex === 2 ? 'true' : undefined"
                    >
                        <ClientLogoCard
                            v-for="(brand, idx) in [
                                ...clientsRow1,
                                ...clientsRow1,
                            ]"
                            :key="`r1-${copyIndex}-${idx}-${brand}`"
                            :brand="brand"
                        />
                    </div>
                </div>

                <!-- Row 2: Seamless Infinite Right Scroll -->
                <div class="marquee-group flex overflow-hidden">
                    <div
                        v-for="copyIndex in 2"
                        :key="`r2-track-${copyIndex}`"
                        class="marquee-track marquee-right flex shrink-0 items-center gap-4 pr-4"
                        :aria-hidden="copyIndex === 2 ? 'true' : undefined"
                    >
                        <ClientLogoCard
                            v-for="(brand, idx) in [
                                ...clientsRow2,
                                ...clientsRow2,
                            ]"
                            :key="`r2-${copyIndex}-${idx}-${brand}`"
                            :brand="brand"
                        />
                    </div>
                </div>
            </div>
        </section>

        <!-- POS Solutions Grid (3-column staggered cards with custom icons) -->
        <section class="border-t border-[#E2E8F0] bg-[#F8FAFC] py-20 sm:py-24">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <h2
                    class="text-center text-2xl font-semibold tracking-tight text-[#0F172A] sm:text-3xl"
                >
                    {{ copy.solutionsHeading }}
                </h2>

                <div
                    class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 lg:items-start"
                >
                    <a
                        v-for="(item, idx) in solutions"
                        :key="item.title"
                        :href="item.href"
                        class="group flex flex-col items-center rounded-xl border border-[#E2E8F0] bg-white px-6 py-8 text-center transition-colors hover:border-[#059669]"
                        :class="{ 'lg:-mt-5': idx === 1 || idx === 4 }"
                    >
                        <SolutionCardIcon :type="item.type" />
                        <h3 class="mt-4 text-base font-semibold text-[#0F172A]">
                            {{ item.title }}
                        </h3>
                        <span
                            class="mt-2.5 inline-flex items-center gap-1.5 text-sm font-medium text-[#059669] group-hover:underline"
                        >
                            {{ copy.exploreMore }}
                            <ArrowRight class="h-3.5 w-3.5" />
                        </span>
                    </a>
                </div>
            </div>
        </section>

        <!-- Features: One-size name columns -->
        <section
            id="features"
            class="border-t border-[#E2E8F0] bg-[#F8FAFC] py-24 sm:py-28"
        >
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <h2
                    class="text-3xl font-medium tracking-tight text-[#0F172A] sm:text-4xl"
                >
                    {{ copy.featuresHeading }}
                </h2>

                <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <div
                        v-for="item in features"
                        :key="item.title"
                        class="rounded-xl border border-[#E2E8F0] bg-white p-6 transition-colors hover:border-[#059669]"
                    >
                        <div
                            class="flex h-11 w-11 items-center justify-center rounded-lg border border-[#E2E8F0] bg-[#ECFDF5] text-[#059669]"
                        >
                            <component :is="item.icon" class="h-5 w-5" />
                        </div>
                        <h3
                            class="mt-4 text-[17px] font-semibold text-[#0F172A]"
                        >
                            {{ item.title }}
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#475569]">
                            {{ item.desc }}
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Showcase: One row, three states (Live interactive POS + Due Ledger + 7-Day Sales) -->
        <section
            id="showcase"
            class="border-t border-[#E2E8F0] bg-white py-24 sm:py-28"
        >
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <div
                    class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end"
                >
                    <div class="max-w-xl">
                        <h2
                            class="text-3xl font-medium tracking-tight text-[#0F172A] sm:text-4xl"
                        >
                            {{ copy.showcaseHeading }}
                        </h2>
                        <p
                            class="mt-3 text-[17px] leading-[1.5] text-[#475569]"
                        >
                            {{ copy.showcaseSub }}
                        </p>
                    </div>

                    <div
                        class="inline-flex rounded-md border border-[#E2E8F0] bg-[#F8FAFC] p-1"
                    >
                        <button
                            type="button"
                            class="rounded px-3.5 py-1.5 text-sm font-medium transition-colors"
                            :class="
                                activeShowcaseTab === 'pos'
                                    ? 'bg-white text-[#0F172A]'
                                    : 'text-[#475569] hover:text-[#0F172A]'
                            "
                            @click="activeShowcaseTab = 'pos'"
                        >
                            POS Cart
                        </button>
                        <button
                            type="button"
                            class="rounded px-3.5 py-1.5 text-sm font-medium transition-colors"
                            :class="
                                activeShowcaseTab === 'due'
                                    ? 'bg-white text-[#0F172A]'
                                    : 'text-[#475569] hover:text-[#0F172A]'
                            "
                            @click="activeShowcaseTab = 'due'"
                        >
                            Due Ledger
                        </button>
                        <button
                            type="button"
                            class="rounded px-3.5 py-1.5 text-sm font-medium transition-colors"
                            :class="
                                activeShowcaseTab === 'sales'
                                    ? 'bg-white text-[#0F172A]'
                                    : 'text-[#475569] hover:text-[#0F172A]'
                            "
                            @click="activeShowcaseTab = 'sales'"
                        >
                            7-Day Sales
                        </button>
                    </div>
                </div>

                <!-- State 1: Interactive POS -->
                <div
                    v-if="activeShowcaseTab === 'pos'"
                    class="mt-10 grid overflow-hidden rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] lg:grid-cols-12"
                >
                    <div
                        class="border-b border-[#E2E8F0] bg-white p-6 lg:col-span-7 lg:border-r lg:border-b-0"
                    >
                        <div class="text-sm font-medium text-[#475569]">
                            Tap an item to add to cart
                        </div>
                        <div class="mt-4 grid gap-3 sm:grid-cols-2">
                            <button
                                v-for="item in demoCatalog"
                                :key="item.id"
                                type="button"
                                class="flex items-center justify-between gap-3 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] p-3 text-left transition-colors hover:border-[#059669] hover:bg-white"
                                @click="addDemoItem(item)"
                            >
                                <div class="flex min-w-0 items-center gap-3">
                                    <div
                                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-md border border-[#E2E8F0]"
                                        :style="{ backgroundColor: item.bg }"
                                    >
                                        <!-- Product Illustration -->
                                        <svg
                                            v-if="item.kind === 'rice'"
                                            viewBox="0 0 36 36"
                                            class="h-8 w-8"
                                            fill="none"
                                        >
                                            <rect
                                                x="8"
                                                y="8"
                                                width="20"
                                                height="22"
                                                rx="4"
                                                fill="#FFFFFF"
                                                stroke="#D97706"
                                                stroke-width="2"
                                            />
                                            <path
                                                d="M12 14H24M14 19H22"
                                                stroke="#D97706"
                                                stroke-width="2"
                                                stroke-linecap="round"
                                            />
                                            <circle
                                                cx="18"
                                                cy="24"
                                                r="2"
                                                fill="#059669"
                                            />
                                        </svg>
                                        <svg
                                            v-else-if="item.kind === 'oil'"
                                            viewBox="0 0 36 36"
                                            class="h-8 w-8"
                                            fill="none"
                                        >
                                            <rect
                                                x="14"
                                                y="5"
                                                width="8"
                                                height="4"
                                                rx="1"
                                                fill="#DC2626"
                                            />
                                            <path
                                                d="M12 11H24L26 29C26 30.1 25.1 31 24 31H12C10.9 31 10 30.1 10 29L12 11Z"
                                                fill="#FACC15"
                                                stroke="#CA8A04"
                                                stroke-width="2"
                                            />
                                            <rect
                                                x="13"
                                                y="17"
                                                width="10"
                                                height="7"
                                                rx="1.5"
                                                fill="#FFFFFF"
                                            />
                                        </svg>
                                        <svg
                                            v-else-if="item.kind === 'milk'"
                                            viewBox="0 0 36 36"
                                            class="h-8 w-8"
                                            fill="none"
                                        >
                                            <path
                                                d="M12 11L15 6H21L24 11V30H12V11Z"
                                                fill="#FFFFFF"
                                                stroke="#2563EB"
                                                stroke-width="2"
                                                stroke-linejoin="round"
                                            />
                                            <rect
                                                x="12"
                                                y="16"
                                                width="12"
                                                height="7"
                                                fill="#2563EB"
                                            />
                                        </svg>
                                        <svg
                                            v-else
                                            viewBox="0 0 36 36"
                                            class="h-8 w-8"
                                            fill="none"
                                        >
                                            <rect
                                                x="8"
                                                y="8"
                                                width="20"
                                                height="21"
                                                rx="3"
                                                fill="#059669"
                                            />
                                            <rect
                                                x="11"
                                                y="13"
                                                width="14"
                                                height="9"
                                                rx="1.5"
                                                fill="#FFFFFF"
                                            />
                                            <path
                                                d="M18 15C16.5 16.5 16.5 19 18 20C19.5 19 19.5 16.5 18 15Z"
                                                fill="#059669"
                                            />
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <div
                                            class="truncate text-sm font-medium text-[#0F172A]"
                                        >
                                            {{ item.name }}
                                        </div>
                                        <div class="text-xs text-[#64748B]">
                                            {{ item.sku }}
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="shrink-0 text-sm font-semibold text-[#059669] tabular-nums"
                                >
                                    ৳ {{ item.price }}
                                </div>
                            </button>
                        </div>
                    </div>

                    <div
                        class="flex flex-col justify-between bg-[#F8FAFC] p-6 lg:col-span-5"
                    >
                        <div>
                            <div
                                class="flex items-center justify-between border-b border-[#E2E8F0] pb-3 text-sm"
                            >
                                <span class="font-semibold text-[#0F172A]"
                                    >Active Receipt</span
                                >
                                <span class="text-[#64748B]">Walk-in</span>
                            </div>
                            <div class="mt-4 space-y-2.5">
                                <div
                                    v-for="row in demoCart"
                                    :key="row.id"
                                    class="flex items-center justify-between rounded-md border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm"
                                >
                                    <div class="min-w-0 flex-1 pr-2">
                                        <div
                                            class="truncate font-medium text-[#0F172A]"
                                        >
                                            {{ row.name }}
                                        </div>
                                        <div
                                            class="text-sm text-[#64748B] tabular-nums"
                                        >
                                            ৳ {{ row.price }} × {{ row.qty }}
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <button
                                            type="button"
                                            class="rounded border border-[#E2E8F0] p-1 text-[#475569] hover:bg-[#F1F5F9]"
                                            @click="updateDemoQty(row.id, -1)"
                                        >
                                            <Minus class="h-3.5 w-3.5" />
                                        </button>
                                        <span
                                            class="w-5 text-center text-sm font-medium tabular-nums"
                                        >
                                            {{ row.qty }}
                                        </span>
                                        <button
                                            type="button"
                                            class="rounded border border-[#E2E8F0] p-1 text-[#475569] hover:bg-[#F1F5F9]"
                                            @click="updateDemoQty(row.id, 1)"
                                        >
                                            <Plus class="h-3.5 w-3.5" />
                                        </button>
                                    </div>
                                </div>
                                <div
                                    v-if="demoCart.length === 0"
                                    class="py-8 text-center text-sm text-[#64748B]"
                                >
                                    Cart is empty. Tap any product on the left.
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 border-t border-[#E2E8F0] pt-4">
                            <div
                                class="flex items-center justify-between text-base"
                            >
                                <span class="text-[#475569]">Total</span>
                                <span
                                    class="text-xl font-semibold text-[#0F172A] tabular-nums"
                                >
                                    ৳
                                    {{
                                        demoSubtotal.toLocaleString('en-BD')
                                    }}.00
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- State 2: Due Ledger -->
                <div
                    v-else-if="activeShowcaseTab === 'due'"
                    class="mt-10 overflow-hidden rounded-lg border border-[#E2E8F0] bg-white"
                >
                    <div
                        class="flex items-center justify-between border-b border-[#E2E8F0] px-6 py-4"
                    >
                        <span class="text-base font-semibold text-[#0F172A]">
                            Customer Due (Baki) Ledger
                        </span>
                        <span
                            class="text-sm font-medium text-[#DC2626] tabular-nums"
                        >
                            Total Receivable: ৳ 6,850.00
                        </span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead
                                class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[#475569]"
                            >
                                <tr>
                                    <th class="px-6 py-3.5 font-medium">
                                        Customer
                                    </th>
                                    <th class="px-6 py-3.5 font-medium">
                                        Phone
                                    </th>
                                    <th
                                        class="px-6 py-3.5 text-right font-medium"
                                    >
                                        Total Purchased
                                    </th>
                                    <th
                                        class="px-6 py-3.5 text-right font-medium"
                                    >
                                        Due Balance
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#F1F5F9]">
                                <tr>
                                    <td class="px-6 py-4 font-medium">
                                        Rahman Enterprise
                                    </td>
                                    <td
                                        class="px-6 py-4 text-[#475569] tabular-nums"
                                    >
                                        +8801711-223344
                                    </td>
                                    <td
                                        class="px-6 py-4 text-right tabular-nums"
                                    >
                                        ৳ 28,400.00
                                    </td>
                                    <td
                                        class="px-6 py-4 text-right font-semibold text-[#DC2626] tabular-nums"
                                    >
                                        ৳ 4,250.00
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 font-medium">
                                        Karim General Store
                                    </td>
                                    <td
                                        class="px-6 py-4 text-[#475569] tabular-nums"
                                    >
                                        +8801819-556677
                                    </td>
                                    <td
                                        class="px-6 py-4 text-right tabular-nums"
                                    >
                                        ৳ 14,900.00
                                    </td>
                                    <td
                                        class="px-6 py-4 text-right font-semibold text-[#DC2626] tabular-nums"
                                    >
                                        ৳ 2,600.00
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 font-medium">
                                        Nadia Ahmed
                                    </td>
                                    <td
                                        class="px-6 py-4 text-[#475569] tabular-nums"
                                    >
                                        +8801912-889900
                                    </td>
                                    <td
                                        class="px-6 py-4 text-right tabular-nums"
                                    >
                                        ৳ 6,150.00
                                    </td>
                                    <td
                                        class="px-6 py-4 text-right font-medium text-[#059669] tabular-nums"
                                    >
                                        ৳ 0.00
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- State 3: 7-Day Sales -->
                <div
                    v-else
                    class="mt-10 rounded-lg border border-[#E2E8F0] bg-white p-6"
                >
                    <div
                        class="flex flex-wrap items-center justify-between gap-2 border-b border-[#F1F5F9] pb-4"
                    >
                        <div>
                            <div class="text-base font-semibold text-[#0F172A]">
                                Last 7 Days Branch Sales (৳)
                            </div>
                            <div class="text-sm text-[#64748B]">
                                Daily completed revenue across your active
                                branch
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm text-[#64748B]">
                                7-Day Total
                            </div>
                            <div
                                class="text-lg font-semibold text-[#059669] tabular-nums"
                            >
                                ৳ 1,48,200.00
                            </div>
                        </div>
                    </div>
                    <div class="mt-8 grid h-44 grid-cols-7 items-end gap-4">
                        <div
                            v-for="bar in [
                                { day: 'Sun', h: '52%', amt: '18.2k' },
                                { day: 'Mon', h: '64%', amt: '22.4k' },
                                { day: 'Tue', h: '48%', amt: '16.8k' },
                                { day: 'Wed', h: '76%', amt: '26.5k' },
                                { day: 'Thu', h: '88%', amt: '30.8k' },
                                { day: 'Fri', h: '94%', amt: '32.9k' },
                                { day: 'Sat', h: '60%', amt: '20.6k' },
                            ]"
                            :key="bar.day"
                            class="flex h-full flex-col items-center justify-end gap-2"
                        >
                            <span class="text-sm text-[#64748B] tabular-nums">
                                {{ bar.amt }}
                            </span>
                            <div
                                class="w-full max-w-12 rounded-t bg-[#059669]"
                                :style="{ height: bar.h }"
                            />
                            <span class="text-sm text-[#475569]">{{
                                bar.day
                            }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- About BikriPOS: Upgraded Editorial Story + Company Metrics & Visual -->
        <section
            id="about"
            class="border-t border-[#E2E8F0] bg-[#F8FAFC] py-20 sm:py-24"
        >
            <div
                class="mx-auto grid max-w-6xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-12"
            >
                <div class="lg:col-span-6">
                    <div
                        class="overflow-hidden rounded-xl border border-[#E2E8F0] bg-white"
                    >
                        <img
                            src="/images/hero-shop.jpg"
                            alt="Bangladeshi retail counter running BikriPOS"
                            class="aspect-4/3 w-full object-cover"
                        />
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <h2
                        class="text-3xl font-semibold tracking-tight text-[#0F172A] sm:text-4xl"
                    >
                        {{ copy.aboutHeading }}
                    </h2>
                    <div
                        class="mt-5 space-y-4 text-base leading-[1.65] text-[#475569] sm:text-[17px]"
                    >
                        <p class="text-[#0F172A]">{{ copy.aboutP1 }}</p>
                        <p>{{ copy.aboutP2 }}</p>
                    </div>

                    <div class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-4">
                        <div
                            class="rounded-lg border border-[#E2E8F0] bg-white p-3.5"
                        >
                            <div
                                class="text-lg font-semibold text-[#059669] tabular-nums"
                            >
                                64
                            </div>
                            <div class="mt-0.5 text-xs text-[#64748B]">
                                Districts Ready
                            </div>
                        </div>
                        <div
                            class="rounded-lg border border-[#E2E8F0] bg-white p-3.5"
                        >
                            <div
                                class="text-lg font-semibold text-[#0F172A] tabular-nums"
                            >
                                99.9%
                            </div>
                            <div class="mt-0.5 text-xs text-[#64748B]">
                                Cloud Uptime
                            </div>
                        </div>
                        <div
                            class="rounded-lg border border-[#E2E8F0] bg-white p-3.5"
                        >
                            <div class="text-lg font-semibold text-[#0F172A]">
                                bKash
                            </div>
                            <div class="mt-0.5 text-xs text-[#64748B]">
                                Nagad &amp; Rocket
                            </div>
                        </div>
                        <div
                            class="rounded-lg border border-[#E2E8F0] bg-white p-3.5"
                        >
                            <div class="text-lg font-semibold text-[#0F172A]">
                                EN / বাংলা
                            </div>
                            <div class="mt-0.5 text-xs text-[#64748B]">
                                Bilingual UI
                            </div>
                        </div>
                    </div>

                    <div
                        class="mt-6 flex flex-wrap items-center gap-6 border-t border-[#E2E8F0] pt-5 text-sm text-[#475569]"
                    >
                        <span
                            ><strong class="font-medium text-[#0F172A]"
                                >Office:</strong
                            >
                            Banani, Dhaka 1213</span
                        >
                        <span
                            ><strong class="font-medium text-[#0F172A]"
                                >Support:</strong
                            >
                            Sat–Thu, 9 AM – 10 PM</span
                        >
                    </div>
                </div>
            </div>
        </section>

        <!-- Pricing: Upgraded Itemised Plans with Savings & Clear Comparison -->
        <section
            id="pricing"
            class="border-t border-[#E2E8F0] bg-white py-20 sm:py-24"
        >
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <div
                    class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end"
                >
                    <div class="max-w-xl">
                        <h2
                            class="text-3xl font-semibold tracking-tight text-[#0F172A] sm:text-4xl"
                        >
                            {{ copy.pricingHeading }}
                        </h2>
                        <p
                            class="mt-3 text-base leading-[1.6] text-[#475569] sm:text-[17px]"
                        >
                            {{ copy.pricingSub }}
                        </p>
                    </div>

                    <div
                        class="inline-flex items-center gap-1 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] p-1"
                    >
                        <button
                            type="button"
                            class="rounded-md px-4 py-2 text-sm font-medium transition-colors"
                            :class="
                                billingCycle === 'monthly'
                                    ? 'bg-white text-[#0F172A] shadow-2xs'
                                    : 'text-[#475569] hover:text-[#0F172A]'
                            "
                            @click="billingCycle = 'monthly'"
                        >
                            {{ copy.monthly }}
                        </button>
                        <button
                            type="button"
                            class="inline-flex items-center gap-2 rounded-md px-4 py-2 text-sm font-medium transition-colors"
                            :class="
                                billingCycle === 'yearly'
                                    ? 'bg-white text-[#0F172A] shadow-2xs'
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

                <div class="mt-12 grid gap-6 lg:grid-cols-3">
                    <div
                        v-for="(plan, index) in plans"
                        :key="plan.id"
                        class="relative flex flex-col justify-between overflow-hidden rounded-xl border bg-white p-7 transition-colors"
                        :class="
                            index === 1
                                ? 'border-[#059669] ring-1 ring-[#059669]'
                                : 'border-[#E2E8F0] hover:border-[#CBD5E1]'
                        "
                    >
                        <div
                            v-if="index === 1"
                            class="absolute inset-x-0 top-0 h-1 bg-[#059669]"
                        />

                        <div>
                            <div class="flex items-center justify-between">
                                <h3
                                    class="text-xl font-semibold text-[#0F172A]"
                                >
                                    {{ plan.name }}
                                </h3>
                                <span
                                    v-if="index === 1"
                                    class="rounded-full bg-[#ECFDF5] px-3 py-1 text-xs font-semibold text-[#059669]"
                                >
                                    Most Popular
                                </span>
                            </div>

                            <div class="mt-5 flex items-baseline gap-1.5">
                                <span
                                    class="text-4xl font-semibold tracking-tight text-[#0F172A] tabular-nums"
                                >
                                    {{ formatPrice(planPrice(plan)) }}
                                </span>
                                <span class="text-sm text-[#64748B]">
                                    {{
                                        billingCycle === 'yearly'
                                            ? copy.perYear
                                            : copy.perMonth
                                    }}
                                </span>
                            </div>
                            <p
                                v-if="billingCycle === 'yearly'"
                                class="mt-1 text-xs font-medium text-[#059669] tabular-nums"
                            >
                                Equivalent to
                                {{
                                    formatPrice(
                                        Math.round(plan.price_yearly / 12),
                                    )
                                }}
                                / month
                            </p>

                            <dl
                                class="mt-6 space-y-3 border-t border-dashed border-[#E2E8F0] pt-5 text-sm"
                            >
                                <div class="flex items-center justify-between">
                                    <dt class="text-[#475569]">
                                        {{ copy.branches }}
                                    </dt>
                                    <dd
                                        class="font-semibold text-[#0F172A] tabular-nums"
                                    >
                                        {{ plan.max_branches }}
                                    </dd>
                                </div>
                                <div class="flex items-center justify-between">
                                    <dt class="text-[#475569]">
                                        {{ copy.staff }}
                                    </dt>
                                    <dd
                                        class="font-semibold text-[#0F172A] tabular-nums"
                                    >
                                        {{ plan.max_users }}
                                    </dd>
                                </div>
                                <div class="flex items-center justify-between">
                                    <dt class="text-[#475569]">
                                        {{ copy.products }}
                                    </dt>
                                    <dd
                                        class="font-semibold text-[#0F172A] tabular-nums"
                                    >
                                        {{
                                            Number(
                                                plan.max_products,
                                            ).toLocaleString('en-BD')
                                        }}
                                    </dd>
                                </div>
                                <div class="flex items-center justify-between">
                                    <dt class="text-[#475569]">
                                        POS, Due Ledger &amp; Reports
                                    </dt>
                                    <dd
                                        class="inline-flex items-center gap-1 font-medium text-[#059669]"
                                    >
                                        <Check class="h-4 w-4" />
                                        Included
                                    </dd>
                                </div>
                                <div class="flex items-center justify-between">
                                    <dt class="text-[#475569]">Free Trial</dt>
                                    <dd
                                        class="inline-flex items-center gap-1 font-medium text-[#059669]"
                                    >
                                        <Check class="h-4 w-4" />
                                        7 Days Free
                                    </dd>
                                </div>
                            </dl>
                        </div>

                        <div class="mt-8">
                            <Link
                                :href="
                                    isLoggedIn
                                        ? '/billing'
                                        : `/register?plan=${plan.id}`
                                "
                                class="flex w-full items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-medium transition-colors"
                                :class="
                                    index === 1
                                        ? 'bg-[#059669] text-white hover:bg-[#047857]'
                                        : 'border border-[#E2E8F0] bg-[#F8FAFC] text-[#0F172A] hover:bg-[#F1F5F9]'
                                "
                            >
                                {{
                                    isLoggedIn
                                        ? copy.manageBilling
                                        : copy.choosePlan
                                }}
                                <ArrowRight class="h-4 w-4" />
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ: Question index, one answer -->
        <section
            id="faq"
            class="border-t border-[#E2E8F0] bg-[#F8FAFC] py-24 sm:py-28"
        >
            <div
                class="mx-auto grid max-w-6xl gap-12 px-4 sm:px-6 lg:grid-cols-12"
            >
                <div class="lg:col-span-5">
                    <h2
                        class="text-3xl font-medium tracking-tight text-[#0F172A]"
                    >
                        {{ copy.faqHeading }}
                    </h2>
                    <ul class="mt-8 space-y-2">
                        <li v-for="(item, idx) in faqs" :key="item.q">
                            <button
                                type="button"
                                class="w-full rounded-md px-3.5 py-2.5 text-left text-sm font-medium transition-colors"
                                :class="
                                    openFaqIndex === idx
                                        ? 'bg-white text-[#0F172A] ring-1 ring-[#E2E8F0]'
                                        : 'text-[#475569] hover:text-[#0F172A]'
                                "
                                @click="openFaqIndex = idx"
                            >
                                {{ item.q }}
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="flex items-center lg:col-span-7">
                    <div
                        class="w-full rounded-lg border border-[#E2E8F0] bg-white p-8"
                    >
                        <h3 class="text-lg font-semibold text-[#0F172A]">
                            {{ faqs[openFaqIndex]?.q }}
                        </h3>
                        <p
                            class="mt-4 text-[17px] leading-[1.6] text-[#475569]"
                        >
                            {{ faqs[openFaqIndex]?.a }}
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Detailed Footer with Larger Cover Logo -->
        <footer class="border-t border-[#E2E8F0] bg-[#F8FAFC] text-[#0F172A]">
            <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 lg:py-16">
                <div
                    class="grid gap-10 border-b border-[#E2E8F0] pb-12 sm:grid-cols-2 lg:grid-cols-12"
                >
                    <!-- Brand & Company Details -->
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
                            Multi-Branch Inventory, and Cash Register software
                            built for Bangladeshi retail shops and super shops.
                        </p>
                        <div class="mt-5 space-y-1.5 text-sm text-[#475569]">
                            <div>
                                <span class="font-medium text-[#0F172A]"
                                    >Office:</span
                                >
                                House 18, Road 11, Banani, Dhaka 1213,
                                Bangladesh
                            </div>
                            <div>
                                <span class="font-medium text-[#0F172A]"
                                    >Support Hours:</span
                                >
                                Saturday – Thursday, 9:00 AM – 10:00 PM BST
                            </div>
                        </div>
                    </div>

                    <!-- Product -->
                    <div class="lg:col-span-2">
                        <h3 class="text-sm font-semibold text-[#0F172A]">
                            Product
                        </h3>
                        <ul class="mt-4 space-y-2.5 text-sm text-[#475569]">
                            <li>
                                <a
                                    href="#features"
                                    class="hover:text-[#059669]"
                                    >{{ copy.navFeatures }}</a
                                >
                            </li>
                            <li>
                                <a
                                    href="#showcase"
                                    class="hover:text-[#059669]"
                                    >{{ copy.navShowcase }}</a
                                >
                            </li>
                            <li>
                                <a href="#about" class="hover:text-[#059669]">{{
                                    copy.navAbout
                                }}</a>
                            </li>
                            <li>
                                <a
                                    href="#pricing"
                                    class="hover:text-[#059669]"
                                    >{{ copy.navPricing }}</a
                                >
                            </li>
                            <li>
                                <a href="#faq" class="hover:text-[#059669]">{{
                                    copy.navFaq
                                }}</a>
                            </li>
                        </ul>
                    </div>

                    <!-- Account & Support -->
                    <div class="lg:col-span-3">
                        <h3 class="text-sm font-semibold text-[#0F172A]">
                            Account &amp; Support
                        </h3>
                        <ul class="mt-4 space-y-2.5 text-sm text-[#475569]">
                            <li v-if="isLoggedIn">
                                <Link
                                    :href="
                                        isSuperAdmin ? '/admin' : dashboard()
                                    "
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

                    <!-- Gateways & Hardware -->
                    <div class="lg:col-span-2">
                        <h3 class="text-sm font-semibold text-[#0F172A]">
                            Ready For
                        </h3>
                        <ul class="mt-4 space-y-2.5 text-sm text-[#475569]">
                            <li>bKash, Nagad &amp; Rocket</li>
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
                        >© {{ new Date().getFullYear() }} BikriPOS Technologies.
                        All rights reserved.</span
                    >
                    <span
                        >Multi-Tenant Cloud POS · Built in Dhaka,
                        Bangladesh</span
                    >
                </div>
            </div>
        </footer>
    </div>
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

.hero-fade-enter-active,
.hero-fade-leave-active {
    transition: opacity 0.7s ease;
}

.hero-fade-enter-from,
.hero-fade-leave-to {
    opacity: 0;
}
</style>
