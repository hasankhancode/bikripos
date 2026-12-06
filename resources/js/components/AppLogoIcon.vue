<script setup>
defineOptions({
    inheritAttrs: false,
});
</script>

<template>
    <svg
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 32 32"
        fill="none"
        v-bind="$attrs"
    >
        <rect width="32" height="32" rx="7" fill="#059669" />
        <path
            d="M9 8.5C9 7.67157 9.67157 7 10.5 7H21.5C22.3284 7 23 7.67157 23 8.5V24.5L20.5 22.8L18 24.5L16 22.8L14 24.5L11.5 22.8L9 24.5V8.5Z"
            fill="#FFFFFF"
        />
        <path
            d="M12.5 12H19.5M12.5 15.5H17.5M12.5 19H15.5"
            stroke="#059669"
            stroke-width="2"
            stroke-linecap="round"
        />
    </svg>
</template>
