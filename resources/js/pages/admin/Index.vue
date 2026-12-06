<script setup>
import { Head, router } from '@inertiajs/vue3';
import { Check, X } from '@lucide/vue';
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
    revenueChart: { type: Array, default: () => [] },
    tenants: { type: Array, default: () => [] },
    subscriptions: { type: Array, default: () => [] },
});

const { t } = useI18n();

const toggleTenant = (tenantId) => {
    router.post(
        `/admin/tenants/${tenantId}/toggle`,
        {},
        { preserveScroll: true },
    );
};

const approveSub = (subId) => {
    router.post(
        `/admin/subscriptions/${subId}/approve`,
        {},
        { preserveScroll: true },
    );
};

const rejectSub = (subId) => {
    router.post(
        `/admin/subscriptions/${subId}/reject`,
        {},
        { preserveScroll: true },
    );
};
</script>

<template>
    <Head :title="t('nav.superAdmin')" />

    <div class="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
        <PageHeader
            :title="t('nav.superAdmin')"
            description="Manage registered shops and subscription approvals"
        />

        <div
            class="grid grid-cols-1 divide-y divide-border rounded-lg border border-border bg-card sm:grid-cols-2 sm:divide-x sm:divide-y-0 lg:grid-cols-4"
        >
            <div class="p-4 sm:p-5">
                <div class="text-xs font-medium text-muted-foreground">
                    Total Shops
                </div>
                <div class="mt-1.5 text-2xl font-semibold tabular-nums">
                    {{ kpis.totalTenants }}
                </div>
            </div>
            <div class="p-4 sm:p-5">
                <div class="text-xs font-medium text-muted-foreground">
                    Active Shops
                </div>
                <div class="mt-1.5 text-2xl font-semibold tabular-nums">
                    {{ kpis.activeTenants }}
                </div>
            </div>
            <div class="p-4 sm:p-5">
                <div class="text-xs font-medium text-muted-foreground">
                    Pending Approvals
                </div>
                <div class="mt-1.5 text-2xl font-semibold tabular-nums">
                    {{ kpis.pendingSubscriptions }}
                </div>
            </div>
            <div class="p-4 sm:p-5">
                <div class="text-xs font-medium text-muted-foreground">
                    Subscription Revenue
                </div>
                <MoneyText
                    :amount="kpis.totalRevenue"
                    class="mt-1.5 block text-2xl font-semibold"
                />
            </div>
        </div>

        <Card>
            <CardHeader>
                <CardTitle class="text-base"
                    >Monthly Subscription Revenue (৳)</CardTitle
                >
            </CardHeader>
            <CardContent>
                <BarChart :items="revenueChart" />
            </CardContent>
        </Card>

        <Card>
            <CardHeader>
                <CardTitle class="text-base">Subscription Requests</CardTitle>
            </CardHeader>
            <CardContent class="p-0">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>Shop</TableHead>
                            <TableHead>Plan</TableHead>
                            <TableHead>Method / TrxID</TableHead>
                            <TableHead numeric>Amount</TableHead>
                            <TableHead>Status</TableHead>
                            <TableHead align="right">Actions</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableEmpty
                            v-if="subscriptions.length === 0"
                            :colspan="6"
                            :message="t('common.noRecords')"
                        />
                        <TableRow v-for="sub in subscriptions" :key="sub.id">
                            <TableCell class="font-medium">{{
                                sub.tenant?.name
                            }}</TableCell>
                            <TableCell
                                >{{ sub.plan?.name }} ({{
                                    sub.billing_cycle
                                }})</TableCell
                            >
                            <TableCell
                                class="text-muted-foreground tabular-nums"
                            >
                                {{ sub.payment_method.toUpperCase() }} —
                                {{ sub.transaction_ref }}
                            </TableCell>
                            <TableCell numeric
                                ><MoneyText :amount="sub.amount"
                            /></TableCell>
                            <TableCell>
                                <Badge
                                    :variant="
                                        sub.status === 'active'
                                            ? 'default'
                                            : 'secondary'
                                    "
                                    class="capitalize"
                                >
                                    {{ sub.status }}
                                </Badge>
                            </TableCell>
                            <TableCell align="right">
                                <div
                                    v-if="sub.status === 'pending'"
                                    class="inline-flex items-center gap-1"
                                >
                                    <Button
                                        type="button"
                                        size="sm"
                                        @click="approveSub(sub.id)"
                                    >
                                        <Check class="size-3.5" />
                                        Approve
                                    </Button>
                                    <Button
                                        type="button"
                                        variant="outline"
                                        size="sm"
                                        @click="rejectSub(sub.id)"
                                    >
                                        <X class="size-3.5" />
                                        Reject
                                    </Button>
                                </div>
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </CardContent>
        </Card>

        <Card>
            <CardHeader>
                <CardTitle class="text-base">Registered Shops</CardTitle>
            </CardHeader>
            <CardContent class="p-0">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>Shop Name</TableHead>
                            <TableHead>Phone</TableHead>
                            <TableHead numeric>Branches</TableHead>
                            <TableHead numeric>Users</TableHead>
                            <TableHead>Status</TableHead>
                            <TableHead align="right">Action</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableEmpty
                            v-if="tenants.length === 0"
                            :colspan="6"
                            :message="t('common.noRecords')"
                        />
                        <TableRow v-for="tenant in tenants" :key="tenant.id">
                            <TableCell class="font-medium">{{
                                tenant.name
                            }}</TableCell>
                            <TableCell class="tabular-nums">{{
                                tenant.phone || '—'
                            }}</TableCell>
                            <TableCell numeric>{{
                                tenant.branches_count
                            }}</TableCell>
                            <TableCell numeric>{{
                                tenant.users_count
                            }}</TableCell>
                            <TableCell>
                                <Badge
                                    :variant="
                                        tenant.is_active
                                            ? 'default'
                                            : 'destructive'
                                    "
                                >
                                    {{
                                        tenant.is_active
                                            ? 'Active'
                                            : 'Suspended'
                                    }}
                                </Badge>
                            </TableCell>
                            <TableCell align="right">
                                <Button
                                    type="button"
                                    variant="outline"
                                    size="sm"
                                    @click="toggleTenant(tenant.id)"
                                >
                                    {{
                                        tenant.is_active
                                            ? 'Suspend'
                                            : 'Activate'
                                    }}
                                </Button>
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </CardContent>
        </Card>
    </div>
</template>
