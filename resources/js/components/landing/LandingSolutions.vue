<script setup>
import { ArrowRight } from '@lucide/vue';
import { useLandingContent } from '@/composables/useLandingContent';

const { copy, solutions } = useLandingContent();
</script>

<template>
    <section class="border-t border-[#E2E8F0] bg-white py-14 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="max-w-2xl">
                <h2
                    class="text-2xl font-semibold tracking-tight text-[#0F172A] sm:text-3xl"
                >
                    {{ copy.solutionsHeading }}
                </h2>
                <p class="mt-2 text-base text-[#475569]">
                    {{ copy.solutionsSub }}
                </p>
            </div>

            <div
                class="mt-10 grid items-stretch gap-5 sm:grid-cols-2 lg:grid-cols-3"
            >
                <a
                    v-for="item in solutions"
                    :key="item.title"
                    :href="item.href"
                    class="group flex flex-col justify-between rounded-[12px] border border-[#E2E8F0] bg-[#F8FAFC] p-6 transition-colors hover:border-[#059669] hover:bg-white"
                >
                    <div>
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-[10px] border border-[#E2E8F0] bg-white text-[#059669]"
                        >
                            <component
                                :is="item.icon"
                                class="h-6 w-6 stroke-[1.75]"
                            />
                        </div>
                        <h3 class="mt-4 text-base font-semibold text-[#0F172A]">
                            {{ item.title }}
                        </h3>
                        <p
                            class="mt-1.5 text-sm leading-relaxed text-[#475569]"
                        >
                            {{ item.desc }}
                        </p>
                    </div>

                    <span
                        class="mt-4 inline-flex items-center gap-1.5 text-sm font-medium text-[#059669] group-hover:underline"
                    >
                        {{ item.cta }}
                        <ArrowRight class="h-3.5 w-3.5" />
                    </span>
                </a>
            </div>
        </div>
    </section>
</template>
