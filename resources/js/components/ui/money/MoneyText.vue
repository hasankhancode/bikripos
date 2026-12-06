<script setup>
import { computed } from 'vue';
import { cn } from '@/lib/utils';

const props = defineProps({
    amount: { type: [Number, String], required: true },
    symbol: { type: String, default: '৳' },
    decimals: { type: Number, default: 2 },
    tone: { type: String, default: 'default' },
    class: { type: [String, Array, Object], default: '' },
});

const formatted = computed(() => {
    const num = Number(props.amount ?? 0);
    const safe = Number.isFinite(num) ? num : 0;
    const sign = safe < 0 ? '-' : '';
    const abs = Math.abs(safe).toLocaleString('en-BD', {
        minimumFractionDigits: props.decimals,
        maximumFractionDigits: props.decimals,
    });
    return `${sign}${props.symbol} ${abs}`;
});
</script>

<template>
    <span
        :class="
            cn(
                'tabular-nums whitespace-nowrap',
                tone === 'positive' && 'text-[var(--positive)]',
                tone === 'negative' && 'text-destructive',
                tone === 'muted' && 'text-muted-foreground',
                props.class,
            )
        "
    >
        {{ formatted }}
    </span>
</template>
