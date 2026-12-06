<script setup>
import { computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Plus, Trash2 } from '@lucide/vue';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardFooter,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { FormField } from '@/components/ui/form-field';
import { Input } from '@/components/ui/input';
import { MoneyText } from '@/components/ui/money';
import { PageHeader } from '@/components/ui/page-header';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { Spinner } from '@/components/ui/spinner';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import { Textarea } from '@/components/ui/textarea';
import { useI18n } from '@/composables/useI18n';

const props = defineProps({
    suppliers: { type: Array, default: () => [] },
    branches: { type: Array, default: () => [] },
    variants: { type: Array, default: () => [] },
    defaultBranchId: { type: [Number, String], default: null },
});

const { t } = useI18n();

const firstVariant = props.variants[0] ?? null;

const form = useForm({
    branch_id: props.defaultBranchId
        ? String(props.defaultBranchId)
        : props.branches[0]
          ? String(props.branches[0].id)
          : '',
    supplier_id: '',
    purchase_date: new Date().toISOString().slice(0, 10),
    discount_amount: 0,
    tax_amount: 0,
    paid_amount: 0,
    payment_method: 'cash',
    note: '',
    items: firstVariant
        ? [
              {
                  product_variant_id: String(firstVariant.id),
                  quantity: 1,
                  unit_cost: Number(firstVariant.cost_price ?? 0),
              },
          ]
        : [],
});

const subtotal = computed(() =>
    form.items.reduce(
        (sum, item) =>
            sum + Number(item.quantity || 0) * Number(item.unit_cost || 0),
        0,
    ),
);

const grandTotal = computed(() =>
    Math.max(
        0,
        subtotal.value -
            Number(form.discount_amount || 0) +
            Number(form.tax_amount || 0),
    ),
);

const dueAmount = computed(() =>
    Math.max(0, grandTotal.value - Number(form.paid_amount || 0)),
);

const addItem = () => {
    const v = props.variants[0];
    if (!v) {
        return;
    }
    form.items.push({
        product_variant_id: String(v.id),
        quantity: 1,
        unit_cost: Number(v.cost_price ?? 0),
    });
};

const onVariantChange = (idx, variantId) => {
    form.items[idx].product_variant_id = variantId;
    const found = props.variants.find(
        (v) => String(v.id) === String(variantId),
    );
    if (found) {
        form.items[idx].unit_cost = Number(found.cost_price ?? 0);
    }
};

const removeItem = (idx) => {
    if (form.items.length > 1) {
        form.items.splice(idx, 1);
    }
};

const submit = () => {
    form.transform((data) => ({
        ...data,
        branch_id: Number(data.branch_id),
        supplier_id: data.supplier_id ? Number(data.supplier_id) : null,
        items: data.items.map((item) => ({
            ...item,
            product_variant_id: Number(item.product_variant_id),
        })),
    })).post('/purchases');
};
</script>

