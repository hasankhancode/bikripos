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

const props = defineProps({
    staff: { type: Array, default: () => [] },
    branches: { type: Array, default: () => [] },
});

const { t } = useI18n();

const modalOpen = ref(false);
const editingMember = ref(null);
const deleteTarget = ref(null);
const deleting = ref(false);

const form = useForm({
    name: '',
    email: '',
    phone: '',
    role: 'cashier',
    default_branch_id: '',
    password: '',
    password_confirmation: '',
    is_active: true,
});

const openCreate = () => {
    editingMember.value = null;
    form.reset();
    form.clearErrors();
    form.role = 'cashier';
    form.default_branch_id = props.branches[0]
        ? String(props.branches[0].id)
        : '';
    form.is_active = true;
    modalOpen.value = true;
};

const openEdit = (member) => {
    editingMember.value = member;
    form.clearErrors();
    form.name = member.name;
    form.email = member.email;
    form.phone = member.phone ?? '';
    form.role = member.role;
    form.default_branch_id = member.default_branch_id
        ? String(member.default_branch_id)
        : '';
    form.password = '';
    form.password_confirmation = '';
    form.is_active = Boolean(member.is_active);
    modalOpen.value = true;
};

const submit = () => {
    if (editingMember.value) {
        form.put(`/staff/${editingMember.value.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                modalOpen.value = false;
            },
        });
        return;
    }

    form.post('/staff', {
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
    router.delete(`/staff/${deleteTarget.value.id}`, {
        preserveScroll: true,
        onFinish: () => {
            deleting.value = false;
            deleteTarget.value = null;
        },
    });
};
</script>

<template>
    <Head :title="t('staff.title')" />

    <div class="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
        <PageHeader
            :title="t('staff.title')"
            :description="t('staff.subtitle')"
        >
            <template #actions>
                <Button type="button" @click="openCreate">
                    <Plus class="size-4" />
                    {{ t('staff.add') }}
                </Button>
            </template>
        </PageHeader>

        <Card>
            <CardContent class="p-0">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>{{ t('staff.name') }}</TableHead>
                            <TableHead>{{ t('staff.phone') }}</TableHead>
                            <TableHead>{{ t('staff.email') }}</TableHead>
                            <TableHead>{{ t('staff.role') }}</TableHead>
                            <TableHead>{{ t('staff.branch') }}</TableHead>
                            <TableHead>{{ t('common.status') }}</TableHead>
                            <TableHead align="right">{{
                                t('common.actions')
                            }}</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableEmpty
                            v-if="staff.length === 0"
                            :colspan="7"
                            :message="t('common.noRecords')"
                        />
                        <TableRow v-for="member in staff" :key="member.id">
                            <TableCell class="font-medium">{{
                                member.name
                            }}</TableCell>
                            <TableCell class="tabular-nums">{{
                                member.phone || '—'
                            }}</TableCell>
                            <TableCell class="text-muted-foreground">{{
                                member.email
                            }}</TableCell>
                            <TableCell>
                                <Badge variant="secondary" class="capitalize">
                                    {{ member.role }}
                                </Badge>
                            </TableCell>
                            <TableCell class="text-muted-foreground">
                                {{ member.default_branch?.name || '—' }}
                            </TableCell>
                            <TableCell>
                                <Badge
                                    :variant="
                                        member.is_active
                                            ? 'default'
                                            : 'secondary'
                                    "
                                >
                                    {{
                                        member.is_active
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
                                        @click="openEdit(member)"
                                    >
                                        <Pencil class="size-4" />
                                    </Button>
                                    <Button
                                        v-if="member.role !== 'owner'"
                                        type="button"
                                        variant="ghost"
                                        size="icon-sm"
                                        class="text-destructive hover:text-destructive"
                                        @click="deleteTarget = member"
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
                            editingMember
                                ? t('staff.editTitle')
                                : t('staff.createTitle')
                        }}
                    </DialogTitle>
                </DialogHeader>

                <form class="grid gap-4" @submit.prevent="submit">
                    <FormField
                        :label="t('staff.name')"
                        for-id="staff-name"
                        :error="form.errors.name"
                        required
                    >
                        <Input id="staff-name" v-model="form.name" required />
                    </FormField>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <FormField
                            :label="t('staff.phone')"
                            for-id="staff-phone"
                            :error="form.errors.phone"
                            required
                        >
                            <Input
                                id="staff-phone"
                                v-model="form.phone"
                                placeholder="017XXXXXXXX"
                                required
                            />
                        </FormField>

                        <FormField
                            :label="t('staff.email')"
                            for-id="staff-email"
                            :error="form.errors.email"
                            required
                        >
                            <Input
                                id="staff-email"
                                v-model="form.email"
                                type="email"
                                required
                            />
                        </FormField>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <FormField
                            :label="t('staff.role')"
                            for-id="staff-role"
                            :error="form.errors.role"
                            required
                        >
                            <Select
                                v-model="form.role"
                                :disabled="editingMember?.role === 'owner'"
                            >
                                <SelectTrigger id="staff-role">
                                    <SelectValue />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem
                                        v-if="editingMember?.role === 'owner'"
                                        value="owner"
                                    >
                                        Owner
                                    </SelectItem>
                                    <SelectItem value="manager"
                                        >Manager</SelectItem
                                    >
                                    <SelectItem value="cashier"
                                        >Cashier</SelectItem
                                    >
                                    <SelectItem value="accountant"
                                        >Accountant</SelectItem
                                    >
                                </SelectContent>
                            </Select>
                        </FormField>

                        <FormField
                            :label="t('staff.branch')"
                            for-id="staff-branch"
                            :error="form.errors.default_branch_id"
                            required
                        >
                            <Select v-model="form.default_branch_id">
                                <SelectTrigger id="staff-branch">
                                    <SelectValue />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem
                                        v-for="branch in branches"
                                        :key="branch.id"
                                        :value="String(branch.id)"
                                    >
                                        {{ branch.name }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </FormField>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <FormField
                            :label="t('staff.password')"
                            for-id="staff-password"
                            :error="form.errors.password"
                            :hint="editingMember ? t('staff.passwordHint') : ''"
                            :required="!editingMember"
                        >
                            <Input
                                id="staff-password"
                                v-model="form.password"
                                type="password"
                                :required="!editingMember"
                            />
                        </FormField>

                        <FormField
                            :label="t('auth.confirmPasswordLabel')"
                            for-id="staff-password-confirmation"
                            :required="!editingMember || Boolean(form.password)"
                        >
                            <Input
                                id="staff-password-confirmation"
                                v-model="form.password_confirmation"
                                type="password"
                                :required="
                                    !editingMember || Boolean(form.password)
                                "
                            />
                        </FormField>
                    </div>

                    <Label
                        for="staff-active"
                        class="flex items-center gap-2 text-sm font-normal"
                    >
                        <Checkbox id="staff-active" v-model="form.is_active" />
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
            :title="t('staff.deleteTitle')"
            :description="t('staff.deleteConfirm')"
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
