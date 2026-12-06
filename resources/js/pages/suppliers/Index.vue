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
    suppliers: { type: Object, required: true },
    branches: { type: Array, default: () => [] },
    filters: { type: Object, default: () => ({ search: '' }) },
    canManage: { type: Boolean, default: false },
});

const { t } = useI18n();

const search = ref(props.filters.search ?? '');
let timer = null;
watch(search, (val) => {
    clearTimeout(timer);
    timer = setTimeout(() => {
        router.get(
            '/suppliers',
            { search: val || undefined },
            { preserveState: true, replace: true },
        );
    }, 300);
});

const modalOpen = ref(false);
const editing = ref(null);
const deleteTarget = ref(null);
const deleting = ref(false);

const form = useForm({
    name: '',
    company_name: '',
    phone: '',
    email: '',
    address: '',
    is_active: true,
});

const openCreate = () => {
    editing.value = null;
    form.reset();
    form.clearErrors();
    form.is_active = true;
    modalOpen.value = true;
};

const openEdit = (supplier) => {
    editing.value = supplier;
    form.clearErrors();
    form.name = supplier.name;
    form.company_name = supplier.company_name ?? '';
    form.phone = supplier.phone ?? '';
    form.email = supplier.email ?? '';
    form.address = supplier.address ?? '';
    form.is_active = Boolean(supplier.is_active);
    modalOpen.value = true;
};

