<script setup>
import { BookOpenCheck, Printer } from '@lucide/vue';
import { useLandingContent } from '@/composables/useLandingContent';

const { copy, features, locale } = useLandingContent();
</script>

<template>
    <section
        id="features"
        class="border-t border-[#E7E2D6] bg-[#F8F6F1] py-14 sm:py-16"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="max-w-2xl">
                <h2
                    class="text-2xl font-semibold tracking-tight text-[#0F172A] sm:text-3xl"
                >
                    {{ copy.featuresHeading }}
                </h2>
                <p class="mt-2 text-base text-[#475569]">
                    {{ copy.featuresSub }}
                </p>
            </div>

            <div class="mt-10 grid gap-6 lg:grid-cols-2">
                <div
                    class="flex flex-col justify-between overflow-hidden rounded-[12px] border border-[#E7E2D6] bg-white"
                >
                    <div class="p-6">
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-[10px] border border-[#E7E2D6] bg-[#F8F6F1] text-[#059669]"
                        >
                            <Printer class="h-6 w-6 stroke-[1.75]" />
                        </div>
                        <h3 class="mt-4 text-lg font-semibold text-[#0F172A]">
                            {{
                                locale === 'bn'
                                    ? 'বারকোড স্ক্যান, ২ সেকেন্ডে রিসিট'
                                    : 'Barcode Scan, Receipt in 2 Seconds'
                            }}
                        </h3>
                        <p
                            class="mt-1.5 text-sm leading-relaxed text-[#475569]"
                        >
                            {{
                                locale === 'bn'
                                    ? 'পণ্য স্ক্যান করুন, ডিসকাউন্ট ও Cash/bKash ভাগ করে নিন এবং সাথে সাথে 58mm বা 80mm রিসিট প্রিন্ট করুন।'
                                    : 'Scan any SKU, apply item discounts, split Cash/bKash payments, and print 58mm or 80mm thermal receipts.'
                            }}
                        </p>
                    </div>
                    <div
                        class="border-t border-[#E7E2D6] bg-[#F8F6F1] px-4 pt-4"
                    >
                        <img
                            src="/images/pos-terminal-crop.jpg"
                            alt="BikriPOS barcode billing and cart screen"
                            class="h-44 w-full rounded-t-[8px] border border-b-0 border-[#E2E8F0] object-cover object-top"
                        />
                    </div>
                </div>

                <div
                    class="flex flex-col justify-between overflow-hidden rounded-[12px] border border-[#E7E2D6] bg-white"
                >
                    <div class="p-6">
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-[10px] border border-[#E7E2D6] bg-[#F8F6F1] text-[#059669]"
                        >
                            <BookOpenCheck class="h-6 w-6 stroke-[1.75]" />
                        </div>
                        <h3 class="mt-4 text-lg font-semibold text-[#0F172A]">
                            {{
                                locale === 'bn'
                                    ? 'কাস্টমার বাকি (Due) লেজার ও আদায়'
                                    : 'Customer Due (Baki) Ledger & Collection'
                            }}
                        </h3>
                        <p
                            class="mt-1.5 text-sm leading-relaxed text-[#475569]"
                        >
                            {{
                                locale === 'bn'
                                    ? 'প্রতিটি কাস্টমারের মোট ক্রয় ও বকেয়া ব্যালেন্স দেখুন এবং আংশিক বা পূর্ণ টাকা এক ক্লিকে জমা করুন।'
                                    : 'Track every customer balance with phone lookup and collect partial or full dues with full payment history.'
                            }}
                        </p>
                    </div>
                    <div
                        class="border-t border-[#E7E2D6] bg-[#F8F6F1] px-4 pt-4"
                    >
                        <div
                            class="rounded-t-[8px] border border-b-0 border-[#E2E8F0] bg-white"
                        >
                            <div
                                class="flex items-center justify-between border-b border-[#E2E8F0] px-4 py-2.5 text-xs"
                            >
                                <span class="font-semibold text-[#0F172A]"
                                    >Due Ledger</span
                                >
                                <span
                                    class="font-semibold text-[#059669] tabular-nums"
                                    >Receivable: ৳ 6,850.00</span
                                >
                            </div>
                            <div class="divide-y divide-[#F1F5F9] text-xs">
                                <div
                                    class="flex items-center justify-between px-4 py-2.5"
                                >
                                    <div>
                                        <div class="font-medium text-[#0F172A]">
                                            Rahman Enterprise
                                        </div>
                                        <div
                                            class="text-[#64748B] tabular-nums"
                                        >
                                            +8801711-223344
                                        </div>
                                    </div>
                                    <span
                                        class="font-semibold text-[#0F172A] tabular-nums"
                                        >৳ 4,250.00</span
                                    >
                                </div>
                                <div
                                    class="flex items-center justify-between px-4 py-2.5"
                                >
                                    <div>
                                        <div class="font-medium text-[#0F172A]">
                                            Karim General Store
                                        </div>
                                        <div
                                            class="text-[#64748B] tabular-nums"
                                        >
                                            +8801819-556677
                                        </div>
                                    </div>
                                    <span
                                        class="font-semibold text-[#0F172A] tabular-nums"
                                        >৳ 2,600.00</span
                                    >
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <div
                    v-for="item in features"
                    :key="item.title"
                    class="rounded-[12px] border border-[#E7E2D6] bg-white p-5 transition-colors hover:border-[#059669]"
                >
                    <div
                        class="flex h-11 w-11 items-center justify-center rounded-[10px] border border-[#E7E2D6] bg-[#F8F6F1] text-[#059669]"
                    >
                        <component
                            :is="item.icon"
                            class="h-6 w-6 stroke-[1.75]"
                        />
                    </div>
                    <h3 class="mt-3.5 text-base font-semibold text-[#0F172A]">
                        {{ item.title }}
                    </h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-[#475569]">
                        {{ item.desc }}
                    </p>
                </div>
            </div>
        </div>
    </section>
</template>
