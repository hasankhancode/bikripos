<script setup>
import { Minus, Plus } from '@lucide/vue';
import { computed, ref } from 'vue';
import ProductIllustration from '@/components/landing/ProductIllustration.vue';

const demoCatalog = [
    {
        id: 1,
        name: 'Miniket Rice 5kg',
        sku: 'GRC-101',
        price: 390,
        bg: '#FEF3C7',
        kind: 'rice',
    },
    {
        id: 2,
        name: 'Rupchanda Oil 2L',
        sku: 'GRC-104',
        price: 345,
        bg: '#FEF9C3',
        kind: 'oil',
    },
    {
        id: 3,
        name: 'Aarong Milk 1L',
        sku: 'DRY-202',
        price: 95,
        bg: '#EFF6FF',
        kind: 'milk',
    },
    {
        id: 4,
        name: 'Ispahani Tea 400g',
        sku: 'BEV-305',
        price: 210,
        bg: '#ECFDF5',
        kind: 'tea',
    },
];

const demoCart = ref([
    { id: 1, name: 'Miniket Rice 5kg', price: 390, qty: 1 },
    { id: 2, name: 'Rupchanda Oil 2L', price: 345, qty: 1 },
]);

const addDemoItem = (item) => {
    const existing = demoCart.value.find((row) => row.id === item.id);
    if (existing) {
        existing.qty += 1;
        return;
    }
    demoCart.value.push({
        id: item.id,
        name: item.name,
        price: item.price,
        qty: 1,
    });
};

const updateDemoQty = (id, delta) => {
    const idx = demoCart.value.findIndex((row) => row.id === id);
    if (idx === -1) return;
    const nextQty = demoCart.value[idx].qty + delta;
    if (nextQty <= 0) {
        demoCart.value.splice(idx, 1);
    } else {
        demoCart.value[idx].qty = nextQty;
    }
};

const demoSubtotal = computed(() =>
    demoCart.value.reduce((sum, item) => sum + item.price * item.qty, 0),
);
</script>

<template>
    <div
        class="mt-10 grid overflow-hidden rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] lg:grid-cols-12"
    >
        <div
            class="border-b border-[#E2E8F0] bg-white p-6 lg:col-span-7 lg:border-r lg:border-b-0"
        >
            <div class="text-sm font-medium text-[#475569]">
                Tap an item to add to cart
            </div>
            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                <button
                    v-for="item in demoCatalog"
                    :key="item.id"
                    type="button"
                    class="flex items-center justify-between gap-3 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] p-3 text-left transition-colors hover:border-[#059669] hover:bg-white"
                    @click="addDemoItem(item)"
                >
                    <div class="flex min-w-0 items-center gap-3">
                        <div
                            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-md border border-[#E2E8F0]"
                            :style="{ backgroundColor: item.bg }"
                        >
                            <ProductIllustration :kind="item.kind" />
                        </div>
                        <div class="min-w-0">
                            <div
                                class="truncate text-sm font-medium text-[#0F172A]"
                            >
                                {{ item.name }}
                            </div>
                            <div class="text-xs text-[#64748B]">
                                {{ item.sku }}
                            </div>
                        </div>
                    </div>
                    <div
                        class="shrink-0 text-sm font-semibold text-[#059669] tabular-nums"
                    >
                        ৳ {{ item.price }}
                    </div>
                </button>
            </div>
        </div>

        <div
            class="flex flex-col justify-between bg-[#F8FAFC] p-6 lg:col-span-5"
        >
            <div>
                <div
                    class="flex items-center justify-between border-b border-[#E2E8F0] pb-3 text-sm"
                >
                    <span class="font-semibold text-[#0F172A]"
                        >Active Receipt</span
                    >
                    <span class="text-[#64748B]">Walk-in</span>
                </div>
                <div class="mt-4 space-y-2.5">
                    <div
                        v-for="row in demoCart"
                        :key="row.id"
                        class="flex items-center justify-between rounded-md border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm"
                    >
                        <div class="min-w-0 flex-1 pr-2">
                            <div class="truncate font-medium text-[#0F172A]">
                                {{ row.name }}
                            </div>
                            <div class="text-sm text-[#64748B] tabular-nums">
                                ৳ {{ row.price }} × {{ row.qty }}
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <button
                                type="button"
                                class="rounded border border-[#E2E8F0] p-1 text-[#475569] hover:bg-[#F1F5F9]"
                                @click="updateDemoQty(row.id, -1)"
                            >
                                <Minus class="h-3.5 w-3.5" />
                            </button>
                            <span
                                class="w-5 text-center text-sm font-medium tabular-nums"
                            >
                                {{ row.qty }}
                            </span>
                            <button
                                type="button"
                                class="rounded border border-[#E2E8F0] p-1 text-[#475569] hover:bg-[#F1F5F9]"
                                @click="updateDemoQty(row.id, 1)"
                            >
                                <Plus class="h-3.5 w-3.5" />
                            </button>
                        </div>
                    </div>
                    <div
                        v-if="demoCart.length === 0"
                        class="py-8 text-center text-sm text-[#64748B]"
                    >
                        Cart is empty. Tap any product on the left.
                    </div>
                </div>
            </div>

            <div class="mt-6 border-t border-[#E2E8F0] pt-4">
                <div class="flex items-center justify-between text-base">
                    <span class="text-[#475569]">Total</span>
                    <span
                        class="text-xl font-semibold text-[#0F172A] tabular-nums"
                    >
                        ৳ {{ demoSubtotal.toLocaleString('en-BD') }}.00
                    </span>
                </div>
            </div>
        </div>
    </div>
</template>
