<script setup>
import { computed, ref } from 'vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import {
    Minus,
    Plus,
    Search,
    ShoppingBag,
    Trash2,
    UserPlus,
} from '@lucide/vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardFooter,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import {
    Dialog,
    DialogContent,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { FormField } from '@/components/ui/form-field';
import { Input } from '@/components/ui/input';
import { MoneyText } from '@/components/ui/money';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { Spinner } from '@/components/ui/spinner';
import { useI18n } from '@/composables/useI18n';

const props = defineProps({
    variants: { type: Array, default: () => [] },
    categories: { type: Array, default: () => [] },
    customers: { type: Array, default: () => [] },
    activeBranchId: { type: Number, required: true },
});

const page = usePage();
const { t } = useI18n();

const defaultTaxRate = computed(() =>
    Number(page.props.auth?.tenant?.tax_rate ?? 0),
);
const search = ref('');
const selectedCategory = ref('all');
const cart = ref([]);

const filteredVariants = computed(() => {
    const q = search.value.trim().toLowerCase();
    return props.variants.filter((v) => {
        if (
            selectedCategory.value !== 'all' &&
            String(v.product?.category_id) !== selectedCategory.value
        ) {
            return false;
        }
        if (!q) {
            return true;
        }
        const name = (v.product?.name ?? '').toLowerCase();
        const vName = (v.name ?? '').toLowerCase();
        const barcode = (v.barcode ?? '').toLowerCase();
        const sku = (v.sku ?? '').toLowerCase();
        return (
            name.includes(q) ||
            vName.includes(q) ||
            barcode.includes(q) ||
            sku.includes(q)
        );
    });
});

const stockOf = (variant) => Number(variant.branch_stocks?.[0]?.quantity ?? 0);

const addToCart = (variant) => {
    const existing = cart.value.find(
        (item) => item.product_variant_id === variant.id,
    );
    if (existing) {
        existing.quantity = Number((existing.quantity + 1).toFixed(3));
        return;
    }
    cart.value.push({
        product_variant_id: variant.id,
        name:
            variant.name !== 'Default'
                ? `${variant.product?.name} (${variant.name})`
                : variant.product?.name,
        unit_price: Number(variant.selling_price ?? 0),
        tax_rate:
            Number(variant.product?.tax_rate ?? 0) || defaultTaxRate.value,
        quantity: 1,
    });
};

const handleScanEnter = () => {
    const q = search.value.trim().toLowerCase();
    if (!q) {
        return;
    }
    const exact = props.variants.find(
        (v) =>
            (v.barcode ?? '').toLowerCase() === q ||
            (v.sku ?? '').toLowerCase() === q,
    );
    if (exact) {
        addToCart(exact);
        search.value = '';
    } else if (filteredVariants.value.length === 1) {
        addToCart(filteredVariants.value[0]);
        search.value = '';
    }
};

const updateQty = (idx, delta) => {
    const next = Number((cart.value[idx].quantity + delta).toFixed(3));
    if (next <= 0) {
        cart.value.splice(idx, 1);
        return;
    }
    cart.value[idx].quantity = next;
};

const form = useForm({
    branch_id: props.activeBranchId,
    customer_id: '',
    discount_type: 'fixed',
    discount_value: 0,
    paid_amount: 0,
    payment_method: 'cash',
    payment_reference: '',
    note: '',
    items: [],
});

const subtotal = computed(() =>
    cart.value.reduce((sum, item) => sum + item.quantity * item.unit_price, 0),
);

const taxAmount = computed(() =>
    cart.value.reduce(
        (sum, item) =>
            sum + item.quantity * item.unit_price * (item.tax_rate / 100),
        0,
    ),
);

const discountAmount = computed(() => {
    const val = Number(form.discount_value || 0);
    return form.discount_type === 'percent'
        ? subtotal.value * (Math.min(val, 100) / 100)
        : Math.min(val, subtotal.value);
});

