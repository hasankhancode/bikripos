<script setup>
import { cn } from '@/lib/utils';

const props = defineProps({
    class: { type: [String, Array, Object], default: '' },
    align: { type: String, default: 'left' },
});
</script>

<template>
    <th
        :class="
            cn(
                'h-10 px-3 text-left align-middle text-xs font-medium text-muted-foreground whitespace-nowrap',
                align === 'right' && 'text-right',
                align === 'center' && 'text-center',
                props.class,
            )
        "
    >
        <slot />
    </th>
</template>
