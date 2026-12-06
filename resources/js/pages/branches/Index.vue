<script setup>
import { ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Pencil, Plus, Trash2 } from '@lucide/vue';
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
import { Textarea } from '@/components/ui/textarea';
import { useI18n } from '@/composables/useI18n';

defineProps({
    branches: { type: Array, default: () => [] },
    canCreate: { type: Boolean, default: false },
});

const { t } = useI18n();

const modalOpen = ref(false);
const editingBranch = ref(null);
const deleteTarget = ref(null);
const deleting = ref(false);

const form = useForm({
    name: '',
    code: '',
    phone: '',
    address: '',
    is_active: true,
});

const openCreate = () => {
    editingBranch.value = null;
    form.reset();
    form.clearErrors();
    form.is_active = true;
    modalOpen.value = true;
};

const openEdit = (branch) => {
    editingBranch.value = branch;
    form.clearErrors();
    form.name = branch.name;
    form.code = branch.code ?? '';
    form.phone = branch.phone ?? '';
    form.address = branch.address ?? '';
    form.is_active = Boolean(branch.is_active);
    modalOpen.value = true;
};

const submit = () => {
    if (editingBranch.value) {
        form.put(`/branches/${editingBranch.value.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                modalOpen.value = false;
            },
        });
        return;
    }

    form.post('/branches', {
        preserveScroll: true,
        onSuccess: () => {
            modalOpen.value = false;
        },
    });
};

const confirmDelete = () => {
    if (!deleteTarget.value) {
        return;
    }

    deleting.value = true;
    router.delete(`/branches/${deleteTarget.value.id}`, {
        preserveScroll: true,
        onFinish: () => {
            deleting.value = false;
            deleteTarget.value = null;
        },
    });
};
</script>

<template>
    <Head :title="t('branches.title')" />

    <div class="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
        <PageHeader
            :title="t('branches.title')"
            :description="t('branches.subtitle')"
        >
            <template v-if="canCreate" #actions>
                <Button type="button" @click="openCreate">
                    <Plus class="size-4" />
                    {{ t('branches.add') }}
                </Button>
            </template>
        </PageHeader>

        <Card>
            <CardContent class="p-0">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>{{ t('branches.name') }}</TableHead>
                            <TableHead>{{ t('branches.code') }}</TableHead>
                            <TableHead>{{ t('branches.phone') }}</TableHead>
                            <TableHead>{{ t('branches.address') }}</TableHead>
                            <TableHead>{{ t('common.status') }}</TableHead>
                            <TableHead align="right">{{
                                t('common.actions')
                            }}</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableEmpty
                            v-if="branches.length === 0"
                            :colspan="6"
                            :message="t('common.noRecords')"
                        />
                        <TableRow v-for="branch in branches" :key="branch.id">
                            <TableCell class="font-medium">
                                <div class="flex items-center gap-2">
                                    <span>{{ branch.name }}</span>
                                    <Badge
                                        v-if="branch.is_main"
                                        variant="secondary"
                                    >
                                        {{ t('branches.main') }}
                                    </Badge>
                                </div>
                            </TableCell>
                            <TableCell
                                class="text-muted-foreground tabular-nums"
                            >
                                {{ branch.code || '—' }}
                            </TableCell>
                            <TableCell class="tabular-nums">
                                {{ branch.phone || '—' }}
                            </TableCell>
                            <TableCell
                                class="max-w-xs truncate text-muted-foreground"
                            >
                                {{ branch.address || '—' }}
                            </TableCell>
                            <TableCell>
                                <Badge
                                    :variant="
                                        branch.is_active
                                            ? 'default'
                                            : 'secondary'
                                    "
                                >
                                    {{
                                        branch.is_active
                                            ? t('common.active')
                                            : t('common.inactive')
                                    }}
                                </Badge>
                            </TableCell>
                            <TableCell align="right">
                                <div class="inline-flex items-center gap-1">
                                    <Button
                                        type="button"
                                        variant="ghost"
                                        size="icon-sm"
                                        @click="openEdit(branch)"
                                    >
                                        <Pencil class="size-4" />
                                    </Button>
                                    <Button
                                        v-if="!branch.is_main"
                                        type="button"
                                        variant="ghost"
                                        size="icon-sm"
                                        class="text-destructive hover:text-destructive"
                                        @click="deleteTarget = branch"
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
                    <DialogTitle>
                        {{
                            editingBranch
                                ? t('branches.editTitle')
                                : t('branches.createTitle')
                        }}
                    </DialogTitle>
                </DialogHeader>

                <form class="grid gap-4" @submit.prevent="submit">
                    <FormField
                        :label="t('branches.name')"
                        for-id="branch-name"
                        :error="form.errors.name"
                        required
                    >
                        <Input id="branch-name" v-model="form.name" required />
                    </FormField>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <FormField
                            :label="t('branches.code')"
                            for-id="branch-code"
                            :error="form.errors.code"
                        >
                            <Input
                                id="branch-code"
                                v-model="form.code"
                                placeholder="MIRPUR-1"
                            />
                        </FormField>

                        <FormField
                            :label="t('branches.phone')"
                            for-id="branch-phone"
                            :error="form.errors.phone"
                        >
                            <Input
                                id="branch-phone"
                                v-model="form.phone"
                                placeholder="017XXXXXXXX"
                            />
                        </FormField>
                    </div>

                    <FormField
                        :label="t('branches.address')"
                        for-id="branch-address"
                        :error="form.errors.address"
                    >
                        <Textarea
                            id="branch-address"
                            v-model="form.address"
                            rows="2"
                        />
                    </FormField>

                    <Label
                        for="branch-active"
                        class="flex items-center gap-2 text-sm font-normal"
                    >
                        <Checkbox id="branch-active" v-model="form.is_active" />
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

        <ConfirmDialog
            :open="Boolean(deleteTarget)"
            :title="t('branches.deleteTitle')"
            :description="t('branches.deleteConfirm')"
            :confirm-label="t('common.delete')"
            :cancel-label="t('common.cancel')"
            :processing="deleting"
            @update:open="
                (val) => {
                    if (!val) deleteTarget = null;
                }
            "
            @confirm="confirmDelete"
        />
    </div>
</template>
