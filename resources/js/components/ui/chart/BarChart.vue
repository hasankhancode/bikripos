<script setup>
import { computed, ref } from 'vue';
import { MoneyText } from '@/components/ui/money';

const props = defineProps({
    items: { type: Array, default: () => [] },
    height: { type: Number, default: 200 },
});

const hoveredIndex = ref(null);

const padding = { top: 16, right: 12, bottom: 28, left: 12 };
const svgWidth = 640;

const maxValue = computed(() => {
    const max = Math.max(...props.items.map((item) => Number(item.value || 0)), 0);
    return max > 0 ? max : 100;
});

const plotWidth = svgWidth - padding.left - padding.right;
const plotHeight = computed(() => props.height - padding.top - padding.bottom);

const bars = computed(() => {
    const count = props.items.length || 1;
    const step = plotWidth / count;
    const barWidth = Math.min(36, Math.max(12, step * 0.52));

    return props.items.map((item, idx) => {
        const val = Number(item.value || 0);
        const h = (val / maxValue.value) * plotHeight.value;
        const x = padding.left + idx * step + (step - barWidth) / 2;
        const y = padding.top + plotHeight.value - h;

        return {
            label: item.label,
            value: val,
            x,
            y,
            width: barWidth,
            height: Math.max(h, val > 0 ? 2 : 0),
        };
    });
});

const gridLines = computed(() => {
    return [0.25, 0.5, 0.75, 1].map((ratio) => {
        return padding.top + plotHeight.value * (1 - ratio);
    });
});
</script>

<template>
    <div class="relative w-full">
        <div
            v-if="hoveredIndex !== null && bars[hoveredIndex]"
            class="mb-2 flex items-center justify-between text-xs text-muted-foreground"
        >
            <span class="font-medium text-foreground">{{ bars[hoveredIndex].label }}</span>
            <MoneyText :amount="bars[hoveredIndex].value" class="font-semibold text-foreground" />
        </div>
        <div v-else class="mb-2 flex items-center justify-between text-xs text-muted-foreground">
            <span>Peak: <MoneyText :amount="maxValue" class="font-medium text-foreground" /></span>
            <span>Hover bar for exact amount</span>
        </div>

        <svg
            :viewBox="`0 0 ${svgWidth} ${height}`"
            class="w-full overflow-visible"
            role="img"
            aria-label="Bar chart"
        >
            <line
                v-for="(y, i) in gridLines"
                :key="i"
                :x1="padding.left"
                :x2="svgWidth - padding.right"
                :y1="y"
                :y2="y"
                class="stroke-border"
                stroke-width="1"
            />

            <line
                :x1="padding.left"
                :x2="svgWidth - padding.right"
                :y1="padding.top + plotHeight"
                :y2="padding.top + plotHeight"
                class="stroke-border"
                stroke-width="1.5"
            />

            <g v-for="(bar, idx) in bars" :key="bar.label">
                <rect
                    :x="bar.x"
                    :y="bar.y"
                    :width="bar.width"
                    :height="bar.height"
                    rx="2"
                    class="cursor-pointer transition-opacity"
                    :fill="hoveredIndex === idx ? '#047857' : '#059669'"
                    :opacity="hoveredIndex !== null && hoveredIndex !== idx ? 0.55 : 1"
                    @mouseenter="hoveredIndex = idx"
                    @mouseleave="hoveredIndex = null"
                />
                <text
                    :x="bar.x + bar.width / 2"
                    :y="height - 8"
                    text-anchor="middle"
                    class="fill-muted-foreground text-[11px]"
                >
                    {{ bar.label }}
                </text>
            </g>
        </svg>
    </div>
</template>
