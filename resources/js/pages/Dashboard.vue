<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ShoppingCart } from '@lucide/vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import BarChart from '@/components/ui/chart/BarChart.vue';
import { MoneyText } from '@/components/ui/money';
import { PageHeader } from '@/components/ui/page-header';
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

defineProps({
    kpis: { type: Object, required: true },
    salesChart: { type: Array, default: () => [] },
    recentSales: { type: Array, default: () => [] },
    lowStockItems: { type: Array, default: () => [] },
});

const { t } = useI18n();
</script>

<template>
    <Head :title="t('nav.dashboard')" />

    <div class="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
        <PageHeader :title="t('reports.dashboardTitle')">
            <template #actions>
                <Button as-child>
                    <Link href="/pos">
                        <ShoppingCart class="size-4" />
                        {{ t('nav.pos') }}
                    </Link>
                </Button>
            </template>
        </PageHeader>

        <div
            class="grid grid-cols-1 divide-y divide-border rounded-lg border border-border bg-card sm:grid-cols-2 sm:divide-x sm:divide-y-0 lg:grid-cols-4"
        >
            <div class="p-4 sm:p-5">
                <div class="text-xs font-medium text-muted-foreground">
                    {{ t('reports.todaySales') }}
                </div>
                <MoneyText
                    :amount="kpis.todaySales"
                    class="mt-1.5 block text-2xl font-semibold"
                />
            </div>
            <div class="p-4 sm:p-5">
                <div class="text-xs font-medium text-muted-foreground">
                    {{ t('reports.todayProfit') }}
                </div>
                <MoneyText
                    :amount="kpis.todayProfit"
                    :tone="
                        Number(kpis.todayProfit) >= 0 ? 'positive' : 'negative'
                    "
                    class="mt-1.5 block text-2xl font-semibold"
                />
            </div>
            <div class="p-4 sm:p-5">
                <div class="text-xs font-medium text-muted-foreground">
                    {{ t('reports.todayExpenses') }}
                </div>
                <MoneyText
                    :amount="kpis.todayExpenses"
                    class="mt-1.5 block text-2xl font-semibold"
                />
            </div>
            <div class="p-4 sm:p-5">
                <div class="text-xs font-medium text-muted-foreground">
                    {{ t('reports.totalBaki') }}
                </div>
                <MoneyText
                    :amount="kpis.customerDue"
                    :tone="
                        Number(kpis.customerDue) > 0 ? 'negative' : 'default'
                    "
                    class="mt-1.5 block text-2xl font-semibold"
                />
            </div>
        </div>

        <Card>
            <CardHeader>
                <CardTitle class="text-base">Last 7 Days Sales (৳)</CardTitle>
            </CardHeader>
            <CardContent>
                <BarChart :items="salesChart" />
            </CardContent>
        </Card>

        <div class="grid gap-6 lg:grid-cols-2">
            <Card>
                <CardHeader class="flex flex-row items-center justify-between">
                    <CardTitle class="text-base">{{
                        t('reports.recentSales')
                    }}</CardTitle>
                    <Link
                        href="/sales"
                        class="text-xs font-medium text-primary hover:underline"
                    >
                        View all
                    </Link>
                </CardHeader>
                <CardContent class="p-0">
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>{{ t('pos.invoice') }}</TableHead>
                                <TableHead>{{ t('pos.customer') }}</TableHead>
                                <TableHead numeric>{{
                                    t('pos.total')
                                }}</TableHead>
                                <TableHead>{{ t('common.status') }}</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableEmpty
                                v-if="recentSales.length === 0"
                                :colspan="4"
                                :message="t('common.noRecords')"
                            />
                            <TableRow
                                v-for="sale in recentSales"
                                :key="sale.id"
                            >
                                <TableCell class="font-medium tabular-nums">
                                    <Link
                                        :href="`/sales/${sale.id}/receipt`"
                                        class="hover:underline"
                                    >
                                        {{ sale.invoice_no }}
                                    </Link>
                                </TableCell>
                                <TableCell>{{
                                    sale.customer?.name || t('pos.walkIn')
                                }}</TableCell>
                                <TableCell numeric
                                    ><MoneyText :amount="sale.total_amount"
                                /></TableCell>
                                <TableCell>
                                    <Badge
                                        :variant="
                                            sale.status === 'completed'
                                                ? 'default'
                                                : 'destructive'
                                        "
                                        class="capitalize"
                                    >
                                        {{ sale.status }}
                                    </Badge>
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </CardContent>
            </Card>

            <Card>
                <CardHeader class="flex flex-row items-center justify-between">
                    <CardTitle class="text-base">{{
                        t('reports.lowStock')
                    }}</CardTitle>
                    <Link
                        href="/inventory"
                        class="text-xs font-medium text-primary hover:underline"
                    >
                        View all
                    </Link>
                </CardHeader>
                <CardContent class="p-0">
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>{{
                                    t('catalog.productName')
                                }}</TableHead>
                                <TableHead numeric>{{
                                    t('catalog.stock')
                                }}</TableHead>
                                <TableHead numeric>{{
                                    t('catalog.alertQty')
                                }}</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableEmpty
                                v-if="lowStockItems.length === 0"
                                :colspan="3"
                                :message="t('common.noRecords')"
                            />
                            <TableRow
                                v-for="item in lowStockItems"
                                :key="item.id"
                            >
                                <TableCell class="font-medium">
                                    {{ item.variant?.product?.name }}
                                    <span
                                        v-if="item.variant?.name !== 'Default'"
                                        class="text-xs text-muted-foreground"
                                    >
                                        ({{ item.variant?.name }})
                                    </span>
                                </TableCell>
                                <TableCell
                                    numeric
                                    class="font-semibold text-destructive"
                                >
                                    {{ Number(item.quantity) }}
                                    {{
                                        item.variant?.product?.unit
                                            ?.short_name || ''
                                    }}
                                </TableCell>
                                <TableCell
                                    numeric
                                    class="text-muted-foreground"
                                >
                                    {{
                                        Number(
                                            item.variant?.product
                                                ?.alert_quantity ?? 0,
                                        )
                                    }}
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </CardContent>
            </Card>
        </div>
    </div>
</template>
