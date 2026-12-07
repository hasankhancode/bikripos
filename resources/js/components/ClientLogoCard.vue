<script setup>
defineProps({
    brand: { type: String, required: true },
});
</script>

<template>
    <div
        class="flex h-24 w-56 shrink-0 items-center justify-center rounded-xl border border-[#E2E8F0] bg-white px-5 transition-colors hover:border-[#CBD5E1]"
    >
        <!-- 0. Poddo Shop (Real Client) -->
        <svg
            v-if="brand === 'poddo-shop'"
            viewBox="0 0 156 44"
            class="h-11 w-auto"
            fill="none"
        >
            <path
                d="M22 10C18 15 18 22 22 27C26 22 26 15 22 10Z"
                stroke="#DB2777"
                stroke-width="2.2"
                fill="#FCE7F3"
            />
            <path
                d="M22 27C15 26 11 21 13 15C17 17 20 21 22 27Z"
                stroke="#DB2777"
                stroke-width="2"
                fill="#FDF2F8"
            />
            <path
                d="M22 27C29 26 33 21 31 15C27 17 24 21 22 27Z"
                stroke="#DB2777"
                stroke-width="2"
                fill="#FDF2F8"
            />
            <text
                x="41"
                y="28"
                font-family="system-ui, sans-serif"
                font-size="17"
                font-weight="700"
                fill="#0F172A"
                letter-spacing="-0.02em"
            >
                Poddo <tspan fill="#DB2777">Shop</tspan>
            </text>
        </svg>

        <!-- 1. Dhaka Basket -->
        <svg
            v-else-if="brand === 'dhaka-basket'"
            viewBox="0 0 156 44"
            class="h-11 w-auto"
            fill="none"
        >
            <path
                d="M10 18H36L32.5 34H13.5L10 18Z"
                stroke="#EA580C"
                stroke-width="2.6"
                stroke-linejoin="round"
            />
            <path
                d="M16 18L20 9M30 18L26 9"
                stroke="#EA580C"
                stroke-width="2.4"
                stroke-linecap="round"
            />
            <path
                d="M18 23V29M23 23V29M28 23V29"
                stroke="#EA580C"
                stroke-width="2.1"
                stroke-linecap="round"
            />
            <text
                x="45"
                y="20"
                font-family="system-ui, sans-serif"
                font-size="11"
                font-weight="700"
                fill="#64748B"
                letter-spacing="0.1em"
            >
                THE
            </text>
            <text
                x="45"
                y="35"
                font-family="system-ui, sans-serif"
                font-size="19"
                font-weight="800"
                fill="#EA580C"
                letter-spacing="-0.02em"
            >
                BASKET
            </text>
        </svg>

        <!-- 2. Lazz Care Pharma -->
        <svg
            v-else-if="brand === 'lazz-care'"
            viewBox="0 0 162 44"
            class="h-11 w-auto"
            fill="none"
        >
            <rect x="6" y="9" width="26" height="26" rx="6" fill="#047857" />
            <path
                d="M19 15V29M12 22H26"
                stroke="#FFFFFF"
                stroke-width="3.2"
                stroke-linecap="round"
            />
            <text
                x="41"
                y="28"
                font-family="system-ui, sans-serif"
                font-size="18"
                font-weight="800"
                fill="#1E3A8A"
                letter-spacing="0.02em"
            >
                LAZZ CARE
            </text>
        </svg>

        <!-- 3. Padma Mart -->
        <svg
            v-else-if="brand === 'padma-mart'"
            viewBox="0 0 152 44"
            class="h-11 w-auto"
            fill="none"
        >
            <path d="M8 34L20 9L32 34H8Z" fill="#DC2626" />
            <path d="M15 28L20 18L25 28H15Z" fill="#FFFFFF" />
            <text
                x="41"
                y="23"
                font-family="system-ui, sans-serif"
                font-size="18"
                font-weight="800"
                fill="#0F172A"
                letter-spacing="-0.02em"
            >
                PADMA
            </text>
            <text
                x="41"
                y="36"
                font-family="system-ui, sans-serif"
                font-size="10.5"
                font-weight="700"
                fill="#DC2626"
                letter-spacing="0.14em"
            >
                SUPER MART
            </text>
        </svg>

        <!-- 4. GoodLife Grocery -->
        <svg
            v-else-if="brand === 'goodlife'"
            viewBox="0 0 150 44"
            class="h-11 w-auto"
            fill="none"
        >
            <path
                d="M16 32C9 32 7 24 12 17C16 11 26 11 26 11C26 11 28 23 21 29C19 31 17 32 16 32Z"
                fill="#16A34A"
            />
            <path
                d="M23 30C29 30 34 24 33 17C27 17 22 22 23 30Z"
                fill="#65A30D"
            />
            <text
                x="41"
                y="29"
                font-family="system-ui, sans-serif"
                font-size="21"
                font-weight="700"
                fill="#15803D"
                letter-spacing="-0.03em"
            >
                good<tspan fill="#DC2626">Life</tspan>
            </text>
        </svg>

        <!-- 5. Virgo Wear -->
        <svg
            v-else-if="brand === 'virgo'"
            viewBox="0 0 140 44"
            class="h-11 w-auto"
            fill="none"
        >
            <text
                x="70"
                y="25"
                text-anchor="middle"
                font-family="system-ui, sans-serif"
                font-size="24"
                font-weight="800"
                fill="#0F172A"
                letter-spacing="0.18em"
            >
                VIRGO
            </text>
            <text
                x="70"
                y="39"
                text-anchor="middle"
                font-family="system-ui, sans-serif"
                font-size="9"
                font-weight="600"
                fill="#64748B"
                letter-spacing="0.2em"
            >
                WEAR THE BEST
            </text>
        </svg>

        <!-- 6. Banani Store -->
        <svg
            v-else-if="brand === 'banani-store'"
            viewBox="0 0 162 44"
            class="h-11 w-auto"
            fill="none"
        >
            <rect
                x="6"
                y="10"
                width="26"
                height="24"
                rx="5"
                stroke="#0F172A"
                stroke-width="2.4"
            />
            <path d="M6 18H32" stroke="#0F172A" stroke-width="2.4" />
            <circle cx="14" cy="14" r="1.6" fill="#059669" />
            <text
                x="41"
                y="28"
                font-family="system-ui, sans-serif"
                font-size="19"
                font-weight="700"
                fill="#0F172A"
                letter-spacing="-0.02em"
            >
                Banani<tspan font-weight="400" fill="#475569">Store</tspan>
            </text>
        </svg>

        <!-- 7. Deshi Pharma -->
        <svg
            v-else-if="brand === 'deshi-pharma'"
            viewBox="0 0 148 44"
            class="h-11 w-auto"
            fill="none"
        >
            <circle cx="20" cy="22" r="13" fill="#0284C7" />
            <path
                d="M20 14V30M12 22H28"
                stroke="#FFFFFF"
                stroke-width="2.8"
                stroke-linecap="round"
            />
            <text
                x="41"
                y="23"
                font-family="system-ui, sans-serif"
                font-size="18"
                font-weight="700"
                fill="#0369A1"
            >
                Deshi
            </text>
            <text
                x="41"
                y="36"
                font-family="system-ui, sans-serif"
                font-size="10.5"
                font-weight="600"
                fill="#475569"
                letter-spacing="0.08em"
            >
                PHARMACY
            </text>
        </svg>

        <!-- 8. Bengal Rise -->
        <svg
            v-else-if="brand === 'bengal-rise'"
            viewBox="0 0 124 44"
            class="h-11 w-auto"
            fill="none"
        >
            <path
                d="M8 22L20 9L32 22L20 35L8 22Z"
                stroke="#B45309"
                stroke-width="2.8"
            />
            <path
                d="M18 17L25 22L18 27"
                stroke="#0F172A"
                stroke-width="2.8"
                stroke-linecap="round"
                stroke-linejoin="round"
            />
            <text
                x="42"
                y="29"
                font-family="system-ui, sans-serif"
                font-size="22"
                font-weight="800"
                fill="#0F172A"
                letter-spacing="0.1em"
            >
                RISE
            </text>
        </svg>

        <!-- 9. Sailor Mart -->
        <svg
            v-else-if="brand === 'sailor'"
            viewBox="0 0 120 44"
            class="h-11 w-auto"
            fill="none"
        >
            <text
                x="60"
                y="31"
                text-anchor="middle"
                font-family="Georgia, serif"
                font-size="30"
                font-weight="700"
                fill="#1E293B"
                letter-spacing="-0.03em"
            >
                sailor
            </text>
        </svg>

        <!-- 10. Metro Bazaar -->
        <svg
            v-else-if="brand === 'metro-bazaar'"
            viewBox="0 0 148 44"
            class="h-11 w-auto"
            fill="none"
        >
            <rect x="6" y="10" width="28" height="24" rx="5" fill="#DC2626" />
            <path
                d="M13 28V16L20 23L27 16V28"
                stroke="#FFFFFF"
                stroke-width="2.5"
                stroke-linecap="round"
                stroke-linejoin="round"
            />
            <text
                x="42"
                y="23"
                font-family="system-ui, sans-serif"
                font-size="18"
                font-weight="800"
                fill="#0F172A"
            >
                METRO
            </text>
            <text
                x="42"
                y="36"
                font-family="system-ui, sans-serif"
                font-size="10.5"
                font-weight="700"
                fill="#DC2626"
                letter-spacing="0.14em"
            >
                BAZAAR
            </text>
        </svg>

        <!-- 11. Green Valley -->
        <svg
            v-else-if="brand === 'green-valley'"
            viewBox="0 0 162 44"
            class="h-11 w-auto"
            fill="none"
        >
            <circle
                cx="20"
                cy="22"
                r="13"
                stroke="#059669"
                stroke-width="2.6"
            />
            <path
                d="M13 26L20 15L27 26"
                stroke="#059669"
                stroke-width="2.4"
                stroke-linecap="round"
                stroke-linejoin="round"
            />
            <text
                x="41"
                y="23"
                font-family="system-ui, sans-serif"
                font-size="17"
                font-weight="700"
                fill="#059669"
            >
                GreenValley
            </text>
            <text
                x="41"
                y="36"
                font-family="system-ui, sans-serif"
                font-size="10"
                font-weight="600"
                fill="#64748B"
                letter-spacing="0.1em"
            >
                ORGANIC MART
            </text>
        </svg>

        <!-- 12. Crescent Tech -->
        <svg
            v-else-if="brand === 'crescent-tech'"
            viewBox="0 0 152 44"
            class="h-11 w-auto"
            fill="none"
        >
            <path
                d="M26 11A11 11 0 1 0 26 33A8.5 8.5 0 1 1 26 11Z"
                fill="#2563EB"
            />
            <text
                x="38"
                y="29"
                font-family="system-ui, sans-serif"
                font-size="19"
                font-weight="800"
                fill="#1E40AF"
                letter-spacing="0.03em"
            >
                CRESCENT
            </text>
        </svg>

        <!-- 13. Miclo BD -->
        <svg
            v-else-if="brand === 'miclo'"
            viewBox="0 0 132 44"
            class="h-11 w-auto"
            fill="none"
        >
            <rect x="6" y="8" width="28" height="28" rx="3" fill="#DC2626" />
            <text
                x="20"
                y="28"
                text-anchor="middle"
                font-family="system-ui, sans-serif"
                font-size="16"
                font-weight="800"
                fill="#FFFFFF"
            >
                M
            </text>
            <text
                x="43"
                y="30"
                font-family="system-ui, sans-serif"
                font-size="22"
                font-weight="800"
                fill="#DC2626"
                letter-spacing="0.08em"
            >
                MICLO
            </text>
        </svg>

        <!-- 14. Sonargaon Store -->
        <svg v-else viewBox="0 0 156 44" class="h-11 w-auto" fill="none">
            <rect x="6" y="9" width="26" height="26" rx="13" fill="#0F766E" />
            <path
                d="M13 22L18 27L26 17"
                stroke="#FFFFFF"
                stroke-width="2.6"
                stroke-linecap="round"
                stroke-linejoin="round"
            />
            <text
                x="40"
                y="23"
                font-family="system-ui, sans-serif"
                font-size="17"
                font-weight="700"
                fill="#0F172A"
            >
                Sonargaon
            </text>
            <text
                x="40"
                y="36"
                font-family="system-ui, sans-serif"
                font-size="10"
                font-weight="600"
                fill="#0F766E"
                letter-spacing="0.1em"
            >
                RETAIL HOUSE
            </text>
        </svg>
    </div>
</template>
