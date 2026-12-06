<script setup>
import { ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import { CreditCard } from '@lucide/vue';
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

defineProps({
    plans: { type: Array, default: () => [] },
    activePlan: { type: Object, default: null },
    trialEndsAt: { type: String, default: null },
    subscriptions: { type: Array, default: () => [] },
});

const { t } = useI18n();

const modalOpen = ref(false);
const selectedPlan = ref(null);

const form = useForm({
    plan_id: '',
    billing_cycle: 'monthly',
    payment_method: 'bkash',
    transaction_ref: '',
});

const openSubscribe = (plan) => {
    selectedPlan.value = plan;
    form.clearErrors();
    form.plan_id = String(plan.id);
    form.billing_cycle = 'monthly';
    form.payment_method = 'bkash';
    form.transaction_ref = '';
    modalOpen.value = true;
};

const submit = () => {
    form.transform((d) => ({ ...d, plan_id: Number(d.plan_id) })).post(
        '/billing/subscribe',
        {
            preserveScroll: true,
            onSuccess: () => {
                modalOpen.value = false;
            },
        },
    );
};
</script>

<template>
    <Head :title="t('nav.billing')" />

    <div class="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
        <PageHeader
            :title="t('nav.billing')"
            :description="
                activePlan
                    ? `Active plan: ${activePlan.name}`
                    : 'No active plan — please subscribe to continue'
            "
        />

        <div class="grid gap-4 md:grid-cols-3">
            <Card
                v-for="plan in plans"
                :key="plan.id"
                class="flex flex-col justify-between"
            >
                <CardHeader>
                    <CardTitle
                        class="flex items-center justify-between text-base"
                    >
                        <span>{{ plan.name }}</span>
                        <Badge v-if="activePlan?.id === plan.id">Current</Badge>
                    </CardTitle>
                </CardHeader>
                <CardContent class="space-y-2 text-sm">
                    <div>
                        <MoneyText
                            :amount="plan.price_monthly"
                            class="text-2xl font-semibold"
                        />
                        <span class="text-xs text-muted-foreground">
                            / month</span
                        >
                    </div>
                    <div class="text-xs text-muted-foreground">
                        Or <MoneyText :amount="plan.price_yearly" /> / year
                    </div>
                    <ul
                        class="space-y-1 border-t border-border pt-3 text-xs text-muted-foreground"
                    >
                        <li>Up to {{ plan.max_branches }} branches</li>
                        <li>Up to {{ plan.max_users }} staff accounts</li>
                        <li>Up to {{ plan.max_products }} products</li>
                    </ul>
                </CardContent>
                <CardFooter>
                    <Button
                        type="button"
                        class="w-full"
                        variant="outline"
                        @click="openSubscribe(plan)"
                    >
                        <CreditCard class="size-4" />
                        Subscribe
                    </Button>
                </CardFooter>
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
                            <TableHead>Method</TableHead>
                            <TableHead>TrxID</TableHead>
                            <TableHead numeric>Amount</TableHead>
                            <TableHead>Status</TableHead>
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
                                sub.plan?.name
                            }}</TableCell>
                            <TableCell class="capitalize">{{
                                sub.billing_cycle
                            }}</TableCell>
                            <TableCell class="uppercase">{{
                                sub.payment_method
                            }}</TableCell>
                            <TableCell
                                class="text-muted-foreground tabular-nums"
                                >{{ sub.transaction_ref }}</TableCell
                            >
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
                        </TableRow>
                    </TableBody>
                </Table>
            </CardContent>
        </Card>

        <Dialog v-model:open="modalOpen">
            <DialogContent class="sm:max-w-md">
                <DialogHeader>
                    <DialogTitle
                        >Subscribe — {{ selectedPlan?.name }}</DialogTitle
                    >
                </DialogHeader>
                <form class="grid gap-4" @submit.prevent="submit">
                    <FormField
                        label="Billing Cycle"
                        :error="form.errors.billing_cycle"
                        required
                    >
                        <Select v-model="form.billing_cycle">
                            <SelectTrigger><SelectValue /></SelectTrigger>
                            <SelectContent>
                                <SelectItem value="monthly"
                                    >Monthly (৳
                                    {{
                                        selectedPlan?.price_monthly
                                    }})</SelectItem
                                >
                                <SelectItem value="yearly"
                                    >Yearly (৳
                                    {{
                                        selectedPlan?.price_yearly
                                    }})</SelectItem
                                >
                            </SelectContent>
                        </Select>
                    </FormField>
                    <FormField
                        label="Payment Method"
                        :error="form.errors.payment_method"
                        required
                    >
                        <Select v-model="form.payment_method">
                            <SelectTrigger><SelectValue /></SelectTrigger>
                            <SelectContent>
                                <SelectItem value="bkash">bKash</SelectItem>
                                <SelectItem value="nagad">Nagad</SelectItem>
                                <SelectItem value="rocket">Rocket</SelectItem>
                                <SelectItem value="bank"
                                    >Bank Transfer</SelectItem
                                >
                            </SelectContent>
                        </Select>
                    </FormField>
                    <FormField
                        label="Transaction Reference (TrxID)"
                        :error="form.errors.transaction_ref"
                        required
                    >
                        <Input
                            v-model="form.transaction_ref"
                            placeholder="e.g. BL78X92K1"
                            required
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
                            Submit Payment
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    </div>
</template>
