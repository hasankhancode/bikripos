<script setup>
import { ref, watch } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { ArrowUpDown, Search } from '@lucide/vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import {
    Dialog,
    DialogContent,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { FormField } from '@/components/ui/form-field';
import { Input } from '@/components/ui/input';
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
    TableEmpty,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import { useI18n } from '@/composables/useI18n';

const props = defineProps({
    variants: { type: Object, required: true },
    movements: { type: Array, default: () => [] },
    branches: { type: Array, default: () => [] },
    activeBranchId: { type: Number, required: true },
    filters: { type: Object, default: () => ({ search: '' }) },
    canManage: { type: Boolean, default: false },
});

const { t } = useI18n();

const search = ref(props.filters.search ?? '');
const branchFilter = ref(String(props.activeBranchId));

const applyFilters = () => {
    router.get(
        '/inventory',
        {
            search: search.value || undefined,
            branch_id: branchFilter.value,
        },
        { preserveState: true, replace: true },
    );
};

let timer = null;
watch(search, () => {
    clearTimeout(timer);
    timer = setTimeout(applyFilters, 300);
});

const modalOpen = ref(false);
const selectedVariant = ref(null);

const form = useForm({
    branch_id: String(props.activeBranchId),
    product_variant_id: '',
    type: 'add',
    quantity: 1,
    note: '',
});

const openAdjust = (variant) => {
    selectedVariant.value = variant;
    form.clearErrors();
    form.branch_id = branchFilter.value;
    form.product_variant_id = String(variant.id);
    form.type = 'add';
    form.quantity = 1;
    form.note = '';
    modalOpen.value = true;
};

const submit = () => {
    form.transform((data) => ({
        ...data,
        branch_id: Number(data.branch_id),
        product_variant_id: Number(data.product_variant_id),
    })).post('/inventory/adjust', {
        preserveScroll: true,
        onSuccess: () => {
            modalOpen.value = false;
        },
    });
};

const currentQty = (variant) =>
    Number(variant.branch_stocks?.[0]?.quantity ?? 0);
</script>