const grandTotal = computed(() =>
    Math.max(
        0,
        Number(
            (subtotal.value - discountAmount.value + taxAmount.value).toFixed(
                2,
            ),
        ),
    ),
);

const changeAmount = computed(() =>
    Math.max(
        0,
        Number((Number(form.paid_amount || 0) - grandTotal.value).toFixed(2)),
    ),
);

const dueAmount = computed(() =>
    Math.max(
        0,
        Number((grandTotal.value - Number(form.paid_amount || 0)).toFixed(2)),
    ),
);

const setExactCash = () => {
    form.paid_amount = grandTotal.value;
};

const customerModalOpen = ref(false);
const customerForm = useForm({
    name: '',
    phone: '',
    address: '',
    is_active: true,
});

const openQuickCustomer = () => {
    customerForm.reset();
    customerForm.clearErrors();
    customerForm.is_active = true;
    customerModalOpen.value = true;
};

const submitQuickCustomer = () => {
    const previousIds = new Set(props.customers.map((c) => c.id));
    customerForm.post('/customers', {
        preserveState: true,
        preserveScroll: true,
        onSuccess: () => {
            customerModalOpen.value = false;
            const created = props.customers.find((c) => !previousIds.has(c.id));
            if (created) {
                form.customer_id = String(created.id);
            }
        },
    });
};

const submitSale = () => {
    if (cart.value.length === 0) {
        return;
    }

    form.transform((data) => ({
        ...data,
        branch_id: props.activeBranchId,
        customer_id: data.customer_id ? Number(data.customer_id) : null,
        items: cart.value.map((item) => ({
            product_variant_id: item.product_variant_id,
            quantity: item.quantity,
        })),
    })).post('/pos');
};
</script>

