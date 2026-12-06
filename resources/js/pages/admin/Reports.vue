<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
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

defineProps({
    expiringTrials: { type: Array, default: () => [] },
    expiringSubscriptions: { type: Array, default: () => [] },
    monthlyRevenue: { type: Array, default: () => [] },
});
</script>

<template>
    <Head title="Expiring & Revenue Report" />

    <div class="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Expiring & Revenue Report"
            description="Trials/subscriptions expiring within 7 days and monthly revenue"
        />

        <div class="grid gap-6 lg:grid-cols-2">
            <Card>
                <CardHeader>
                    <CardTitle class="text-base"
                        >Expiring / Expired Trials</CardTitle
                    >
                </CardHeader>
                <CardContent class="p-0">
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>Shop</TableHead>
                                <TableHead>Phone</TableHead>
                                <TableHead>Plan</TableHead>
                                <TableHead>Trial Ends</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableEmpty
                                v-if="expiringTrials.length === 0"
                                :colspan="4"
                                message="No expiring trials."
                            />
                            <TableRow v-for="t in expiringTrials" :key="t.id">
                                <TableCell class="font-medium">
                                    <Link
                                        :href="`/admin/tenants/${t.id}`"
                                        class="text-primary hover:underline"
                                    >
                                        {{ t.name }}
                                    </Link>
                                </TableCell>
                                <TableCell class="tabular-nums">{{
                                    t.phone || '—'
                                }}</TableCell>
                                <TableCell>{{
                                    t.selected_plan?.name || 'Starter'
                                }}</TableCell>
                                <TableCell
                                    class="text-destructive tabular-nums"
                                >
                                    {{ String(t.trial_ends_at).slice(0, 10) }}
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </CardContent>
            </Card>

            <Card>
                <CardHeader>
                    <CardTitle class="text-base"
                        >Expiring Subscriptions</CardTitle
                    >
                </CardHeader>
                <CardContent class="p-0">
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>Shop</TableHead>
                                <TableHead>Plan</TableHead>
                                <TableHead>Ends At</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableEmpty
                                v-if="expiringSubscriptions.length === 0"
                                :colspan="3"
                                message="No expiring subscriptions."
                            />
                            <TableRow
                                v-for="s in expiringSubscriptions"
                                :key="s.id"
                            >
                                <TableCell class="font-medium">
                                    <Link
                                        :href="`/admin/tenants/${s.tenant_id}`"
                                        class="text-primary hover:underline"
                                    >
                                        {{ s.tenant?.name }}
                                    </Link>
                                </TableCell>
                                <TableCell>{{ s.plan?.name }}</TableCell>
                                <TableCell
                                    class="text-destructive tabular-nums"
                                >
                                    {{ String(s.ends_at).slice(0, 10) }}
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </CardContent>
            </Card>
        </div>

        <Card>
            <CardHeader>
                <CardTitle class="text-base"
                    >Monthly Subscription Revenue</CardTitle
                >
            </CardHeader>
            <CardContent class="p-0">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>Month</TableHead>
                            <TableHead numeric>Subscriptions</TableHead>
                            <TableHead numeric>Revenue</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableEmpty
                            v-if="monthlyRevenue.length === 0"
                            :colspan="3"
                            message="No revenue data yet."
                        />
                        <TableRow
                            v-for="row in monthlyRevenue"
                            :key="row.month"
                        >
                            <TableCell class="font-medium tabular-nums">{{
                                row.month
                            }}</TableCell>
                            <TableCell numeric>{{ row.count }}</TableCell>
                            <TableCell numeric
                                ><MoneyText :amount="row.total" tone="positive"
                            /></TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </CardContent>
        </Card>
    </div>
</template>
