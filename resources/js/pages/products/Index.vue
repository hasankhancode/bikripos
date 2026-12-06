<script setup>
import { ref, watch } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Pencil, Plus, Search, Trash2 } from '@lucide/vue';
import CatalogTabs from '@/components/CatalogTabs.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { Checkbox } from '@/components/ui/checkbox';
import { ConfirmDialog } from '@/components/ui/confirm-dialog';
import {
    Dialog,
    DialogContent,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { FormField } from '@/components/ui/form-field';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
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
    TableEmpty,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import { useI18n } from '@/composables/useI18n';

const props = defineProps({
    products: { type: Object, required: true },
    categories: { type: Array, default: () => [] },
    brands: { type: Array, default: () => [] },
    units: { type: Array, default: () => [] },
    filters: { type: Object, default: () => ({ search: '', category_id: '' }) },
    canManage: { type: Boolean, default: false },
});

const { t } = useI18n();

const search = ref(props.filters.search ?? '');
const categoryFilter = ref(props.filters.category_id ?? '');

const applyFilters = () => {
    router.get(
        '/products',
        {
            search: search.value || undefined,
            category_id: categoryFilter.value || undefined,
        },
        { preserveState: true, replace: true },
    );
};

let searchTimer = null;
watch(search, () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(applyFilters, 300);
});

const modalOpen = ref(false);
const editing = ref(null);
const deleteTarget = ref(null);
const deleting = ref(false);
const previewUrl = ref(null);

const emptyVariant = () => ({
    id: null,
    name: 'Default',
    sku: '',
    barcode: '',
    cost_price: 0,
    selling_price: 0,
    wholesale_price: '',
    opening_stock: 0,
});

const form = useForm({
    name: '',
    category_id: '',
    brand_id: '',
    unit_id: '',
    sku: '',
    barcode: '',
    tax_rate: 0,
    alert_quantity: 5,
    image: null,
    is_active: true,
    variants: [emptyVariant()],
});

const openCreate = () => {
    editing.value = null;
    previewUrl.value = null;
    form.reset();
    form.clearErrors();
    form.unit_id = props.units[0] ? String(props.units[0].id) : '';
    form.tax_rate = 0;
    form.alert_quantity = 5;
    form.image = null;
    form.is_active = true;
    form.variants = [emptyVariant()];
    modalOpen.value = true;
};

const openEdit = (product) => {
    editing.value = product;
    previewUrl.value = product.image_path
        ? `/storage/${product.image_path}`
        : null;
    form.clearErrors();
    form.name = product.name;
    form.category_id = product.category_id ? String(product.category_id) : '';
    form.brand_id = product.brand_id ? String(product.brand_id) : '';
    form.unit_id = product.unit_id ? String(product.unit_id) : '';
    form.sku = product.sku ?? '';
    form.barcode = product.barcode ?? '';
    form.tax_rate = Number(product.tax_rate ?? 0);
    form.alert_quantity = Number(product.alert_quantity ?? 5);
    form.image = null;
    form.is_active = Boolean(product.is_active);
    form.variants = (product.variants ?? []).map((v) => ({
        id: v.id,
        name: v.name,
        sku: v.sku ?? '',
        barcode: v.barcode ?? '',
        cost_price: Number(v.cost_price ?? 0),
        selling_price: Number(v.selling_price ?? 0),
        wholesale_price:
            v.wholesale_price !== null ? Number(v.wholesale_price) : '',
        opening_stock: 0,
    }));
    if (form.variants.length === 0) {
        form.variants = [emptyVariant()];
    }
    modalOpen.value = true;
};

const addVariant = () => {
    form.variants.push({
        ...emptyVariant(),
        name: '',
    });
};

const removeVariant = (idx) => {
    if (form.variants.length > 1) {
        form.variants.splice(idx, 1);
    }
};

const onImageChange = (event) => {
    const file = event.target.files?.[0] ?? null;
    form.image = file;
    if (file) {
        previewUrl.value = URL.createObjectURL(file);
    }
};