<template>
    <Head :title="t('catalog.inventory')" />

    <div class="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
        <PageHeader
            :title="t('catalog.inventory')"
            :description="t('catalog.inventorySubtitle')"
        />

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <div class="relative flex-1">
                <Search
                    class="pointer-events-none absolute top-2.5 left-3 size-4 text-muted-foreground"
                />
                <Input
                    v-model="search"
                    class="pl-9"
                    :placeholder="`${t('common.search')}...`"
                />
            </div>
            <div class="w-full sm:w-56">
                <Select
                    :model-value="branchFilter"
                    @update:model-value="
                        (v) => {
                            branchFilter = v;
                            applyFilters();
                        }
                    "
                >
                    <SelectTrigger>
                        <SelectValue />
                    </SelectTrigger>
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
            </div>
        </div>

        <Card>
            <CardContent class="p-0">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>{{
                                t('catalog.productName')
                            }}</TableHead>
                            <TableHead>{{ t('catalog.barcode') }}</TableHead>
                            <TableHead numeric>{{
                                t('catalog.stock')
                            }}</TableHead>
                            <TableHead numeric>{{
                                t('catalog.alertQty')
                            }}</TableHead>
                            <TableHead v-if="canManage" align="right">{{
                                t('common.actions')
                            }}</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableEmpty
                            v-if="variants.data.length === 0"
                            :colspan="canManage ? 5 : 4"
                            :message="t('common.noRecords')"
                        />
                        <TableRow
                            v-for="variant in variants.data"
                            :key="variant.id"
                        >
                            <TableCell>
                                <div class="font-medium">
                                    {{ variant.product?.name }}
                                </div>
                                <div
                                    v-if="variant.name !== 'Default'"
                                    class="text-xs text-muted-foreground"
                                >
                                    {{ variant.name }}
                                </div>
                            </TableCell>
                            <TableCell
                                class="text-muted-foreground tabular-nums"
                            >
                                {{ variant.barcode || '—' }}
                            </TableCell>
                            <TableCell numeric>
                                <span
                                    :class="
                                        currentQty(variant) <=
                                        Number(
                                            variant.product?.alert_quantity ??
                                                0,
                                        )
                                            ? 'font-semibold text-destructive'
                                            : 'font-medium'
                                    "
                                >
                                    {{ currentQty(variant) }}
                                    {{
                                        variant.product?.unit?.short_name || ''
                                    }}
                                </span>
                            </TableCell>
                            <TableCell numeric class="text-muted-foreground">
                                {{ variant.product?.alert_quantity ?? 0 }}
                            </TableCell>
                            <TableCell v-if="canManage" align="right">
                                <Button
                                    type="button"
                                    variant="outline"
                                    size="sm"
                                    @click="openAdjust(variant)"
                                >
                                    <ArrowUpDown class="size-3.5" />
                                    {{ t('catalog.adjustStock') }}
                                </Button>
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </CardContent>
        </Card>

        <Card>
            <CardHeader>
                <CardTitle class="text-base">{{
                    t('catalog.recentMovements')
                }}</CardTitle>
            </CardHeader>
            <CardContent class="p-0">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>{{
                                t('catalog.productName')
                            }}</TableHead>
                            <TableHead>Type</TableHead>
                            <TableHead numeric>Change</TableHead>
                            <TableHead numeric>After</TableHead>
                            <TableHead>By</TableHead>
                            <TableHead>{{ t('catalog.note') }}</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableEmpty
                            v-if="movements.length === 0"
                            :colspan="6"
                            :message="t('common.noRecords')"
                        />
                        <TableRow v-for="m in movements" :key="m.id">
                            <TableCell class="font-medium">
                                {{ m.variant?.product?.name }}
                                <span
                                    v-if="m.variant?.name !== 'Default'"
                                    class="text-xs text-muted-foreground"
                                >
                                    ({{ m.variant?.name }})
                                </span>
                            </TableCell>
                            <TableCell>
                                <Badge variant="secondary" class="capitalize">{{
                                    m.type
                                }}</Badge>
                            </TableCell>
                            <TableCell
                                numeric
                                :class="
                                    Number(m.quantity_change) >= 0
                                        ? 'text-[var(--positive)]'
                                        : 'text-destructive'
                                "
                            >
                                {{ Number(m.quantity_change) >= 0 ? '+' : ''
                                }}{{ m.quantity_change }}
                            </TableCell>
                            <TableCell numeric>{{
                                m.quantity_after
                            }}</TableCell>
                            <TableCell class="text-muted-foreground">{{
                                m.user?.name || '—'
                            }}</TableCell>
                            <TableCell class="text-muted-foreground">{{
                                m.note || '—'
                            }}</TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </CardContent>
        </Card>

        <Dialog v-model:open="modalOpen">
            <DialogContent class="sm:max-w-md">
                <DialogHeader>
                    <DialogTitle>
                        {{ t('catalog.adjustStock') }} —
                        {{ selectedVariant?.product?.name }}
                    </DialogTitle>
                </DialogHeader>
                <form class="grid gap-4" @submit.prevent="submit">
                    <FormField
                        :label="t('catalog.adjustType')"
                        :error="form.errors.type"
                        required
                    >
                        <Select v-model="form.type">
                            <SelectTrigger>
                                <SelectValue />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="add">Add (+)</SelectItem>
                                <SelectItem value="subtract"
                                    >Subtract (-)</SelectItem
                                >
                                <SelectItem value="set"
                                    >Set Exact Qty (=)</SelectItem
                                >
                            </SelectContent>
                        </Select>
                    </FormField>

                    <FormField
                        :label="t('catalog.quantity')"
                        :error="form.errors.quantity"
                        required
                    >
                        <Input
                            v-model="form.quantity"
                            type="number"
                            step="0.001"
                            min="0"
                            required
                        />
                    </FormField>

                    <FormField
                        :label="t('catalog.note')"
                        :error="form.errors.note"
                    >
                        <Input
                            v-model="form.note"
                            placeholder="Damaged / Stock count / Opening"
                        />
                    </FormField>

                    <DialogFooter>
                        <Button
                            type="button"
                            variant="outline"
                            @click="modalOpen = false"
                        >
                            {{ t('common.cancel') }}
                        </Button>
                        <Button type="submit" :disabled="form.processing">
                            <Spinner v-if="form.processing" />
                            {{ t('common.save') }}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    </div>
</template>