<template>
    <Head :title="t('pos.title')" />

    <div
        class="grid h-full grid-cols-1 gap-4 p-4 lg:grid-cols-12 lg:gap-6 lg:p-6"
    >
        <div class="flex flex-col gap-4 lg:col-span-7 xl:col-span-8">
            <div class="relative">
                <Search
                    class="pointer-events-none absolute top-2.5 left-3 size-4 text-muted-foreground"
                />
                <Input
                    v-model="search"
                    class="h-10 pl-9"
                    :placeholder="t('pos.scanPlaceholder')"
                    @keydown.enter.prevent="handleScanEnter"
                />
            </div>

            <div class="flex flex-wrap gap-1.5">
                <Button
                    type="button"
                    size="sm"
                    :variant="
                        selectedCategory === 'all' ? 'default' : 'outline'
                    "
                    @click="selectedCategory = 'all'"
                >
                    {{ t('pos.allCategories') }}
                </Button>
                <Button
                    v-for="cat in categories"
                    :key="cat.id"
                    type="button"
                    size="sm"
                    :variant="
                        selectedCategory === String(cat.id)
                            ? 'default'
                            : 'outline'
                    "
                    @click="selectedCategory = String(cat.id)"
                >
                    {{ cat.name }}
                </Button>
            </div>

            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-4">
                <button
                    v-for="v in filteredVariants"
                    :key="v.id"
                    type="button"
                    class="flex cursor-pointer flex-col justify-between rounded-lg border border-border bg-card p-3 text-left transition-colors hover:border-primary"
                    @click="addToCart(v)"
                >
                    <div>
                        <img
                            v-if="v.product?.image_path"
                            :src="`/storage/${v.product.image_path}`"
                            :alt="v.product?.name"
                            class="mb-2 h-24 w-full rounded border border-border object-cover"
                        />
                        <div
                            class="line-clamp-2 text-sm font-medium text-foreground"
                        >
                            {{ v.product?.name }}
                        </div>
                        <div
                            v-if="v.name !== 'Default'"
                            class="text-xs text-muted-foreground"
                        >
                            {{ v.name }}
                        </div>
                    </div>

                    <div class="mt-3 flex items-center justify-between gap-1">
                        <MoneyText
                            :amount="v.selling_price"
                            class="text-sm font-semibold text-primary"
                        />
                        <Badge
                            :variant="
                                stockOf(v) > 0 ? 'secondary' : 'destructive'
                            "
                            class="text-[11px]"
                        >
                            {{ stockOf(v) }}
                            {{ v.product?.unit?.short_name || '' }}
                        </Badge>
                    </div>
                </button>
            </div>
        </div>

        <Card class="flex flex-col lg:col-span-5 xl:col-span-4">
            <CardHeader class="border-b border-border pb-3">
                <CardTitle class="flex items-center justify-between text-base">
                    <span class="flex items-center gap-2">
                        <ShoppingBag class="size-4" />
                        {{ t('pos.cart') }} ({{ cart.length }})
                    </span>
                    <Button
                        v-if="cart.length > 0"
                        type="button"
                        variant="ghost"
                        size="sm"
                        class="h-7 text-xs text-destructive"
                        @click="cart = []"
                    >
                        Clear
                    </Button>
                </CardTitle>
            </CardHeader>

            <CardContent class="flex flex-1 flex-col gap-4 pt-4">
                <div class="flex items-center gap-1.5">
                    <Select v-model="form.customer_id">
                        <SelectTrigger class="flex-1">
                            <SelectValue :placeholder="t('pos.walkIn')" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem
                                v-for="c in customers"
                                :key="c.id"
                                :value="String(c.id)"
                            >
                                {{ c.name }} ({{ c.phone || 'No phone' }})
                            </SelectItem>
                        </SelectContent>
                    </Select>
                    <Button
                        type="button"
                        variant="outline"
                        size="icon"
                        :title="t('customers.add')"
                        @click="openQuickCustomer"
                    >
                        <UserPlus class="size-4" />
                    </Button>
                </div>
                <p
                    v-if="form.errors.customer_id"
                    class="text-xs text-destructive"
                >
                    {{ form.errors.customer_id }}
                </p>

                <div
                    v-if="cart.length === 0"
                    class="flex flex-1 items-center justify-center py-10 text-center text-sm text-muted-foreground"
                >
                    {{ t('pos.emptyCart') }}
                </div>

                <div
                    v-else
                    class="flex max-h-64 flex-col divide-y divide-border overflow-y-auto"
                >
                    <div
                        v-for="(item, idx) in cart"
                        :key="item.product_variant_id"
                        class="flex items-center justify-between gap-2 py-2.5"
                    >
                        <div class="min-w-0 flex-1">
                            <div class="truncate text-sm font-medium">
                                {{ item.name }}
                            </div>
                            <MoneyText
                                :amount="item.unit_price"
                                class="text-xs text-muted-foreground"
                            />
                        </div>
                        <div class="flex items-center gap-1">
                            <Button
                                type="button"
                                variant="outline"
                                size="icon-sm"
                                class="size-7"
                                @click="updateQty(idx, -1)"
                            >
                                <Minus class="size-3" />
                            </Button>
                            <span
                                class="w-8 text-center text-sm tabular-nums"
                                >{{ item.quantity }}</span
                            >
                            <Button
                                type="button"
                                variant="outline"
                                size="icon-sm"
                                class="size-7"
                                @click="updateQty(idx, 1)"
                            >
                                <Plus class="size-3" />
                            </Button>
                            <Button
                                type="button"
                                variant="ghost"
                                size="icon-sm"
                                class="size-7 text-destructive"
                                @click="cart.splice(idx, 1)"
                            >
                                <Trash2 class="size-3.5" />
                            </Button>
                        </div>
                    </div>
                </div>

                <div class="space-y-2 border-t border-border pt-3 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-muted-foreground">{{
                            t('pos.subtotal')
                        }}</span>
                        <MoneyText :amount="subtotal" />
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-muted-foreground">{{
                            t('pos.discount')
                        }}</span>
                        <div class="flex items-center gap-1.5">
                            <Select v-model="form.discount_type">
                                <SelectTrigger class="h-8 w-16 text-xs">
                                    <SelectValue />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="fixed">৳</SelectItem>
                                    <SelectItem value="percent">%</SelectItem>
                                </SelectContent>
                            </Select>
                            <Input
                                v-model="form.discount_value"
                                type="number"
                                step="0.01"
                                min="0"
                                class="h-8 w-24 text-right tabular-nums"
                            />
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-muted-foreground">{{
                            t('pos.vat')
                        }}</span>
                        <MoneyText :amount="taxAmount" />
                    </div>
                    <div
                        class="flex items-center justify-between border-t border-border pt-2 text-base font-semibold"
                    >
                        <span>{{ t('pos.total') }}</span>
                        <MoneyText :amount="grandTotal" />
                    </div>
                </div>

                <div
                    class="grid gap-3 border-t border-border pt-3 sm:grid-cols-2"
                >
                    <Select v-model="form.payment_method">
                        <SelectTrigger><SelectValue /></SelectTrigger>
                        <SelectContent>
                            <SelectItem value="cash">Cash</SelectItem>
                            <SelectItem value="bkash">bKash</SelectItem>
                            <SelectItem value="nagad">Nagad</SelectItem>
                            <SelectItem value="rocket">Rocket</SelectItem>
                            <SelectItem value="card">Card</SelectItem>
                        </SelectContent>
                    </Select>

                    <div class="flex gap-1.5">
                        <Input
                            v-model="form.paid_amount"
                            type="number"
                            step="0.01"
                            min="0"
                            class="text-right tabular-nums"
                            :placeholder="t('pos.paid')"
                        />
                        <Button
                            type="button"
                            variant="outline"
                            size="sm"
                            @click="setExactCash"
                        >
                            Exact
                        </Button>
                    </div>
                </div>

                <div class="flex items-center justify-between text-sm">
                    <span class="text-muted-foreground">{{
                        dueAmount > 0 ? t('pos.due') : t('pos.change')
                    }}</span>
                    <MoneyText
                        :amount="dueAmount > 0 ? dueAmount : changeAmount"
                        :tone="dueAmount > 0 ? 'negative' : 'positive'"
                        class="font-semibold"
                    />
                </div>
            </CardContent>

            <CardFooter class="border-t border-border pt-4">
                <Button
                    type="button"
                    class="h-11 w-full text-base"
                    :disabled="form.processing || cart.length === 0"
                    @click="submitSale"
                >
                    <Spinner v-if="form.processing" />
                    {{ t('pos.completeSale') }}
                </Button>
            </CardFooter>
        </Card>

        <Dialog v-model:open="customerModalOpen">
            <DialogContent class="sm:max-w-sm">
                <DialogHeader>
                    <DialogTitle>{{ t('customers.add') }}</DialogTitle>
                </DialogHeader>
                <form class="grid gap-4" @submit.prevent="submitQuickCustomer">
                    <FormField
                        :label="t('staff.name')"
                        :error="customerForm.errors.name"
                        required
                    >
                        <Input v-model="customerForm.name" required />
                    </FormField>
                    <FormField
                        :label="t('staff.phone')"
                        :error="customerForm.errors.phone"
                    >
                        <Input
                            v-model="customerForm.phone"
                            placeholder="017XXXXXXXX"
                        />
                    </FormField>
                    <FormField
                        :label="t('branches.address')"
                        :error="customerForm.errors.address"
                    >
                        <Input v-model="customerForm.address" />
                    </FormField>
                    <DialogFooter>
                        <Button
                            type="button"
                            variant="outline"
                            @click="customerModalOpen = false"
                        >
                            {{ t('common.cancel') }}
                        </Button>
                        <Button
                            type="submit"
                            :disabled="customerForm.processing"
                        >
                            <Spinner v-if="customerForm.processing" />
                            {{ t('common.save') }}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    </div>
</template>
