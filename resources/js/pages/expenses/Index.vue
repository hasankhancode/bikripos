<script setup>
import { ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Pencil, Plus, Trash2 } from '@lucide/vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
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
    expenses: { type: Object, required: true },
    categories: { type: Array, default: () => [] },
    branches: { type: Array, default: () => [] },
    defaultBranchId: { type: [Number, String], default: null },
    filters: { type: Object, default: () => ({ branch_id: '', date: '' }) },
    canManage: { type: Boolean, default: false },
});

const { t } = useI18n();

const branchFilter = ref(props.filters.branch_id || 'all');
const dateFilter = ref(props.filters.date || '');

const applyFilters = () => {
    router.get(
        '/expenses',
        {
            branch_id:
                branchFilter.value === 'all' ? undefined : branchFilter.value,
            date: dateFilter.value || undefined,
        },
        { preserveState: true, replace: true },
    );
};

const modalOpen = ref(false);
const editing = ref(null);
const deleteTarget = ref(null);
const deleting = ref(false);

const form = useForm({
    branch_id: '',
    expense_category_id: '',
    title: '',
    amount: 0,
    payment_method: 'cash',
    expense_date: new Date().toISOString().slice(0, 10),
    note: '',
});

const openCreate = () => {
    editing.value = null;
    form.reset();
    form.clearErrors();
    form.branch_id = props.defaultBranchId
        ? String(props.defaultBranchId)
        : props.branches[0]
          ? String(props.branches[0].id)
          : '';
    form.expense_category_id = props.categories[0]
        ? String(props.categories[0].id)
        : '';
    form.payment_method = 'cash';
    form.expense_date = new Date().toISOString().slice(0, 10);
    modalOpen.value = true;
};

const openEdit = (exp) => {
    editing.value = exp;
    form.clearErrors();
    form.branch_id = String(exp.branch_id);
    form.expense_category_id = exp.expense_category_id
        ? String(exp.expense_category_id)
        : '';
    form.title = exp.title;
    form.amount = Number(exp.amount);
    form.payment_method = exp.payment_method;
    form.expense_date = String(exp.expense_date).slice(0, 10);
    form.note = exp.note ?? '';
    modalOpen.value = true;
};

