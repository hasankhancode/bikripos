<script setup>
import { cn } from '@/lib/utils';

const props = defineProps({
    class: { type: [String, Array, Object], default: '' },
    align: { type: String, default: 'left' },
    numeric: { type: Boolean, default: false },
});
</script>

<template>
    <td
        :class="
            cn(
                'px-3 py-2.5 align-middle text-sm',
                (align === 'right' || numeric) && 'text-right',
                align === 'center' && 'text-center',
                numeric && 'tabular-nums',
                props.class,
            )
        "
    >
        <slot />
    </td>
</template>