const submit = () => {
    const baseTransform = (data) => ({
        ...data,
        category_id: data.category_id ? Number(data.category_id) : null,
        brand_id: data.brand_id ? Number(data.brand_id) : null,
        unit_id: data.unit_id ? Number(data.unit_id) : null,
        variants: data.variants.map((v) => ({
            ...v,
            wholesale_price:
                v.wholesale_price === '' ? null : Number(v.wholesale_price),
        })),
    });

    if (editing.value) {
        form.transform((data) => ({
            ...baseTransform(data),
            _method: 'put',
        })).post(`/products/${editing.value.id}`, {
            preserveScroll: true,
            forceFormData: true,
            onSuccess: () => {
                modalOpen.value = false;
            },
        });
        return;
    }

    form.transform(baseTransform).post('/products', {
        preserveScroll: true,
        forceFormData: true,
        onSuccess: () => {
            modalOpen.value = false;
        },
    });
};

const confirmDelete = () => {
    if (!deleteTarget.value) {
        return;
    }
    deleting.value = true;
    router.delete(`/products/${deleteTarget.value.id}`, {
        preserveScroll: true,
        onFinish: () => {
            deleting.value = false;
            deleteTarget.value = null;
        },
    });
};

const branchStockTotal = (product) => {
    return (product.variants ?? []).reduce((sum, v) => {
        const qty = Number(v.branch_stocks?.[0]?.quantity ?? 0);
        return sum + qty;
    }, 0);
};

const primaryPrice = (product) => {
    return product.variants?.[0]?.selling_price ?? 0;
};
</script>

