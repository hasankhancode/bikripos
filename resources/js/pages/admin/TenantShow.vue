<script setup>
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { ArrowLeft } from '@lucide/vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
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
    TableEmpty,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';

const props = defineProps({
    tenant: { type: Object, required: true },
    stats: { type: Object, required: true },
    subscriptions: { type: Array, default: () => [] },
    plans: { type: Array, default: () => [] },
});

const trialForm = useForm({
    mode: 'extend_trial',
    trial_days: 7,
});

const planForm = useForm({
    mode: 'assign_plan',
    plan_id: props.plans[0] ? String(props.plans[0].id) : '',
    billing_cycle: 'monthly',
});

const submitTrial = () => {
    trialForm.post(`/admin/tenants/${props.tenant.id}/override`, {
        preserveScroll: true,
    });
};

const submitPlan = () => {
    planForm
        .transform((d) => ({ ...d, plan_id: Number(d.plan_id) }))
        .post(`/admin/tenants/${props.tenant.id}/override`, {
            preserveScroll: true,
        });
};

const toggleActive = () => {
    router.post(
        `/admin/tenants/${props.tenant.id}/toggle`,
        {},
        { preserveScroll: true },
    );
};
</script>

<template>
    <Head :title="tenant.name" />

    <div class="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
        <PageHeader
            :title="tenant.name"
            :description="`Phone: ${tenant.phone || '—'} · Trial ends: ${tenant.trial_ends_at ? String(tenant.trial_ends_at).slice(0, 10) : '—'}`"
        >
            <template #actions>
                <Button variant="outline" as-child>
                    <Link href="/admin/tenants">
                        <ArrowLeft class="size-4" />
                        Back
                    </Link>
                </Button>
                <Button
                    type="button"
                    :variant="tenant.is_active ? 'destructive' : 'default'"
                    @click="toggleActive"
                >
                    {{ tenant.is_active ? 'Suspend Shop' : 'Activate Shop' }}
                </Button>
            </template>
        </PageHeader>

        <div
            class="grid grid-cols-2 divide-y divide-border rounded-lg border border-border bg-card sm:grid-cols-5 sm:divide-x sm:divide-y-0"
        >
            <div class="p-4">
                <div class="text-xs text-muted-foreground">Branches</div>
                <div class="mt-1 text-xl font-semibold tabular-nums">
                    {{ stats.branchesCount }}
                </div>
            </div>
            <div class="p-4">
                <div class="text-xs text-muted-foreground">Staff</div>
                <div class="mt-1 text-xl font-semibold tabular-nums">
                    {{ stats.usersCount }}
                </div>
            </div>
            <div class="p-4">
                <div class="text-xs text-muted-foreground">Products</div>
                <div class="mt-1 text-xl font-semibold tabular-nums">
                    {{ stats.productsCount }}
                </div>
            </div>
            <div class="p-4">
                <div class="text-xs text-muted-foreground">Sales Count</div>
                <div class="mt-1 text-xl font-semibold tabular-nums">
                    {{ stats.salesCount }}
                </div>
            </div>
            <div class="p-4">
                <div class="text-xs text-muted-foreground">Sales Volume</div>
                <MoneyText
                    :amount="stats.salesTotal"
                    class="mt-1 block text-xl font-semibold"
                />
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <Card>
                <CardHeader>
                    <CardTitle class="text-base">Extend Free Trial</CardTitle>
                </CardHeader>
                <CardContent>
                    <form
                        class="flex items-end gap-3"
                        @submit.prevent="submitTrial"
                    >
                        <FormField
                            label="Days to Add"
                            :error="trialForm.errors.trial_days"
                            class="flex-1"
                        >
                            <Input
                                v-model="trialForm.trial_days"
                                type="number"
                                min="1"
                                max="365"
                                required
                            />
                        </FormField>
                        <Button type="submit" :disabled="trialForm.processing">
                            <Spinner v-if="trialForm.processing" />
                            Extend Trial
                        </Button>
                    </form>
                </CardContent>
            </Card>

            <Card>
                <CardHeader>
                    <CardTitle class="text-base"
                        >Assign / Activate Plan Directly</CardTitle
                    >
                </CardHeader>
                <CardContent>
                    <form
                        class="grid gap-3 sm:grid-cols-3 sm:items-end"
                        @submit.prevent="submitPlan"
                    >
                        <FormField
                            label="Plan"
                            :error="planForm.errors.plan_id"
                        >
                            <Select v-model="planForm.plan_id">
                                <SelectTrigger><SelectValue /></SelectTrigger>
                                <SelectContent>
                                    <SelectItem
                                        v-for="p in plans"
                                        :key="p.id"
                                        :value="String(p.id)"
                                    >
                                        {{ p.name }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </FormField>
                        <FormField
                            label="Cycle"
                            :error="planForm.errors.billing_cycle"
                        >
                            <Select v-model="planForm.billing_cycle">
                                <SelectTrigger><SelectValue /></SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="monthly"
                                        >Monthly</SelectItem
                                    >
                                    <SelectItem value="yearly"
                                        >Yearly</SelectItem
                                    >
                                </SelectContent>
                            </Select>
                        </FormField>
                        <Button type="submit" :disabled="planForm.processing">
                            <Spinner v-if="planForm.processing" />
                            Activate Plan
                        </Button>
                    </form>
                </CardContent>
            </Card>
        </div>

        <Card>
            <CardHeader>
                <CardTitle class="text-base">Subscription History</CardTitle>
            </CardHeader>
            <CardContent class="p-0">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>Plan</TableHead>
                            <TableHead>Cycle</TableHead>
                            <TableHead>Method / Ref</TableHead>
                            <TableHead numeric>Amount</TableHead>
                            <TableHead>Ends At</TableHead>
                            <TableHead>Status</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableEmpty
                            v-if="subscriptions.length === 0"
                            :colspan="6"
                            message="No subscriptions yet."
                        />
                        <TableRow v-for="sub in subscriptions" :key="sub.id">
                            <TableCell class="font-medium">{{
                                sub.plan?.name
                            }}</TableCell>
                            <TableCell class="capitalize">{{
                                sub.billing_cycle
                            }}</TableCell>
                            <TableCell class="text-muted-foreground">
                                {{ sub.payment_method }} —
                                {{ sub.transaction_ref }}
                            </TableCell>
                            <TableCell numeric
                                ><MoneyText :amount="sub.amount"
                            /></TableCell>
                            <TableCell
                                class="text-muted-foreground tabular-nums"
                            >
                                {{
                                    sub.ends_at
                                        ? String(sub.ends_at).slice(0, 10)
                                        : '—'
                                }}
                            </TableCell>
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
                        </TableRow>
                    </TableBody>
                </Table>
            </CardContent>
        </Card>
    </div>
</template>
