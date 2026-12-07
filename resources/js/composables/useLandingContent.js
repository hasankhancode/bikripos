import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import {
    BarChart3,
    Package,
    Pill,
    ShieldCheck,
    Shirt,
    ShoppingBag,
    ShoppingCart,
    Smartphone,
    Store,
    Wallet,
} from '@lucide/vue';
import { useI18n } from '@/composables/useI18n';

/**
 * Shared copy, data and auth helpers for the public landing page.
 * Keeps every section component free of duplicated translation blocks.
 */
export function useLandingContent() {
    const page = usePage();
    const { locale, setLocale } = useI18n();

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
                  heroTitleLine1: 'দোকানের বিক্রি, বাকি ও স্টক',
                  heroTitleLine2: 'সব এক স্ক্রিনে।',
                  heroSubtitle:
                      'বাংলাদেশের সুপারশপ, মুদি দোকান ও রিটেইল কাউন্টারের জন্য তৈরি ক্লাউড POS। ৭ দিনের ফ্রি ট্রায়াল দিয়ে আজই শুরু করুন।',
                  startTrial: '৭ দিনের ফ্রি ট্রায়াল শুরু করুন',
                  viewPricing: 'প্রাইসিং দেখুন',
                  clientsHeading: 'এই দোকানগুলো BikriPOS চালায়',
                  clientsSub:
                      'সারা দেশের খুচরা দোকান, সুপারশপ ও ফার্মেসিগুলো প্রতিদিন BikriPOS ব্যবহার করছে।',
                  solutionsHeading: 'ফার্মেসি থেকে সুপারশপ — সব কাউন্টারের জন্য',
                  solutionsSub:
                      'আপনার দোকানের ধরন অনুযায়ী সাজানো বিলিং, স্টক ও বাকি হিসাব।',
                  featuresHeading: 'কাউন্টারে যা যা পাচ্ছেন',
                  featuresSub:
                      'বারকোড বিলিং, বাকি আদায় ও দিনশেষের ক্যাশ মেলানোর বাস্তব টুলস।',
                  showcaseHeading: 'সফটওয়্যারটি যাচাই করুন',
                  showcaseSub:
                      'নিচের তিনটি অবস্থা থেকে POS কার্ট, বাকি লেজার অথবা ৭ দিনের বিক্রির হিসাব দেখুন।',
                  aboutHeading: 'BikriPOS সম্পর্কে',
                  aboutP1:
                      'BikriPOS তৈরি হয়েছে ঢাকার স্থানীয় মুদি দোকান, সুপারশপ ও ফার্মেসির দৈনন্দিন কাউন্টার হিসাব সহজ করার জন্য।',
                  aboutP2:
                      'স্টক গুনে মিলিয়ে নেওয়া যায়, বাকির হিসাব স্পষ্ট থাকে, আর ক্যাশ রেজিস্টার ঠিকঠাক বন্ধ হয়।',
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
                  choosePlan: '৭ দিন ফ্রি ট্রায়াল শুরু করুন',
                  manageBilling: 'প্ল্যান আপগ্রেড করুন',
                  pricingTrust:
                      'কোনো কার্ড লাগবে না · যেকোনো সময় বাতিল · পেমেন্ট মাধ্যম:',
                  faqHeading: 'শুরুর আগে যা জানা দরকার',
                  faqSub: 'দোকানদাররা সাধারণত যে প্রশ্নগুলো করেন।',
                  faqMoreTitle: 'আরও প্রশ্ন আছে?',
                  faqMoreSub: 'আমাদের টিমের সাথে সরাসরি কথা বলুন অথবা লাইভ ডেমো দেখুন।',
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
                  heroTitleLine1: 'POS, stock & customer due',
                  heroTitleLine2: 'built for Bangladesh.',
                  heroSubtitle:
                      'Run barcode billing, track customer Baki, and close daily cash registers without spreadsheets.',
                  startTrial: 'Start 7-Day Free Trial',
                  viewPricing: 'View Pricing',
                  clientsHeading: 'Shops running on BikriPOS',
                  clientsSub:
                      'Trusted by neighborhood super shops, pharmacies, and retail counters across Bangladesh.',
                  solutionsHeading:
                      'From Pharmacy to Super Shop — built for your counter',
                  solutionsSub:
                      'Tailored billing, stock units, and Due workflows for every retail format.',
                  featuresHeading: 'What your counter gets',
                  featuresSub:
                      'Barcode billing, customer Baki recovery, and shift closing in one place.',
                  showcaseHeading: 'One counter, three daily views',
                  showcaseSub:
                      'Test the interactive POS cart below, or switch to the Due ledger and 7-day sales view.',
                  aboutHeading: 'About BikriPOS',
                  aboutP1:
                      'BikriPOS is built in Dhaka for neighborhood grocery stores, super shops, and pharmacies across Bangladesh.',
                  aboutP2:
                      'Stock counts stay matched, customer Baki (Due) stays clear, and daily cash registers close cleanly.',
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
                  manageBilling: 'Upgrade Plan',
                  pricingTrust: 'No card required · Cancel anytime · Pay via',
                  faqHeading: 'What shopkeepers ask before starting',
                  faqSub: 'Straight answers on trials, printers, offline use, and data.',
                  faqMoreTitle: 'Still have questions?',
                  faqMoreSub:
                      'Chat directly with our Dhaka team or explore the live counter preview.',
              },
    );

    const solutions = computed(() =>
        locale.value === 'bn'
            ? [
                  {
                      icon: Pill,
                      title: 'ফার্মেসি ও মেডিসিন শপ',
                      desc: 'দ্রুত SKU সার্চ, পিস/পাতা ইউনিট এবং সাপ্লায়ার বাকি হিসাব।',
                      cta: 'ফার্মেসি POS দেখুন',
                      href: '#showcase',
                  },
                  {
                      icon: ShoppingCart,
                      title: 'সুপারশপ ও মার্ট',
                      desc: 'মাল্টি-ক্যাশিয়ার শিফট, বারকোড বিলিং ও দৈনিক ক্যাশ ক্লোজিং।',
                      cta: 'সুপারশপ POS দেখুন',
                      href: '#showcase',
                  },
                  {
                      icon: Store,
                      title: 'মুদি ও জেনারেল স্টোর',
                      desc: 'খুচরা/প্যাকেট পণ্যের দ্রুত বিল এবং নিয়মিত কাস্টমার বাকি আদায়।',
                      cta: 'মুদি দোকান POS দেখুন',
                      href: '#showcase',
                  },
                  {
                      icon: ShoppingBag,
                      title: 'মিনি-মার্ট ও ডিপার্টমেন্টাল',
                      desc: 'ক্যাটাগরি অনুযায়ী পণ্য, লো-স্টক অ্যালার্ট ও থার্মাল রিসিট।',
                      cta: 'মিনি-মার্ট POS দেখুন',
                      href: '#showcase',
                  },
                  {
                      icon: Shirt,
                      title: 'ফ্যাশন ও অ্যাপারেল স্টোর',
                      desc: 'সাইজ/কালার ভ্যারিয়েন্ট, ক্রয়মূল্য ও লাভের মার্জিন রিপোর্ট।',
                      cta: 'ফ্যাশন POS দেখুন',
                      href: '#showcase',
                  },
                  {
                      icon: Smartphone,
                      title: 'ইলেকট্রনিক্স ও মোবাইল',
                      desc: 'মডেল/ভ্যারিয়েন্ট SKU, নোট ও Cash/bKash স্প্লিট পেমেন্ট।',
                      cta: 'ইলেকট্রনিক্স POS দেখুন',
                      href: '#showcase',
                  },
              ]
            : [
                  {
                      icon: Pill,
                      title: 'Pharmacy & Drug Store',
                      desc: 'Instant SKU lookup, strip/piece units, and supplier payables.',
                      cta: 'See Pharmacy POS',
                      href: '#showcase',
                  },
                  {
                      icon: ShoppingCart,
                      title: 'Super Shop & Mart',
                      desc: 'Multi-cashier shifts, barcode checkout, and shift closing.',
                      cta: 'See Super Shop POS',
                      href: '#showcase',
                  },
                  {
                      icon: Store,
                      title: 'Grocery & Kirana',
                      desc: 'Quick daily item billing and customer Due (Baki) collection.',
                      cta: 'See Grocery POS',
                      href: '#showcase',
                  },
                  {
                      icon: ShoppingBag,
                      title: 'Mini-Mart & Departmental',
                      desc: 'Organized categories, low-stock alerts, and 58/80mm receipts.',
                      cta: 'See Mini-Mart POS',
                      href: '#showcase',
                  },
                  {
                      icon: Shirt,
                      title: 'Apparel & Fashion',
                      desc: 'Size and color variants with cost price and margin tracking.',
                      cta: 'See Apparel POS',
                      href: '#showcase',
                  },
                  {
                      icon: Smartphone,
                      title: 'Electronics & Mobile',
                      desc: 'Model-wise SKUs, invoice notes, and split Cash/bKash billing.',
                      cta: 'See Electronics POS',
                      href: '#showcase',
                  },
              ],
    );

    const features = computed(() =>
        locale.value === 'bn'
            ? [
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
                      title: 'লাভ-ক্ষতি ও CSV রিপোর্ট',
                      desc: 'Cash, bKash, Nagad, Rocket-এর আলাদা হিসাব ও এক্সপোর্ট।',
                  },
                  {
                      icon: ShieldCheck,
                      title: 'স্টাফ রোল ও 2FA সিকিউরিটি',
                      desc: 'Owner, Manager, Cashier ও Accountant পারমিশন ও 2FA।',
                  },
              ]
            : [
                  {
                      icon: Package,
                      title: 'Multi-Branch Inventory',
                      desc: 'Variants, low-stock alerts, supplier purchases, and branch-scoped stock.',
                  },
                  {
                      icon: Wallet,
                      title: 'Cash Register & Shifts',
                      desc: 'Opening float and expected vs. counted cash reconciliation at closing.',
                  },
                  {
                      icon: BarChart3,
                      title: 'P&L & CSV Reports',
                      desc: 'Daily net profit, Cash/bKash/Nagad breakdown, and CSV export.',
                  },
                  {
                      icon: ShieldCheck,
                      title: 'Role Permissions & 2FA',
                      desc: 'Owner, Manager, Cashier & Accountant roles with audit logs and 2FA.',
                  },
              ],
    );

    const faqs = computed(() =>
        locale.value === 'bn'
            ? [
                  {
                      q: '৭ দিনের ট্রায়াল শেষে প্ল্যান না নিলে ডাটা কী হবে?',
                      a: 'ট্রায়াল শেষে আপনার সব ডাটা নিরাপদ থাকবে। কোনো কিছুই মুছে যাবে না—চালিয়ে যেতে bKash বা Nagad-এ প্ল্যানের টাকা দিলেই আবার বিক্রি শুরু করতে পারবেন।',
                      linkText: 'প্রাইসিং দেখুন',
                      linkHref: '#pricing',
                  },
                  {
                      q: 'ইন্টারনেট না থাকলে কি বিক্রি করা যাবে?',
                      a: 'BikriPOS ক্লাউড-ভিত্তিক সিস্টেম, তাই মোবাইল ডেটা (4G) বা দোকানের Wi-Fi—যেকোনো সাধারণ কানেকশনেই ফোন, ট্যাবলেট বা পিসি থেকে দ্রুত চলে।',
                  },
                  {
                      q: 'আমার পুরনো ডাটা (এক্সেল/খাতা) কীভাবে আনব?',
                      a: 'নতুন শপ খোলার পর প্রোডাক্ট লিস্ট সহজেই যোগ করা যায়। বড় তালিকা থাকলে আমাদের WhatsApp সাপোর্টে পাঠালে আমরা অনবোর্ডিংয়ে সাহায্য করি।',
                      linkText: 'WhatsApp-এ জিজ্ঞেস করুন',
                      linkHref: 'https://wa.me/8801700000000',
                  },
                  {
                      q: 'কোন প্রিন্টার ও বারকোড স্ক্যানার চলবে?',
                      a: 'যেকোনো স্ট্যান্ডার্ড 58mm বা 80mm থার্মাল রিসিট প্রিন্টার এবং প্লাগ-অ্যান্ড-প্লে USB বা Bluetooth বারকোড স্ক্যানার সরাসরি ব্রাউজার থেকেই কাজ করে।',
                  },
                  {
                      q: 'VAT ও ইনভয়েস কি নিয়ম মেনে তৈরি হয়?',
                      a: 'হ্যাঁ, শপ সেটিংস থেকে আপনার দোকানের VAT/Tax হার সেট করলে প্রতিটি রিসিটে স্বয়ংক্রিয়ভাবে ইনভয়েস নম্বরসহ হিসাব প্রিন্ট হয়।',
                  },
                  {
                      q: 'বাংলা এবং ইংরেজি দুই ভাষাতেই কি ব্যবহার করা যাবে?',
                      a: 'হ্যাঁ, ক্যাশিয়ার বাংলায় বিল করবেন আর আপনি ইংরেজিতে রিপোর্ট দেখবেন—উপরের টগল থেকে এক ক্লিকেই ভাষা বদলানো যায়।',
                  },
                  {
                      q: 'সাপোর্ট কীভাবে পাব (ফোন/WhatsApp)?',
                      a: 'শনি থেকে বৃহস্পতিবার সকাল ৯টা থেকে রাত ১০টা পর্যন্ত সরাসরি ফোন ও WhatsApp-এ আমাদের ঢাকা টিমের সাপোর্ট পাবেন।',
                      linkText: 'WhatsApp-এ কথা বলুন',
                      linkHref: 'https://wa.me/8801700000000',
                  },
                  {
                      q: 'আমার দোকানের ডাটা কি অন্য দোকান থেকে আলাদা ও সুরক্ষিত?',
                      a: 'অবশ্যই। প্রতিটি দোকানের বিক্রি, বাকি ও স্টক সম্পূর্ণ আলাদা ও এনক্রিপ্টেড থাকে, সাথে স্টাফদের জন্য আলাদা রোল ও 2FA সুবিধা রয়েছে।',
                  },
              ]
            : [
                  {
                      q: 'What happens to my data if I do not subscribe right after the 7-day trial?',
                      a: 'All your products, sales, and Due records stay completely safe. Whenever you are ready to continue, submit payment via bKash or Nagad to resume selling immediately.',
                      linkText: 'View Pricing',
                      linkHref: '#pricing',
                  },
                  {
                      q: 'Can I sell if my shop internet is slow or drops?',
                      a: 'BikriPOS is a lightweight cloud POS that runs smoothly over standard 4G mobile data or shop Wi-Fi from any phone, tablet, or desktop browser.',
                  },
                  {
                      q: 'How do I bring my existing stock from Excel or paper khata?',
                      a: 'You can add products quickly from the catalog or share your Excel/khata list with our Dhaka onboarding team on WhatsApp for guided setup.',
                      linkText: 'Ask on WhatsApp',
                      linkHref: 'https://wa.me/8801700000000',
                  },
                  {
                      q: 'Which thermal printers and barcode scanners are supported?',
                      a: 'Any standard 58mm or 80mm thermal receipt printer and any plug-and-play USB or Bluetooth barcode scanner works right out of the box.',
                  },
                  {
                      q: 'Does it support VAT and proper customer invoices?',
                      a: 'Yes. Set your shop VAT rate in Shop Settings and every sale generates a sequential invoice number and itemized thermal receipt.',
                  },
                  {
                      q: 'Can staff use Bangla while I view reports in English?',
                      a: 'Yes. Every user can switch between English and Bangla anytime from the top bar without affecting receipts or stored records.',
                  },
                  {
                      q: 'How do I get support if something stops at the counter?',
                      a: 'Reach our Dhaka-based support team via phone or WhatsApp Saturday to Thursday, 9:00 AM – 10:00 PM BST.',
                      linkText: 'Talk on WhatsApp',
                      linkHref: 'https://wa.me/8801700000000',
                  },
                  {
                      q: 'Is my shop data isolated from other businesses?',
                      a: 'Yes. Every record is strictly scoped by tenant and branch across database, middleware, and policy layers, with encrypted sessions and optional 2FA.',
                  },
              ],
    );

    const formatPrice = (value) => {
        const num = Number(value || 0);
        return `৳${num.toLocaleString('en-BD', { maximumFractionDigits: 0 })}`;
    };

    const planDisplayName = (plan) => {
        if (plan.slug === 'enterprise') {
            return locale.value === 'bn' ? 'বিজনেস' : 'Business';
        }
        return plan.name;
    };

    const planSubtitle = (index) => {
        if (locale.value === 'bn') {
            return (
                ['একটা দোকান, নতুন শুরু', '২-৩ শাখা ও বাড়তি টিম', 'চেইন শপ ও বড় স্টোর'][
                    index
                ] || 'রিটেইল স্টোর'
            );
        }
        return (
            [
                'Single shop, just starting out',
                '2–3 branches, growing team',
                'Multi-branch chain shops',
            ][index] || 'Retail store'
        );
    };

    const planExtras = (index) => {
        if (locale.value === 'bn') {
            if (index === 0) {
                return ['বারকোড POS ও বাকি লেজার', '৫৮/৮০mm থার্মাল রিসিট'];
            }
            if (index === 1) {
                return ['মাল্টি-ব্রাঞ্চ স্টক ট্রান্সফার', 'P&L রিপোর্ট ও CSV এক্সপোর্ট'];
            }
            return ['অডিট লগ ও 2FA সিকিউরিটি', 'প্রায়োরিটি WhatsApp সাপোর্ট'];
        }
        if (index === 0) {
            return ['Barcode POS & Due Ledger', '58/80mm Thermal Receipt'];
        }
        if (index === 1) {
            return ['Multi-branch Stock Transfer', 'P&L Reports & CSV Export'];
        }
        return ['Audit Logs & 2FA Security', 'Priority WhatsApp Support'];
    };

    return {
        locale,
        setLocale,
        isLoggedIn,
        isSuperAdmin,
        copy,
        solutions,
        features,
        faqs,
        formatPrice,
        planDisplayName,
        planSubtitle,
        planExtras,
    };
}