<template>
    <Head :title="t('catalog.products')" />

    <div class="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
        <PageHeader
            :title="t('catalog.products')"
            :description="t('catalog.productsSubtitle')"
        >
            <template v-if="canManage" #actions>
                <Button type="button" @click="openCreate">
                    <Plus class="size-4" />
                    {{ t('catalog.addProduct') }}
                </Button>
            </template>
        </PageHeader>

        <CatalogTabs />

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <div class="relative flex-1">
                <Search
                    class="pointer-events-none absolute top-2.5 left-3 size-4 text-muted-foreground"
                />
                <Input
                    v-model="search"
                    class="pl-9"
                    :placeholder="`${t('common.search')} (Name, SKU, Barcode)...`"
                />
            </div>
            <div class="w-full sm:w-52">
                <Select
                    :model-value="categoryFilter || 'all'"
                    @update:model-value="
                        (v) => {
                            categoryFilter = v === 'all' ? '' : v;
                            applyFilters();
                        }
                    "
                >
                    <SelectTrigger>
                        <SelectValue :placeholder="t('catalog.category')" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="all">All Categories</SelectItem>
                        <SelectItem
                            v-for="cat in categories"
                            :key="cat.id"
                            :value="String(cat.id)"
                        >
                            {{ cat.name }}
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
                            <TableHead>{{ t('catalog.category') }}</TableHead>
                            <TableHead>{{ t('catalog.barcode') }}</TableHead>
                            <TableHead numeric>{{
                                t('catalog.sellingPrice')
                            }}</TableHead>
                            <TableHead numeric>{{
                                t('catalog.stock')
                            }}</TableHead>
                            <TableHead>{{ t('common.status') }}</TableHead>
                            <TableHead v-if="canManage" align="right">{{
                                t('common.actions')
                            }}</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableEmpty
                            v-if="products.data.length === 0"
                            :colspan="canManage ? 7 : 6"
                            :message="t('common.noRecords')"
                        />
                        <TableRow
                            v-for="product in products.data"
                            :key="product.id"
                        >
                            <TableCell>
                                <div class="flex items-center gap-2.5">
                                    <img
                                        v-if="product.image_path"
                                        :src="`/storage/${product.image_path}`"
                                        :alt="product.name"
                                        class="size-9 shrink-0 rounded border border-border object-cover"
                                    />
                                    <div>
                                        <div class="font-medium">
                                            {{ product.name }}
                                        </div>
                                        <div
                                            v-if="product.has_variants"
                                            class="text-xs text-muted-foreground"
                                        >
                                            {{ product.variants.length }}
                                            variants
                                        </div>
                                    </div>
                                </div>
                            </TableCell>
                            <TableCell class="text-muted-foreground">
                                {{ product.category?.name || '—' }}
                            </TableCell>
                            <TableCell
                                class="text-muted-foreground tabular-nums"
                            >
                                {{
                                    product.variants?.[0]?.barcode ||
                                    product.barcode ||
                                    '—'
                                }}
                            </TableCell>
                            <TableCell numeric>
                                <MoneyText :amount="primaryPrice(product)" />
                            </TableCell>
                            <TableCell numeric>
                                <span
                                    :class="
                                        branchStockTotal(product) <=
                                        Number(product.alert_quantity)
                                            ? 'font-medium text-destructive'
                                            : ''
                                    "
                                >
                                    {{ branchStockTotal(product) }}
                                    {{ product.unit?.short_name || '' }}
                                </span>
                            </TableCell>
                            <TableCell>
                                <Badge
                                    :variant="
                                        product.is_active
                                            ? 'default'
                                            : 'secondary'
                                    "
                                >
                                    {{
                                        product.is_active
                                            ? t('common.active')
                                            : t('common.inactive')
                                    }}
                                </Badge>
                            </TableCell>
                            <TableCell v-if="canManage" align="right">
                                <div class="inline-flex items-center gap-1">
                                    <Button
                                        type="button"
                                        variant="ghost"
                                        size="icon-sm"
                                        @click="openEdit(product)"
                                    >
                                        <Pencil class="size-4" />
                                    </Button>
                                    <Button
                                        type="button"
                                        variant="ghost"
                                        size="icon-sm"
                                        class="text-destructive hover:text-destructive"
                                        @click="deleteTarget = product"
                                    >
                                        <Trash2 class="size-4" />
                                    </Button>
                                </div>
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </CardContent>
        </Card>

        <Dialog v-model:open="modalOpen">
            <DialogContent class="max-h-[90vh] overflow-y-auto sm:max-w-2xl">
                <DialogHeader>
                    <DialogTitle>
                        {{
                            editing
                                ? t('catalog.editProduct')
                                : t('catalog.addProduct')
                        }}
                    </DialogTitle>
                </DialogHeader>

                <form class="grid gap-4" @submit.prevent="submit">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <FormField
                            :label="t('catalog.productName')"
                            for-id="prod-name"
                            :error="form.errors.name"
                            required
                            class="sm:col-span-2"
                        >
                            <Input
                                id="prod-name"
                                v-model="form.name"
                                required
                            />
                        </FormField>

                        <FormField
                            :label="t('catalog.category')"
                            :error="form.errors.category_id"
                        >
                            <Select v-model="form.category_id">
                                <SelectTrigger>
                                    <SelectValue
                                        placeholder="Select category"
                                    />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem
                                        v-for="cat in categories"
                                        :key="cat.id"
                                        :value="String(cat.id)"
                                    >
                                        {{ cat.name }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </FormField>

                        <FormField
                            :label="t('catalog.brand')"
                            :error="form.errors.brand_id"
                        >
                            <Select v-model="form.brand_id">
                                <SelectTrigger>
                                    <SelectValue placeholder="Select brand" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem
                                        v-for="brand in brands"
                                        :key="brand.id"
                                        :value="String(brand.id)"
                                    >
                                        {{ brand.name }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </FormField>

                        <FormField
                            :label="t('catalog.unit')"
                            :error="form.errors.unit_id"
                        >
                            <Select v-model="form.unit_id">
                                <SelectTrigger>
                                    <SelectValue placeholder="Select unit" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem
                                        v-for="u in units"
                                        :key="u.id"
                                        :value="String(u.id)"
                                    >
                                        {{ u.name }} ({{ u.short_name }})
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </FormField>

                        <FormField
                            :label="t('catalog.alertQty')"
                            :error="form.errors.alert_quantity"
                            required
                        >
                            <Input
                                v-model="form.alert_quantity"
                                type="number"
                                step="0.001"
                                min="0"
                                required
                            />
                        </FormField>

                        <FormField
                            :label="t('catalog.taxRate')"
                            :error="form.errors.tax_rate"
                            required
                        >
                            <Input
                                v-model="form.tax_rate"
                                type="number"
                                step="0.01"
                                min="0"
                                max="100"
                                required
                            />
                        </FormField>

                        <FormField
                            label="Product Image (Optional)"
                            for-id="prod-image"
                            :error="form.errors.image"
                            class="sm:col-span-2"
                        >
                            <div class="flex items-center gap-3">
                                <img
                                    v-if="previewUrl"
                                    :src="previewUrl"
                                    alt="Product preview"
                                    class="size-12 rounded border border-border object-cover"
                                />
                                <Input
                                    id="prod-image"
                                    type="file"
                                    accept="image/png,image/jpeg,image/webp"
                                    @change="onImageChange"
                                />
                            </div>
                        </FormField>

                        <Label
                            for="prod-active"
                            class="flex items-center gap-2 self-end pb-2 text-sm font-normal"
                        >
                            <Checkbox
                                id="prod-active"
                                v-model="form.is_active"
                            />
                            <span>{{ t('common.active') }}</span>
                        </Label>
                    </div>

                    <div class="space-y-3 border-t border-border pt-4">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-semibold">{{
                                t('catalog.variants')
                            }}</span>
                            <Button
                                type="button"
                                variant="outline"
                                size="sm"
                                @click="addVariant"
                            >
                                <Plus class="size-3.5" />
                                {{ t('catalog.addVariant') }}
                            </Button>
                        </div>

                        <div
                            v-for="(variant, idx) in form.variants"
                            :key="idx"
                            class="grid gap-3 rounded-md border border-border p-3 sm:grid-cols-3"
                        >
                            <FormField
                                :label="t('catalog.variantName')"
                                :error="form.errors[`variants.${idx}.name`]"
                                required
                            >
                                <Input
                                    v-model="variant.name"
                                    placeholder="Default / 500ml"
                                    required
                                />
                            </FormField>

                            <FormField
                                :label="t('catalog.barcode')"
                                :error="form.errors[`variants.${idx}.barcode`]"
                                hint="Auto-generated if empty"
                            >
                                <Input
                                    v-model="variant.barcode"
                                    placeholder="Auto"
                                />
                            </FormField>

                            <FormField
                                :label="t('catalog.sku')"
                                :error="form.errors[`variants.${idx}.sku`]"
                            >
                                <Input v-model="variant.sku" />
                            </FormField>

                            <FormField
                                :label="t('catalog.costPrice')"
                                :error="
                                    form.errors[`variants.${idx}.cost_price`]
                                "
                                required
                            >
                                <Input
                                    v-model="variant.cost_price"
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    required
                                />
                            </FormField>

                            <FormField
                                :label="t('catalog.sellingPrice')"
                                :error="
                                    form.errors[`variants.${idx}.selling_price`]
                                "
                                required
                            >
                                <Input
                                    v-model="variant.selling_price"
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    required
                                />
                            </FormField>

                            <FormField
                                v-if="!editing"
                                :label="t('catalog.openingStock')"
                                :error="
                                    form.errors[`variants.${idx}.opening_stock`]
                                "
                            >
                                <Input
                                    v-model="variant.opening_stock"
                                    type="number"
                                    step="0.001"
                                    min="0"
                                />
                            </FormField>

                            <div
                                v-if="form.variants.length > 1"
                                class="flex justify-end sm:col-span-3"
                            >
                                <Button
                                    type="button"
                                    variant="ghost"
                                    size="sm"
                                    class="text-destructive hover:text-destructive"
                                    @click="removeVariant(idx)"
                                >
                                    Remove variant
                                </Button>
                            </div>
                        </div>
                    </div>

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

        <ConfirmDialog
            :open="Boolean(deleteTarget)"
            :title="t('common.delete')"
            description="Are you sure you want to delete this product?"
            :confirm-label="t('common.delete')"
            :cancel-label="t('common.cancel')"
            :processing="deleting"
            @update:open="
                (v) => {
                    if (!v) deleteTarget = null;
                }
            "
            @confirm="confirmDelete"
        />
    </div>
</template>
