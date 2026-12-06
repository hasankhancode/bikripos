<script setup>
defineProps({
    type: { type: String, required: true },
});
</script>

<template>
    <div class="flex h-24 w-24 items-center justify-center">
        <!-- 1. Supershop & Mini-Mart POS -->
        <svg
            v-if="type === 'supershop'"
            viewBox="0 0 80 80"
            class="h-20 w-20"
            fill="none"
        >
            <rect
                x="18"
                y="24"
                width="44"
                height="32"
                rx="6"
                fill="#ECFDF5"
                stroke="#059669"
                stroke-width="2.5"
            />
            <path
                d="M12 18H20L25 46H58L63 26H22"
                stroke="#0F172A"
                stroke-width="2.6"
                stroke-linecap="round"
                stroke-linejoin="round"
            />
            <rect x="30" y="16" width="12" height="14" rx="2" fill="#10B981" />
            <rect x="44" y="20" width="10" height="10" rx="2" fill="#F59E0B" />
            <circle cx="29" cy="56" r="5" fill="#0F172A" />
            <circle cx="53" cy="56" r="5" fill="#0F172A" />
        </svg>

        <!-- 2. Customer Due (Baki) Ledger -->
        <svg
            v-else-if="type === 'due'"
            viewBox="0 0 80 80"
            class="h-20 w-20"
            fill="none"
        >
            <rect
                x="16"
                y="12"
                width="38"
                height="52"
                rx="5"
                fill="#EFF6FF"
                stroke="#1E40AF"
                stroke-width="2.5"
            />
            <path
                d="M25 26H45M25 35H45M25 44H37"
                stroke="#1E40AF"
                stroke-width="2.5"
                stroke-linecap="round"
            />
            <circle
                cx="54"
                cy="52"
                r="14"
                fill="#059669"
                stroke="#FFFFFF"
                stroke-width="2.5"
            />
            <text
                x="54"
                y="57"
                text-anchor="middle"
                font-family="system-ui, sans-serif"
                font-size="14"
                font-weight="800"
                fill="#FFFFFF"
            >
                ৳
            </text>
        </svg>

        <!-- 3. Pharmacy Management POS -->
        <svg
            v-else-if="type === 'pharmacy'"
            viewBox="0 0 80 80"
            class="h-20 w-20"
            fill="none"
        >
            <rect x="28" y="14" width="24" height="8" rx="2" fill="#0F172A" />
            <rect
                x="24"
                y="22"
                width="32"
                height="42"
                rx="6"
                fill="#FEF3C7"
                stroke="#D97706"
                stroke-width="2.5"
            />
            <rect x="30" y="32" width="20" height="20" rx="4" fill="#FFFFFF" />
            <path
                d="M40 36V48M34 42H46"
                stroke="#059669"
                stroke-width="3"
                stroke-linecap="round"
            />
            <path
                d="M16 48C16 42 22 39 22 39C22 39 28 42 28 48C28 56 22 61 22 61C22 61 16 56 16 48Z"
                fill="#059669"
            />
            <path
                d="M22 45V53M18 49H26"
                stroke="#FFFFFF"
                stroke-width="2"
                stroke-linecap="round"
            />
        </svg>

        <!-- 4. Multi-Branch Inventory & Stock -->
        <svg
            v-else-if="type === 'inventory'"
            viewBox="0 0 80 80"
            class="h-20 w-20"
            fill="none"
        >
            <rect
                x="14"
                y="34"
                width="24"
                height="24"
                rx="4"
                fill="#ECFDF5"
                stroke="#059669"
                stroke-width="2.5"
            />
            <rect
                x="42"
                y="34"
                width="24"
                height="24"
                rx="4"
                fill="#FEF3C7"
                stroke="#D97706"
                stroke-width="2.5"
            />
            <rect
                x="28"
                y="14"
                width="24"
                height="22"
                rx="4"
                fill="#EFF6FF"
                stroke="#2563EB"
                stroke-width="2.5"
            />
            <path
                d="M22 44H30M50 44H58M36 24H44"
                stroke="#0F172A"
                stroke-width="2.5"
                stroke-linecap="round"
            />
            <path
                d="M16 64H64"
                stroke="#0F172A"
                stroke-width="2.5"
                stroke-linecap="round"
            />
        </svg>

        <!-- 5. Apparel & Electronics Store -->
        <svg
            v-else-if="type === 'apparel'"
            viewBox="0 0 80 80"
            class="h-20 w-20"
            fill="none"
        >
            <path
                d="M16 20H64"
                stroke="#0F172A"
                stroke-width="2.6"
                stroke-linecap="round"
            />
            <path
                d="M24 20V26M40 20V26M56 20V26"
                stroke="#64748B"
                stroke-width="2.2"
                stroke-linecap="round"
            />
            <path d="M18 28L24 25L30 28L32 48H16L18 28Z" fill="#2563EB" />
            <path d="M34 28L40 25L46 28L48 48H32L34 28Z" fill="#059669" />
            <path d="M50 28L56 25L62 28L64 48H48L50 28Z" fill="#DC2626" />
            <rect
                x="14"
                y="54"
                width="52"
                height="8"
                rx="3"
                fill="#E2E8F0"
                stroke="#0F172A"
                stroke-width="2"
            />
        </svg>

        <!-- 6. VAT, Cash Register & P&L -->
        <svg v-else viewBox="0 0 80 80" class="h-20 w-20" fill="none">
            <rect
                x="14"
                y="16"
                width="52"
                height="40"
                rx="6"
                fill="#FFFFFF"
                stroke="#0F172A"
                stroke-width="2.5"
            />
            <rect x="22" y="36" width="8" height="12" rx="2" fill="#94A3B8" />
            <rect x="34" y="28" width="8" height="20" rx="2" fill="#059669" />
            <rect x="46" y="22" width="8" height="26" rx="2" fill="#10B981" />
            <path
                d="M32 62H48"
                stroke="#0F172A"
                stroke-width="2.6"
                stroke-linecap="round"
            />
            <path
                d="M40 56V62"
                stroke="#0F172A"
                stroke-width="2.6"
                stroke-linecap="round"
            />
        </svg>
    </div>
</template>
