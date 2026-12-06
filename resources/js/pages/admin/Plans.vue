<script setup>
import { ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Pencil, Plus } from '@lucide/vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { Checkbox } from '@/components/ui/checkbox';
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
});

const { t } = useI18n();

const modalOpen = ref(false);
const editing = ref(null);

const form = useForm({
    name: '',
    slug: '',
    price_monthly: 0,
    price_yearly: 0,
    max_branches: 1,
    max_users: 3,
    max_products: 500,
    is_active: true,
});

const openCreate = () => {
    editing.value = null;
    form.reset();
    form.clearErrors();
    form.is_active = true;
    modalOpen.value = true;
};

const openEdit = (plan) => {
    editing.value = plan;
    form.clearErrors();
    form.name = plan.name;
    form.slug = plan.slug;
    form.price_monthly = Number(plan.price_monthly);
    form.price_yearly = Number(plan.price_yearly);
    form.max_branches = plan.max_branches;
    form.max_users = plan.max_users;
    form.max_products = plan.max_products;
    form.is_active = Boolean(plan.is_active);
    modalOpen.value = true;
};

const submit = () => {
    if (editing.value) {
        form.put(`/admin/plans/${editing.value.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                modalOpen.value = false;
            },
        });
        return;
    }

    form.post('/admin/plans', {
        preserveScroll: true,
        onSuccess: () => {
            modalOpen.value = false;
        },
    });
};
</script>

<template>
    <Head title="Plans & Pricing" />

    <div class="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Plans & Pricing"
            description="Create and manage SaaS subscription plans and limits"
        >
            <template #actions>
                <Button type="button" @click="openCreate">
                    <Plus class="size-4" />
                    Create Plan
                </Button>
            </template>
        </PageHeader>

        <Card>
            <CardContent class="p-0">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>Plan</TableHead>
                            <TableHead numeric>Monthly</TableHead>
                            <TableHead numeric>Yearly</TableHead>
                            <TableHead numeric>Branches</TableHead>
                            <TableHead numeric>Staff</TableHead>
                            <TableHead numeric>Products</TableHead>
                            <TableHead>Status</TableHead>
                            <TableHead align="right">Actions</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableEmpty
                            v-if="plans.length === 0"
                            :colspan="8"
                            :message="t('common.noRecords')"
                        />
                        <TableRow v-for="plan in plans" :key="plan.id">
                            <TableCell>
                                <div class="font-medium">{{ plan.name }}</div>
                                <div class="text-xs text-muted-foreground">
                                    {{ plan.slug }}
                                </div>
                            </TableCell>
                            <TableCell numeric
                                ><MoneyText :amount="plan.price_monthly"
                            /></TableCell>
                            <TableCell numeric
                                ><MoneyText :amount="plan.price_yearly"
                            /></TableCell>
                            <TableCell numeric>{{
                                plan.max_branches
                            }}</TableCell>
                            <TableCell numeric>{{ plan.max_users }}</TableCell>
                            <TableCell numeric>{{
                                plan.max_products
                            }}</TableCell>
                            <TableCell>
                                <Badge
                                    :variant="
                                        plan.is_active ? 'default' : 'secondary'
                                    "
                                >
                                    {{ plan.is_active ? 'Active' : 'Inactive' }}
                                </Badge>
                            </TableCell>
                            <TableCell align="right">
                                <Button
                                    type="button"
                                    variant="ghost"
                                    size="icon-sm"
                                    @click="openEdit(plan)"
                                >
                                    <Pencil class="size-4" />
                                </Button>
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
                        editing ? 'Edit Plan' : 'Create Plan'
                    }}</DialogTitle>
                </DialogHeader>
                <form class="grid gap-4" @submit.prevent="submit">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <FormField
                            label="Plan Name"
                            :error="form.errors.name"
                            required
                        >
                            <Input v-model="form.name" required />
                        </FormField>
                        <FormField
                            v-if="!editing"
                            label="Slug"
                            :error="form.errors.slug"
                            required
                        >
                            <Input
                                v-model="form.slug"
                                placeholder="pro-plan"
                                required
                            />
                        </FormField>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <FormField
                            label="Monthly Price (৳)"
                            :error="form.errors.price_monthly"
                            required
                        >
                            <Input
                                v-model="form.price_monthly"
                                type="number"
                                step="0.01"
                                min="0"
                                required
                            />
                        </FormField>
                        <FormField
                            label="Yearly Price (৳)"
                            :error="form.errors.price_yearly"
                            required
                        >
                            <Input
                                v-model="form.price_yearly"
                                type="number"
                                step="0.01"
                                min="0"
                                required
                            />
                        </FormField>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-3">
                        <FormField
                            label="Max Branches"
                            :error="form.errors.max_branches"
                            required
                        >
                            <Input
                                v-model="form.max_branches"
                                type="number"
                                min="1"
                                required
                            />
                        </FormField>
                        <FormField
                            label="Max Staff"
                            :error="form.errors.max_users"
                            required
                        >
                            <Input
                                v-model="form.max_users"
                                type="number"
                                min="1"
                                required
                            />
                        </FormField>
                        <FormField
                            label="Max Products"
                            :error="form.errors.max_products"
                            required
                        >
                            <Input
                                v-model="form.max_products"
                                type="number"
                                min="1"
                                required
                            />
                        </FormField>
                    </div>
                    <Label
                        for="plan-active"
                        class="flex items-center gap-2 text-sm font-normal"
                    >
                        <Checkbox id="plan-active" v-model="form.is_active" />
                        <span>Active</span>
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
    </div>
</template>
