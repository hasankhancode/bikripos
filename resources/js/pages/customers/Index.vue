<script setup>
import { ref, watch } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Banknote, Pencil, Plus, Search, Trash2 } from '@lucide/vue';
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
import { Textarea } from '@/components/ui/textarea';
import { useI18n } from '@/composables/useI18n';

const props = defineProps({
    customers: { type: Object, required: true },
    branches: { type: Array, default: () => [] },
    filters: { type: Object, default: () => ({ search: '', only_due: false }) },
    canManage: { type: Boolean, default: false },
});

const { t } = useI18n();

const search = ref(props.filters.search ?? '');
const onlyDue = ref(Boolean(props.filters.only_due));

const applyFilters = () => {
    router.get(
        '/customers',
        {
            search: search.value || undefined,
            only_due: onlyDue.value ? 1 : undefined,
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
const editing = ref(null);
const deleteTarget = ref(null);
const deleting = ref(false);

const form = useForm({
    name: '',
    phone: '',
    email: '',
    address: '',
    credit_limit: '',
    is_active: true,
});

const openCreate = () => {
    editing.value = null;
    form.reset();
    form.clearErrors();
    form.is_active = true;
    modalOpen.value = true;
};

const openEdit = (customer) => {
    editing.value = customer;
    form.clearErrors();
    form.name = customer.name;
    form.phone = customer.phone ?? '';
    form.email = customer.email ?? '';
    form.address = customer.address ?? '';
    form.credit_limit =
        customer.credit_limit !== null ? String(customer.credit_limit) : '';
    form.is_active = Boolean(customer.is_active);
    modalOpen.value = true;
};

const submit = () => {
    const payload = form.transform((data) => ({
        ...data,
        credit_limit:
            data.credit_limit === '' ? null : Number(data.credit_limit),
    }));

    if (editing.value) {
        payload.put(`/customers/${editing.value.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                modalOpen.value = false;
            },
        });
        return;
    }

    payload.post('/customers', {
        preserveScroll: true,
        onSuccess: () => {
            modalOpen.value = false;
        },
    });
};

const collectModalOpen = ref(false);
const collectingCustomer = ref(null);
const collectForm = useForm({
    branch_id: props.branches[0] ? String(props.branches[0].id) : '',
    amount: 0,
    method: 'cash',
    reference_no: '',
    note: '',
});

const openCollect = (customer) => {
    collectingCustomer.value = customer;
    collectForm.clearErrors();
    collectForm.branch_id = props.branches[0]
        ? String(props.branches[0].id)
        : '';
    collectForm.amount = Number(customer.due_balance);
    collectForm.method = 'cash';
    collectForm.reference_no = '';
    collectForm.note = '';
    collectModalOpen.value = true;
};

const submitCollect = () => {
    if (!collectingCustomer.value) {
        return;
    }
    collectForm
        .transform((d) => ({ ...d, branch_id: Number(d.branch_id) }))
        .post(`/customers/${collectingCustomer.value.id}/collect-due`, {
            preserveScroll: true,
            onSuccess: () => {
                collectModalOpen.value = false;
            },
        });
};

const confirmDelete = () => {
    if (!deleteTarget.value) {
        return;
    }
    deleting.value = true;
    router.delete(`/customers/${deleteTarget.value.id}`, {
        preserveScroll: true,
        onFinish: () => {
            deleting.value = false;
            deleteTarget.value = null;
        },
    });
};
</script>

<template>
    <Head :title="t('customers.title')" />

    <div class="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
        <PageHeader
            :title="t('customers.title')"
            :description="t('customers.subtitle')"
        >
            <template #actions>
                <Button type="button" @click="openCreate">
                    <Plus class="size-4" />
                    {{ t('customers.add') }}
                </Button>
            </template>
        </PageHeader>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <div class="relative max-w-sm flex-1">
                <Search
                    class="pointer-events-none absolute top-2.5 left-3 size-4 text-muted-foreground"
                />
                <Input
                    v-model="search"
                    class="pl-9"
                    :placeholder="`${t('common.search')}...`"
                />
            </div>
            <Label
                for="only-due"
                class="flex items-center gap-2 text-sm font-normal"
            >
                <Checkbox
                    id="only-due"
                    :model-value="onlyDue"
                    @update:model-value="
                        (v) => {
                            onlyDue = Boolean(v);
                            applyFilters();
                        }
                    "
                />
                <span>{{ t('customers.onlyDue') }}</span>
            </Label>
        </div>

        <Card>
            <CardContent class="p-0">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>{{ t('staff.name') }}</TableHead>
                            <TableHead>{{ t('staff.phone') }}</TableHead>
                            <TableHead numeric>{{
                                t('customers.dueBalance')
                            }}</TableHead>
                            <TableHead numeric>{{
                                t('customers.creditLimit')
                            }}</TableHead>
                            <TableHead>{{ t('common.status') }}</TableHead>
                            <TableHead align="right">{{
                                t('common.actions')
                            }}</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableEmpty
                            v-if="customers.data.length === 0"
                            :colspan="6"
                            :message="t('common.noRecords')"
                        />
                        <TableRow v-for="c in customers.data" :key="c.id">
                            <TableCell class="font-medium">{{
                                c.name
                            }}</TableCell>
                            <TableCell class="tabular-nums">{{
                                c.phone || '—'
                            }}</TableCell>
                            <TableCell numeric>
                                <MoneyText
                                    :amount="c.due_balance"
                                    :tone="
                                        Number(c.due_balance) > 0
                                            ? 'negative'
                                            : 'muted'
                                    "
                                />
                            </TableCell>
                            <TableCell numeric class="text-muted-foreground">
                                <MoneyText
                                    v-if="c.credit_limit !== null"
                                    :amount="c.credit_limit"
                                />
                                <span v-else>—</span>
                            </TableCell>
                            <TableCell>
                                <Badge
                                    :variant="
                                        c.is_active ? 'default' : 'secondary'
                                    "
                                >
                                    {{
                                        c.is_active
                                            ? t('common.active')
                                            : t('common.inactive')
                                    }}
                                </Badge>
                            </TableCell>
                            <TableCell align="right">
                                <div class="inline-flex items-center gap-1">
                                    <Button
                                        v-if="Number(c.due_balance) > 0"
                                        type="button"
                                        variant="outline"
                                        size="sm"
                                        @click="openCollect(c)"
                                    >
                                        <Banknote class="size-3.5" />
                                        {{ t('customers.collectDue') }}
                                    </Button>
                                    <Button
                                        v-if="canManage"
                                        type="button"
                                        variant="ghost"
                                        size="icon-sm"
                                        @click="openEdit(c)"
                                    >
                                        <Pencil class="size-4" />
                                    </Button>
                                    <Button
                                        v-if="
                                            canManage &&
                                            Number(c.due_balance) <= 0
                                        "
                                        type="button"
                                        variant="ghost"
                                        size="icon-sm"
                                        class="text-destructive hover:text-destructive"
                                        @click="deleteTarget = c"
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
            <DialogContent class="sm:max-w-md">
                <DialogHeader>
                    <DialogTitle>{{
                        editing ? t('common.edit') : t('customers.add')
                    }}</DialogTitle>
                </DialogHeader>
                <form class="grid gap-4" @submit.prevent="submit">
                    <FormField
                        :label="t('staff.name')"
                        :error="form.errors.name"
                        required
                    >
                        <Input v-model="form.name" required />
                    </FormField>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <FormField
                            :label="t('staff.phone')"
                            :error="form.errors.phone"
                        >
                            <Input
                                v-model="form.phone"
                                placeholder="017XXXXXXXX"
                            />
                        </FormField>
                        <FormField
                            :label="t('customers.creditLimit')"
                            :error="form.errors.credit_limit"
                        >
                            <Input
                                v-model="form.credit_limit"
                                type="number"
                                step="0.01"
                                min="0"
                            />
                        </FormField>
                    </div>
                    <FormField
                        :label="t('branches.address')"
                        :error="form.errors.address"
                    >
                        <Textarea v-model="form.address" rows="2" />
                    </FormField>
                    <Label
                        for="cust-active"
                        class="flex items-center gap-2 text-sm font-normal"
                    >
                        <Checkbox id="cust-active" v-model="form.is_active" />
                        <span>{{ t('common.active') }}</span>
                    </Label>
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

        <Dialog v-model:open="collectModalOpen">
            <DialogContent class="sm:max-w-md">
                <DialogHeader>
                    <DialogTitle
                        >{{ t('customers.collectDue') }} —
                        {{ collectingCustomer?.name }}</DialogTitle
                    >
                </DialogHeader>
                <form class="grid gap-4" @submit.prevent="submitCollect">
                    <FormField
                        :label="t('purchases.branch')"
                        :error="collectForm.errors.branch_id"
                        required
                    >
                        <Select v-model="collectForm.branch_id">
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
                        :label="t('suppliers.amount')"
                        :error="collectForm.errors.amount"
                        required
                    >
                        <Input
                            v-model="collectForm.amount"
                            type="number"
                            step="0.01"
                            min="0.01"
                            required
                        />
                    </FormField>
                    <FormField
                        :label="t('suppliers.method')"
                        :error="collectForm.errors.method"
                        required
                    >
                        <Select v-model="collectForm.method">
                            <SelectTrigger><SelectValue /></SelectTrigger>
                            <SelectContent>
                                <SelectItem value="cash">Cash</SelectItem>
                                <SelectItem value="bkash">bKash</SelectItem>
                                <SelectItem value="nagad">Nagad</SelectItem>
                                <SelectItem value="rocket">Rocket</SelectItem>
                                <SelectItem value="card">Card</SelectItem>
                                <SelectItem value="bank">Bank</SelectItem>
                            </SelectContent>
                        </Select>
                    </FormField>
                    <FormField
                        :label="t('suppliers.reference')"
                        :error="collectForm.errors.reference_no"
                    >
                        <Input v-model="collectForm.reference_no" />
                    </FormField>
                    <DialogFooter>
                        <Button
                            type="button"
                            variant="outline"
                            @click="collectModalOpen = false"
                        >
                            {{ t('common.cancel') }}
                        </Button>
                        <Button
                            type="submit"
                            :disabled="collectForm.processing"
                        >
                            <Spinner v-if="collectForm.processing" />
                            {{ t('common.save') }}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>

        <ConfirmDialog
            :open="Boolean(deleteTarget)"
            :title="t('common.delete')"
            description="Are you sure you want to delete this customer?"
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
