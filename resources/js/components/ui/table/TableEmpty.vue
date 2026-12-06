<script setup>
defineProps({
    colspan: { type: Number, default: 1 },
    message: { type: String, default: 'No records found.' },
});
</script>

<template>
    <tr>
        <td
            :colspan="colspan"
            class="px-3 py-10 text-center text-sm text-muted-foreground"
        >
            <slot>{{ message }}</slot>
        </td>
    </tr>
</template>
