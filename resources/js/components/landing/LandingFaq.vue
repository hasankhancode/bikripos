<script setup>
import { ArrowRight, ChevronDown } from '@lucide/vue';
import { ref } from 'vue';
import WhatsAppIcon from '@/components/landing/WhatsAppIcon.vue';
import { useLandingContent } from '@/composables/useLandingContent';

const { copy, faqs, locale } = useLandingContent();

const openFaqIndex = ref(0);

const onFaqKeydown = (event, index) => {
    const total = faqs.value.length;
    if (event.key === 'ArrowDown') {
        openFaqIndex.value = (index + 1) % total;
    } else if (event.key === 'ArrowUp') {
        openFaqIndex.value = (index - 1 + total) % total;
    }
};

const isExternal = (href) => href.startsWith('http');
</script>

<template>
    <section
        id="faq"
        class="border-t border-[#E2E8F0] bg-[#FFFFFF] py-16 sm:py-20"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="max-w-2xl">
                <h2
                    class="text-3xl font-semibold tracking-tight text-[#0F172A]"
                >
                    {{ copy.faqHeading }}
                </h2>
                <p class="mt-2 text-base text-[#475569]">
                    {{ copy.faqSub }}
                </p>
            </div>

            <div
                class="mt-10 hidden items-start gap-10 lg:grid lg:grid-cols-12"
            >
                <div
                    role="tablist"
                    aria-label="Frequently Asked Questions"
                    class="space-y-1.5 lg:col-span-5"
                >
                    <button
                        v-for="(item, idx) in faqs"
                        :id="`faq-tab-${idx}`"
                        :key="item.q"
                        type="button"
                        role="tab"
                        :aria-selected="openFaqIndex === idx"
                        :aria-controls="`faq-panel-${idx}`"
                        class="w-full rounded-[8px] border-l-[3px] px-4 py-3 text-left text-sm transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#059669]"
                        :class="
                            openFaqIndex === idx
                                ? 'border-l-[#059669] bg-[#F8F6F1] font-medium text-[#0F172A] ring-1 ring-[#E7E2D6]'
                                : 'border-l-transparent font-normal text-[#475569] hover:bg-[#F8FAFC] hover:text-[#0F172A]'
                        "
                        @click="openFaqIndex = idx"
                        @keydown="onFaqKeydown($event, idx)"
                    >
                        {{ item.q }}
                    </button>
                </div>

                <div class="lg:col-span-7">
                    <div
                        :id="`faq-panel-${openFaqIndex}`"
                        role="tabpanel"
                        :aria-labelledby="`faq-tab-${openFaqIndex}`"
                        class="flex min-h-[250px] flex-col justify-between rounded-[12px] border border-[#E7E2D6] bg-[#F8F6F1] p-8"
                    >
                        <div>
                            <h3 class="text-xl font-semibold text-[#0F172A]">
                                {{ faqs[openFaqIndex]?.q }}
                            </h3>
                            <p
                                class="mt-4 text-base leading-[1.65] text-[#334155]"
                            >
                                {{ faqs[openFaqIndex]?.a }}
                            </p>
                        </div>

                        <div
                            v-if="faqs[openFaqIndex]?.linkText"
                            class="mt-6 border-t border-[#E7E2D6] pt-4"
                        >
                            <a
                                :href="faqs[openFaqIndex].linkHref"
                                :target="
                                    isExternal(faqs[openFaqIndex].linkHref)
                                        ? '_blank'
                                        : undefined
                                "
                                :rel="
                                    isExternal(faqs[openFaqIndex].linkHref)
                                        ? 'noopener noreferrer'
                                        : undefined
                                "
                                class="inline-flex items-center gap-1.5 text-sm font-medium text-[#059669] hover:underline"
                            >
                                <WhatsAppIcon
                                    v-if="
                                        faqs[openFaqIndex].linkHref.includes(
                                            'wa.me',
                                        )
                                    "
                                />
                                {{ faqs[openFaqIndex].linkText }}
                                <ArrowRight class="h-3.5 w-3.5" />
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div
                class="mt-8 divide-y divide-[#E7E2D6] rounded-[12px] border border-[#E7E2D6] bg-white lg:hidden"
            >
                <div v-for="(item, idx) in faqs" :key="`mob-${item.q}`">
                    <button
                        type="button"
                        class="flex w-full items-center justify-between gap-3 px-4 py-4 text-left text-sm font-medium text-[#0F172A]"
                        :aria-expanded="openFaqIndex === idx"
                        @click="openFaqIndex = openFaqIndex === idx ? -1 : idx"
                    >
                        <span>{{ item.q }}</span>
                        <ChevronDown
                            class="h-4 w-4 shrink-0 text-[#475569] transition-transform"
                            :class="{ 'rotate-180': openFaqIndex === idx }"
                        />
                    </button>
                    <div
                        v-if="openFaqIndex === idx"
                        class="border-t border-[#E7E2D6] bg-[#F8F6F1] px-4 py-4 text-sm leading-[1.6] text-[#334155]"
                    >
                        <p>{{ item.a }}</p>
                        <a
                            v-if="item.linkText"
                            :href="item.linkHref"
                            :target="
                                isExternal(item.linkHref) ? '_blank' : undefined
                            "
                            :rel="
                                isExternal(item.linkHref)
                                    ? 'noopener noreferrer'
                                    : undefined
                            "
                            class="mt-2.5 inline-flex items-center gap-1.5 text-xs font-semibold text-[#059669] hover:underline"
                        >
                            <WhatsAppIcon
                                v-if="item.linkHref.includes('wa.me')"
                                class="h-3.5 w-3.5 shrink-0 text-[#25D366]"
                            />
                            {{ item.linkText }}
                            <ArrowRight class="h-3 w-3" />
                        </a>
                    </div>
                </div>
            </div>

            <div
                class="mt-10 flex flex-col justify-between gap-4 rounded-[12px] border border-[#E7E2D6] bg-[#F8F6F1] px-6 py-5 sm:flex-row sm:items-center"
            >
                <div>
                    <div class="text-base font-semibold text-[#0F172A]">
                        {{ copy.faqMoreTitle }}
                    </div>
                    <p class="mt-0.5 text-sm text-[#475569]">
                        {{ copy.faqMoreSub }}
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <a
                        href="https://wa.me/8801700000000"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 rounded-[10px] border border-[#CBD5E1] bg-white px-4 py-2.5 text-sm font-medium text-[#0F172A] transition-colors hover:border-[#0F172A]"
                    >
                        <WhatsAppIcon />
                        <span>{{
                            locale === 'bn'
                                ? 'WhatsApp-এ কথা বলুন'
                                : 'Talk on WhatsApp'
                        }}</span>
                    </a>
                    <a
                        href="#showcase"
                        class="inline-flex items-center gap-1.5 rounded-[10px] bg-[#059669] px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#047857]"
                    >
                        {{ copy.navShowcase }}
                        <ArrowRight class="h-4 w-4" />
                    </a>
                </div>
            </div>
        </div>
    </section>
</template>
