<script setup>
import { ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import { Check, X } from '@lucide/vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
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
    subscriptions: { type: Object, required: true },
    filters: { type: Object, default: () => ({ status: 'all' }) },
});

const { t } = useI18n();
const statusFilter = ref(props.filters.status || 'all');

const applyFilter = (val) => {
    statusFilter.value = val;
    router.get(
        '/admin/subscriptions',
        { status: val === 'all' ? undefined : val },
        { preserveState: true, replace: true },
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
    <Head title="Subscriptions" />

    <div class="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Subscriptions"
            description="Approve or reject bKash, Nagad, Rocket, and Bank subscription requests"
        />

        <div class="w-full sm:w-52">
            <Select
                :model-value="statusFilter"
                @update:model-value="applyFilter"
            >
                <SelectTrigger><SelectValue /></SelectTrigger>
                <SelectContent>
                    <SelectItem value="all">All Statuses</SelectItem>
                    <SelectItem value="pending">Pending</SelectItem>
                    <SelectItem value="active">Active</SelectItem>
                    <SelectItem value="cancelled">Cancelled</SelectItem>
                </SelectContent>
            </Select>
        </div>

        <Card>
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
                            v-if="subscriptions.data.length === 0"
                            :colspan="6"
                            :message="t('common.noRecords')"
                        />
                        <TableRow
                            v-for="sub in subscriptions.data"
                            :key="sub.id"
                        >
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
    </div>
</template>
