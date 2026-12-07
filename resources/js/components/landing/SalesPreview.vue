<script setup>
const bars = [
    { day: 'Sun', h: '52%', amt: '18.2k' },
    { day: 'Mon', h: '64%', amt: '22.4k' },
    { day: 'Tue', h: '48%', amt: '16.8k' },
    { day: 'Wed', h: '76%', amt: '26.5k' },
    { day: 'Thu', h: '88%', amt: '30.8k' },
    { day: 'Fri', h: '94%', amt: '32.9k' },
    { day: 'Sat', h: '60%', amt: '20.6k' },
];
</script>

<template>
    <div class="mt-10 rounded-lg border border-[#E2E8F0] bg-white p-6">
        <div
            class="flex flex-wrap items-center justify-between gap-2 border-b border-[#F1F5F9] pb-4"
        >
            <div>
                <div class="text-base font-semibold text-[#0F172A]">
                    Last 7 Days Branch Sales (৳)
                </div>
                <div class="text-sm text-[#64748B]">
                    Daily completed revenue across your active branch
                </div>
            </div>
            <div class="text-right">
                <div class="text-sm text-[#64748B]">7-Day Total</div>
                <div class="text-lg font-semibold text-[#059669] tabular-nums">
                    ৳ 1,48,200.00
                </div>
            </div>
        </div>
        <div class="mt-8 grid h-44 grid-cols-7 items-end gap-4">
            <div
                v-for="bar in bars"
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
                <span class="text-sm text-[#475569]">{{ bar.day }}</span>
            </div>
        </div>
    </div>
</template>
