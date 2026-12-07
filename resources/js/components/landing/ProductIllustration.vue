<script setup>
defineProps({
    kind: { type: String, required: true },
});
</script>

<template>
    <svg v-if="kind === 'rice'" viewBox="0 0 36 36" class="h-8 w-8" fill="none">
        <rect
            x="8"
            y="8"
            width="20"
            height="22"
            rx="4"
            fill="#FFFFFF"
            stroke="#D97706"
            stroke-width="2"
        />
        <path
            d="M12 14H24M14 19H22"
            stroke="#D97706"
            stroke-width="2"
            stroke-linecap="round"
        />
        <circle cx="18" cy="24" r="2" fill="#059669" />
    </svg>

    <svg
        v-else-if="kind === 'oil'"
        viewBox="0 0 36 36"
        class="h-8 w-8"
        fill="none"
    >
        <rect x="14" y="5" width="8" height="4" rx="1" fill="#DC2626" />
        <path
            d="M12 11H24L26 29C26 30.1 25.1 31 24 31H12C10.9 31 10 30.1 10 29L12 11Z"
            fill="#FACC15"
            stroke="#CA8A04"
            stroke-width="2"
        />
        <rect x="13" y="17" width="10" height="7" rx="1.5" fill="#FFFFFF" />
    </svg>

    <svg
        v-else-if="kind === 'milk'"
        viewBox="0 0 36 36"
        class="h-8 w-8"
        fill="none"
    >
        <path
            d="M12 11L15 6H21L24 11V30H12V11Z"
            fill="#FFFFFF"
            stroke="#2563EB"
            stroke-width="2"
            stroke-linejoin="round"
        />
        <rect x="12" y="16" width="12" height="7" fill="#2563EB" />
    </svg>

    <svg v-else viewBox="0 0 36 36" class="h-8 w-8" fill="none">
        <rect x="8" y="8" width="20" height="21" rx="3" fill="#059669" />
        <rect x="11" y="13" width="14" height="9" rx="1.5" fill="#FFFFFF" />
        <path
            d="M18 15C16.5 16.5 16.5 19 18 20C19.5 19 19.5 16.5 18 15Z"
            fill="#059669"
        />
    </svg>
</template>