const submit = () => {
    if (editing.value) {
        form.put(`/suppliers/${editing.value.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                modalOpen.value = false;
            },
        });
        return;
    }

    form.post('/suppliers', {
        preserveScroll: true,
        onSuccess: () => {
            modalOpen.value = false;
        },
    });
};

const payModalOpen = ref(false);
const payingSupplier = ref(null);
const payForm = useForm({
    branch_id: props.branches[0] ? String(props.branches[0].id) : '',
    amount: 0,
    method: 'cash',
    reference_no: '',
    note: '',
});

const openPay = (supplier) => {
    payingSupplier.value = supplier;
    payForm.clearErrors();
    payForm.branch_id = props.branches[0] ? String(props.branches[0].id) : '';
    payForm.amount = Number(supplier.due_balance);
    payForm.method = 'cash';
    payForm.reference_no = '';
    payForm.note = '';
    payModalOpen.value = true;
};

const submitPay = () => {
    if (!payingSupplier.value) {
        return;
    }
    payForm
        .transform((d) => ({ ...d, branch_id: Number(d.branch_id) }))
        .post(`/suppliers/${payingSupplier.value.id}/pay`, {
            preserveScroll: true,
            onSuccess: () => {
                payModalOpen.value = false;
            },
        });
};

const confirmDelete = () => {
    if (!deleteTarget.value) {
        return;
    }
    deleting.value = true;
    router.delete(`/suppliers/${deleteTarget.value.id}`, {
        preserveScroll: true,
        onFinish: () => {
            deleting.value = false;
            deleteTarget.value = null;
        },
    });
};
</script>

<template>
    <Head :title="t('suppliers.title')" />

    <div class="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
        <PageHeader
            :title="t('suppliers.title')"
            :description="t('suppliers.subtitle')"
        >
            <template v-if="canManage" #actions>
                <Button type="button" @click="openCreate">
                    <Plus class="size-4" />
                    {{ t('suppliers.add') }}
                </Button>
            </template>
        </PageHeader>

        <div class="relative max-w-sm">
            <Search
                class="pointer-events-none absolute top-2.5 left-3 size-4 text-muted-foreground"
            />
            <Input
                v-model="search"
                class="pl-9"
                :placeholder="`${t('common.search')}...`"
            />
        </div>

        <Card>
            <CardContent class="p-0">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>{{ t('staff.name') }}</TableHead>
                            <TableHead>{{ t('suppliers.company') }}</TableHead>
                            <TableHead>{{ t('staff.phone') }}</TableHead>
                            <TableHead numeric>{{
                                t('suppliers.dueBalance')
                            }}</TableHead>
                            <TableHead>{{ t('common.status') }}</TableHead>
                            <TableHead align="right">{{
                                t('common.actions')
                            }}</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableEmpty
                            v-if="suppliers.data.length === 0"
                            :colspan="6"
                            :message="t('common.noRecords')"
                        />
                        <TableRow v-for="s in suppliers.data" :key="s.id">
                            <TableCell class="font-medium">{{
                                s.name
                            }}</TableCell>
                            <TableCell class="text-muted-foreground">{{
                                s.company_name || '—'
                            }}</TableCell>
                            <TableCell class="tabular-nums">{{
                                s.phone || '—'
                            }}</TableCell>
                            <TableCell numeric>
                                <MoneyText
                                    :amount="s.due_balance"
                                    :tone="
                                        Number(s.due_balance) > 0
                                            ? 'negative'
                                            : 'muted'
                                    "
                                />
                            </TableCell>
                            <TableCell>
                                <Badge
                                    :variant="
                                        s.is_active ? 'default' : 'secondary'
                                    "
                                >
                                    {{
                                        s.is_active
                                            ? t('common.active')
                                            : t('common.inactive')
                                    }}
                                </Badge>
                            </TableCell>
                            <TableCell align="right">
                                <div class="inline-flex items-center gap-1">
                                    <Button
                                        v-if="Number(s.due_balance) > 0"
                                        type="button"
                                        variant="outline"
                                        size="sm"
                                        @click="openPay(s)"
                                    >
                                        <Banknote class="size-3.5" />
                                        {{ t('suppliers.payDue') }}
                                    </Button>
                                    <Button
                                        v-if="canManage"
                                        type="button"
                                        variant="ghost"
                                        size="icon-sm"
                                        @click="openEdit(s)"
                                    >
                                        <Pencil class="size-4" />
                                    </Button>
                                    <Button
                                        v-if="
                                            canManage &&
                                            Number(s.due_balance) <= 0
                                        "
                                        type="button"
                                        variant="ghost"
                                        size="icon-sm"
                                        class="text-destructive hover:text-destructive"
                                        @click="deleteTarget = s"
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
                        editing ? t('common.edit') : t('suppliers.add')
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
                    <FormField
                        :label="t('suppliers.company')"
                        :error="form.errors.company_name"
                    >
                        <Input v-model="form.company_name" />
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
                            :label="t('staff.email')"
                            :error="form.errors.email"
                        >
                            <Input v-model="form.email" type="email" />
                        </FormField>
                    </div>
                    <FormField
                        :label="t('branches.address')"
                        :error="form.errors.address"
                    >
                        <Textarea v-model="form.address" rows="2" />
                    </FormField>
                    <Label
                        for="sup-active"
                        class="flex items-center gap-2 text-sm font-normal"
                    >
                        <Checkbox id="sup-active" v-model="form.is_active" />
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

        <Dialog v-model:open="payModalOpen">
            <DialogContent class="sm:max-w-md">
                <DialogHeader>
                    <DialogTitle
                        >{{ t('suppliers.payDue') }} —
                        {{ payingSupplier?.name }}</DialogTitle
                    >
                </DialogHeader>
                <form class="grid gap-4" @submit.prevent="submitPay">
                    <FormField
                        :label="t('purchases.branch')"
                        :error="payForm.errors.branch_id"
                        required
                    >
                        <Select v-model="payForm.branch_id">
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
                        :error="payForm.errors.amount"
                        required
                    >
                        <Input
                            v-model="payForm.amount"
                            type="number"
                            step="0.01"
                            min="0.01"
                            required
                        />
                    </FormField>
                    <FormField
                        :label="t('suppliers.method')"
                        :error="payForm.errors.method"
                        required
                    >
                        <Select v-model="payForm.method">
                            <SelectTrigger><SelectValue /></SelectTrigger>
                            <SelectContent>
                                <SelectItem value="cash">Cash</SelectItem>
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
                        :label="t('suppliers.reference')"
                        :error="payForm.errors.reference_no"
                    >
                        <Input v-model="payForm.reference_no" />
                    </FormField>
                    <DialogFooter>
                        <Button
                            type="button"
                            variant="outline"
                            @click="payModalOpen = false"
                        >
                            {{ t('common.cancel') }}
                        </Button>
                        <Button type="submit" :disabled="payForm.processing">
                            <Spinner v-if="payForm.processing" />
                            {{ t('common.save') }}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>

        <ConfirmDialog
            :open="Boolean(deleteTarget)"
            :title="t('common.delete')"
            description="Are you sure you want to delete this supplier?"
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