<template>
    <Head :title="t('purchases.add')" />

    <div class="mx-auto flex w-full max-w-5xl flex-col gap-6 p-4 md:p-6">
        <PageHeader
            :title="t('purchases.add')"
            :description="t('purchases.subtitle')"
        >
            <template #actions>
                <Button variant="outline" as-child>
                    <Link href="/purchases">{{ t('common.back') }}</Link>
                </Button>
            </template>
        </PageHeader>

        <form class="grid gap-6" @submit.prevent="submit">
            <Card>
                <CardContent class="grid gap-4 pt-6 sm:grid-cols-3">
                    <FormField
                        :label="t('purchases.branch')"
                        :error="form.errors.branch_id"
                        required
                    >
                        <Select v-model="form.branch_id">
                            <SelectTrigger><SelectValue /></SelectTrigger>
                            <SelectContent>
                                <SelectItem
                                    v-for="b in branches"
                                    :key="b.id"
                                    :value="String(b.id)"
                                >
                                    {{ b.name }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                    </FormField>

                    <FormField
                        :label="t('purchases.supplier')"
                        :error="form.errors.supplier_id"
                    >
                        <Select v-model="form.supplier_id">
                            <SelectTrigger
                                ><SelectValue placeholder="Walk-in / Direct"
                            /></SelectTrigger>
                            <SelectContent>
                                <SelectItem
                                    v-for="s in suppliers"
                                    :key="s.id"
                                    :value="String(s.id)"
                                >
                                    {{ s.name }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                    </FormField>

                    <FormField
                        :label="t('purchases.date')"
                        :error="form.errors.purchase_date"
                        required
                    >
                        <Input
                            v-model="form.purchase_date"
                            type="date"
                            required
                        />
                    </FormField>
                </CardContent>
            </Card>

            <Card>
                <CardHeader class="flex flex-row items-center justify-between">
                    <CardTitle class="text-base">{{
                        t('catalog.products')
                    }}</CardTitle>
                    <Button
                        type="button"
                        variant="outline"
                        size="sm"
                        @click="addItem"
                    >
                        <Plus class="size-3.5" />
                        {{ t('purchases.addItem') }}
                    </Button>
                </CardHeader>
                <CardContent class="p-0">
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>{{
                                    t('catalog.productName')
                                }}</TableHead>
                                <TableHead class="w-32">{{
                                    t('catalog.quantity')
                                }}</TableHead>
                                <TableHead class="w-36">{{
                                    t('purchases.unitCost')
                                }}</TableHead>
                                <TableHead numeric class="w-36">{{
                                    t('purchases.total')
                                }}</TableHead>
                                <TableHead class="w-12"></TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow
                                v-for="(item, idx) in form.items"
                                :key="idx"
                            >
                                <TableCell>
                                    <Select
                                        :model-value="item.product_variant_id"
                                        @update:model-value="
                                            (v) => onVariantChange(idx, v)
                                        "
                                    >
                                        <SelectTrigger
                                            ><SelectValue
                                                placeholder="Select product"
                                        /></SelectTrigger>
                                        <SelectContent>
                                            <SelectItem
                                                v-for="v in variants"
                                                :key="v.id"
                                                :value="String(v.id)"
                                            >
                                                {{ v.product?.name }}
                                                <template
                                                    v-if="v.name !== 'Default'"
                                                >
                                                    — {{ v.name }}</template
                                                >
                                            </SelectItem>
                                        </SelectContent>
                                    </Select>
                                </TableCell>
                                <TableCell>
                                    <Input
                                        v-model="item.quantity"
                                        type="number"
                                        step="0.001"
                                        min="0.001"
                                        required
                                    />
                                </TableCell>
                                <TableCell>
                                    <Input
                                        v-model="item.unit_cost"
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        required
                                    />
                                </TableCell>
                                <TableCell numeric>
                                    <MoneyText
                                        :amount="
                                            Number(item.quantity || 0) *
                                            Number(item.unit_cost || 0)
                                        "
                                    />
                                </TableCell>
                                <TableCell>
                                    <Button
                                        v-if="form.items.length > 1"
                                        type="button"
                                        variant="ghost"
                                        size="icon-sm"
                                        class="text-destructive"
                                        @click="removeItem(idx)"
                                    >
                                        <Trash2 class="size-4" />
                                    </Button>
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </CardContent>
            </Card>

            <Card>
                <CardContent class="grid gap-4 pt-6 sm:grid-cols-2">
                    <div class="grid gap-4">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <FormField
                                :label="t('purchases.discount')"
                                :error="form.errors.discount_amount"
                            >
                                <Input
                                    v-model="form.discount_amount"
                                    type="number"
                                    step="0.01"
                                    min="0"
                                />
                            </FormField>
                            <FormField
                                :label="t('purchases.tax')"
                                :error="form.errors.tax_amount"
                            >
                                <Input
                                    v-model="form.tax_amount"
                                    type="number"
                                    step="0.01"
                                    min="0"
                                />
                            </FormField>
                        </div>
                        <FormField
                            :label="t('catalog.note')"
                            :error="form.errors.note"
                        >
                            <Textarea v-model="form.note" rows="2" />
                        </FormField>
                    </div>

                    <div class="grid gap-3 rounded-md border border-border p-4">
                        <div class="flex justify-between text-sm">
                            <span class="text-muted-foreground">Subtotal</span>
                            <MoneyText :amount="subtotal" />
                        </div>
                        <div
                            class="flex justify-between text-base font-semibold"
                        >
                            <span>{{ t('purchases.total') }}</span>
                            <MoneyText :amount="grandTotal" />
                        </div>

                        <div
                            class="grid gap-3 border-t border-border pt-3 sm:grid-cols-2"
                        >
                            <FormField
                                :label="t('suppliers.method')"
                                :error="form.errors.payment_method"
                            >
                                <Select v-model="form.payment_method">
                                    <SelectTrigger
                                        ><SelectValue
                                    /></SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="cash"
                                            >Cash</SelectItem
                                        >
                                        <SelectItem value="bkash"
                                            >bKash</SelectItem
                                        >
                                        <SelectItem value="nagad"
                                            >Nagad</SelectItem
                                        >
                                        <SelectItem value="rocket"
                                            >Rocket</SelectItem
                                        >
                                        <SelectItem value="bank"
                                            >Bank</SelectItem
                                        >
                                    </SelectContent>
                                </Select>
                            </FormField>
                            <FormField
                                :label="t('purchases.paid')"
                                :error="form.errors.paid_amount"
                            >
                                <Input
                                    v-model="form.paid_amount"
                                    type="number"
                                    step="0.01"
                                    min="0"
                                />
                            </FormField>
                        </div>

                        <div class="flex justify-between text-sm">
                            <span class="text-muted-foreground">{{
                                t('purchases.due')
                            }}</span>
                            <MoneyText
                                :amount="dueAmount"
                                :tone="dueAmount > 0 ? 'negative' : 'muted'"
                            />
                        </div>
                    </div>
                </CardContent>

                <CardFooter
                    class="flex justify-end border-t border-border pt-4"
                >
                    <Button
                        type="submit"
                        :disabled="form.processing || form.items.length === 0"
                    >
                        <Spinner v-if="form.processing" />
                        {{ t('common.save') }}
                    </Button>
                </CardFooter>
            </Card>
        </form>
    </div>
</template>