const submit = () => {
    const payload = form.transform((d) => ({
        ...d,
        branch_id: Number(d.branch_id),
        expense_category_id: d.expense_category_id
            ? Number(d.expense_category_id)
            : null,
    }));

    if (editing.value) {
        payload.put(`/expenses/${editing.value.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                modalOpen.value = false;
            },
        });
        return;
    }

    payload.post('/expenses', {
        preserveScroll: true,
        onSuccess: () => {
            modalOpen.value = false;
        },
    });
};

const catModalOpen = ref(false);
const catForm = useForm({ name: '' });
const submitCat = () => {
    catForm.post('/expense-categories', {
        preserveScroll: true,
        onSuccess: () => {
            catModalOpen.value = false;
            catForm.reset();
        },
    });
};

const confirmDelete = () => {
    if (!deleteTarget.value) {
        return;
    }
    deleting.value = true;
    router.delete(`/expenses/${deleteTarget.value.id}`, {
        preserveScroll: true,
        onFinish: () => {
            deleting.value = false;
            deleteTarget.value = null;
        },
    });
};
</script>

<template>
    <Head :title="t('expenses.title')" />

    <div class="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
        <PageHeader
            :title="t('expenses.title')"
            :description="t('expenses.subtitle')"
        >
            <template #actions>
                <Button
                    type="button"
                    variant="outline"
                    @click="catModalOpen = true"
                >
                    <Plus class="size-4" />
                    {{ t('expenses.addCategory') }}
                </Button>
                <Button type="button" @click="openCreate">
                    <Plus class="size-4" />
                    {{ t('expenses.add') }}
                </Button>
            </template>
        </PageHeader>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <div class="w-full sm:w-52">
                <Select
                    :model-value="branchFilter"
                    @update:model-value="
                        (v) => {
                            branchFilter = v;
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
            <div class="w-full sm:w-44">
                <Input
                    v-model="dateFilter"
                    type="date"
                    @change="applyFilters"
                />
            </div>
        </div>

        <Card>
            <CardContent class="p-0">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>{{ t('expenses.date') }}</TableHead>
                            <TableHead>{{
                                t('expenses.expenseTitle')
                            }}</TableHead>
                            <TableHead>{{ t('expenses.category') }}</TableHead>
                            <TableHead>{{ t('purchases.branch') }}</TableHead>
                            <TableHead>{{ t('suppliers.method') }}</TableHead>
                            <TableHead numeric>{{
                                t('suppliers.amount')
                            }}</TableHead>
                            <TableHead v-if="canManage" align="right">{{
                                t('common.actions')
                            }}</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableEmpty
                            v-if="expenses.data.length === 0"
                            :colspan="canManage ? 7 : 6"
                            :message="t('common.noRecords')"
                        />
                        <TableRow v-for="e in expenses.data" :key="e.id">
                            <TableCell
                                class="text-muted-foreground tabular-nums"
                            >
                                {{ String(e.expense_date).slice(0, 10) }}
                            </TableCell>
                            <TableCell class="font-medium">{{
                                e.title
                            }}</TableCell>
                            <TableCell class="text-muted-foreground">{{
                                e.category?.name || '—'
                            }}</TableCell>
                            <TableCell class="text-muted-foreground">{{
                                e.branch?.name
                            }}</TableCell>
                            <TableCell class="capitalize">{{
                                e.payment_method
                            }}</TableCell>
                            <TableCell numeric
                                ><MoneyText :amount="e.amount" tone="negative"
                            /></TableCell>
                            <TableCell v-if="canManage" align="right">
                                <div class="inline-flex items-center gap-1">
                                    <Button
                                        type="button"
                                        variant="ghost"
                                        size="icon-sm"
                                        @click="openEdit(e)"
                                    >
                                        <Pencil class="size-4" />
                                    </Button>
                                    <Button
                                        type="button"
                                        variant="ghost"
                                        size="icon-sm"
                                        class="text-destructive"
                                        @click="deleteTarget = e"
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
                        editing ? t('common.edit') : t('expenses.add')
                    }}</DialogTitle>
                </DialogHeader>
                <form class="grid gap-4" @submit.prevent="submit">
                    <FormField
                        :label="t('expenses.expenseTitle')"
                        :error="form.errors.title"
                        required
                    >
                        <Input v-model="form.title" required />
                    </FormField>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <FormField
                            :label="t('purchases.branch')"
                            :error="form.errors.branch_id"
                            required
                        >
                            <Select v-model="form.branch_id">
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
                            :label="t('expenses.category')"
                            :error="form.errors.expense_category_id"
                        >
                            <Select v-model="form.expense_category_id">
                                <SelectTrigger
                                    ><SelectValue placeholder="Select category"
                                /></SelectTrigger>
                                <SelectContent>
                                    <SelectItem
                                        v-for="c in categories"
                                        :key="c.id"
                                        :value="String(c.id)"
                                    >
                                        {{ c.name }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </FormField>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-3">
                        <FormField
                            :label="t('suppliers.amount')"
                            :error="form.errors.amount"
                            required
                        >
                            <Input
                                v-model="form.amount"
                                type="number"
                                step="0.01"
                                min="0.01"
                                required
                            />
                        </FormField>
                        <FormField
                            :label="t('suppliers.method')"
                            :error="form.errors.payment_method"
                            required
                        >
                            <Select v-model="form.payment_method">
                                <SelectTrigger><SelectValue /></SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="cash">Cash</SelectItem>
                                    <SelectItem value="bkash">bKash</SelectItem>
                                    <SelectItem value="nagad">Nagad</SelectItem>
                                    <SelectItem value="bank">Bank</SelectItem>
                                </SelectContent>
                            </Select>
                        </FormField>
                        <FormField
                            :label="t('expenses.date')"
                            :error="form.errors.expense_date"
                            required
                        >
                            <Input
                                v-model="form.expense_date"
                                type="date"
                                required
                            />
                        </FormField>
                    </div>
                    <FormField
                        :label="t('catalog.note')"
                        :error="form.errors.note"
                    >
                        <Textarea v-model="form.note" rows="2" />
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
                            {{ t('common.save') }}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>

        <Dialog v-model:open="catModalOpen">
            <DialogContent class="sm:max-w-sm">
                <DialogHeader>
                    <DialogTitle>{{ t('expenses.addCategory') }}</DialogTitle>
                </DialogHeader>
                <form class="grid gap-4" @submit.prevent="submitCat">
                    <FormField
                        label="Category Name"
                        :error="catForm.errors.name"
                        required
                    >
                        <Input v-model="catForm.name" required />
                    </FormField>
                    <DialogFooter>
                        <Button
                            type="button"
                            variant="outline"
                            @click="catModalOpen = false"
                        >
                            {{ t('common.cancel') }}
                        </Button>
                        <Button type="submit" :disabled="catForm.processing">
                            <Spinner v-if="catForm.processing" />
                            {{ t('common.save') }}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>

        <ConfirmDialog
            :open="Boolean(deleteTarget)"
            :title="t('common.delete')"
            description="Are you sure you want to delete this expense?"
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
