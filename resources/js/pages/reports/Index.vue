<script setup>
import { ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import { Download } from '@lucide/vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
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
    summary: { type: Object, required: true },
    paymentBreakdown: { type: Array, default: () => [] },
    topProducts: { type: Array, default: () => [] },
    branches: { type: Array, default: () => [] },
    filters: { type: Object, required: true },
});

const { t } = useI18n();

const from = ref(props.filters.from);
const to = ref(props.filters.to);
const branchId = ref(props.filters.branch_id || 'all');

const applyFilters = () => {
    router.get(
        '/reports',
        {
            from: from.value,
            to: to.value,
            branch_id: branchId.value === 'all' ? undefined : branchId.value,
        },
        { preserveState: true, replace: true },
    );
};

const exportUrl = () => {
    const params = new URLSearchParams({ from: from.value, to: to.value });
    if (branchId.value !== 'all') {
        params.set('branch_id', branchId.value);
    }
    return `/reports/export?${params.toString()}`;
};
</script>

<template>
    <Head :title="t('reports.title')" />

    <div class="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
        <PageHeader
            :title="t('reports.title')"
            :description="t('reports.subtitle')"
        >
            <template #actions>
                <Button variant="outline" as-child>
                    <a :href="exportUrl()">
                        <Download class="size-4" />
                        {{ t('reports.exportCsv') }}
                    </a>
                </Button>
            </template>
        </PageHeader>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <Input
                v-model="from"
                type="date"
                class="sm:w-44"
                @change="applyFilters"
            />
            <Input
                v-model="to"
                type="date"
                class="sm:w-44"
                @change="applyFilters"
            />
            <div class="sm:w-52">
                <Select
                    :model-value="branchId"
                    @update:model-value="
                        (v) => {
                            branchId = v;
                            applyFilters();
                        }
                    "
                >
                    <SelectTrigger><SelectValue /></SelectTrigger>
                    <SelectContent>
                        <SelectItem value="all">All Branches</SelectItem>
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

        <div
            class="grid grid-cols-1 divide-y divide-border rounded-lg border border-border bg-card sm:grid-cols-2 sm:divide-x sm:divide-y-0 lg:grid-cols-4"
        >
            <div class="p-4 sm:p-5">
                <div class="text-xs font-medium text-muted-foreground">
                    {{ t('reports.grossSales') }} ({{ summary.salesCount }})
                </div>
                <MoneyText
                    :amount="summary.netSales"
                    class="mt-1.5 block text-2xl font-semibold"
                />
            </div>
            <div class="p-4 sm:p-5">
                <div class="text-xs font-medium text-muted-foreground">
                    {{ t('reports.cogs') }}
                </div>
                <MoneyText
                    :amount="summary.cogs"
                    class="mt-1.5 block text-2xl font-semibold"
                />
            </div>
            <div class="p-4 sm:p-5">
                <div class="text-xs font-medium text-muted-foreground">
                    {{ t('nav.expenses') }}
                </div>
                <MoneyText
                    :amount="summary.expenses"
                    tone="negative"
                    class="mt-1.5 block text-2xl font-semibold"
                />
            </div>
            <div class="p-4 sm:p-5">
                <div class="text-xs font-medium text-muted-foreground">
                    {{ t('reports.netProfit') }}
                </div>
                <MoneyText
                    :amount="summary.netProfit"
                    :tone="
                        Number(summary.netProfit) >= 0 ? 'positive' : 'negative'
                    "
                    class="mt-1.5 block text-2xl font-semibold"
                />
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <Card>
                <CardHeader>
                    <CardTitle class="text-base">{{
                        t('reports.paymentMethods')
                    }}</CardTitle>
                </CardHeader>
                <CardContent class="p-0">
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>{{
                                    t('suppliers.method')
                                }}</TableHead>
                                <TableHead numeric>{{
                                    t('suppliers.amount')
                                }}</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableEmpty
                                v-if="paymentBreakdown.length === 0"
                                :colspan="2"
                                :message="t('common.noRecords')"
                            />
                            <TableRow
                                v-for="row in paymentBreakdown"
                                :key="row.method"
                            >
                                <TableCell class="font-medium capitalize">{{
                                    row.method
                                }}</TableCell>
                                <TableCell numeric
                                    ><MoneyText :amount="row.total"
                                /></TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </CardContent>
            </Card>

            <Card>
                <CardHeader>
                    <CardTitle class="text-base">{{
                        t('reports.topProducts')
                    }}</CardTitle>
                </CardHeader>
                <CardContent class="p-0">
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>{{
                                    t('catalog.productName')
                                }}</TableHead>
                                <TableHead numeric>{{
                                    t('catalog.quantity')
                                }}</TableHead>
                                <TableHead numeric>{{
                                    t('pos.total')
                                }}</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableEmpty
                                v-if="topProducts.length === 0"
                                :colspan="3"
                                :message="t('common.noRecords')"
                            />
                            <TableRow
                                v-for="item in topProducts"
                                :key="item.product_name"
                            >
                                <TableCell class="font-medium">{{
                                    item.product_name
                                }}</TableCell>
                                <TableCell numeric>{{
                                    Number(item.qty_sold)
                                }}</TableCell>
                                <TableCell numeric
                                    ><MoneyText :amount="item.revenue"
                                /></TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </CardContent>
            </Card>
        </div>
    </div>
</template>
