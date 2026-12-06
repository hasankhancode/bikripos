<script setup>
import { Label } from '@/components/ui/label';
import { cn } from '@/lib/utils';

defineProps({
    label: { type: String, default: '' },
    forId: { type: String, default: '' },
    error: { type: String, default: '' },
    hint: { type: String, default: '' },
    required: { type: Boolean, default: false },
    class: { type: [String, Array, Object], default: '' },
});
</script>

<template>
    <div :class="cn('grid gap-1.5', $props.class)">
        <Label v-if="label" :for="forId" class="text-sm font-medium text-foreground">
            {{ label }}
            <span v-if="required" class="text-destructive">*</span>
        </Label>
        <slot />
        <p v-if="error" class="text-xs text-destructive">{{ error }}</p>
        <p v-else-if="hint" class="text-xs text-muted-foreground">{{ hint }}</p>
    </div>
</template>
