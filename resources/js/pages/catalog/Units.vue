<script setup>
import { ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Pencil, Plus, Trash2 } from '@lucide/vue';
import CatalogTabs from '@/components/CatalogTabs.vue';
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
import { useI18n } from '@/composables/useI18n';

defineProps({
    units: { type: Array, default: () => [] },
    canManage: { type: Boolean, default: false },
});

const { t } = useI18n();

const modalOpen = ref(false);
const editing = ref(null);
const deleteTarget = ref(null);
const deleting = ref(false);

const form = useForm({
    name: '',
    short_name: '',
    allow_decimal: false,
});

const openCreate = () => {
    editing.value = null;
    form.reset();
    form.clearErrors();
    form.allow_decimal = false;
    modalOpen.value = true;
};

const openEdit = (unit) => {
    editing.value = unit;
    form.clearErrors();
    form.name = unit.name;
    form.short_name = unit.short_name;
    form.allow_decimal = Boolean(unit.allow_decimal);
    modalOpen.value = true;
};

const submit = () => {
    if (editing.value) {
        form.put(`/units/${editing.value.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                modalOpen.value = false;
            },
        });
        return;
    }

    form.post('/units', {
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
    router.delete(`/units/${deleteTarget.value.id}`, {
        preserveScroll: true,
        onFinish: () => {
            deleting.value = false;
            deleteTarget.value = null;
        },
    });
};
</script>

<template>
    <Head :title="t('catalog.units')" />

    <div class="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
        <PageHeader :title="t('catalog.units')">
            <template v-if="canManage" #actions>
                <Button type="button" @click="openCreate">
                    <Plus class="size-4" />
                    {{ t('catalog.addUnit') }}
                </Button>
            </template>
        </PageHeader>

        <CatalogTabs />

        <Card>
            <CardContent class="p-0">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>{{ t('catalog.unit') }}</TableHead>
                            <TableHead>{{ t('catalog.shortName') }}</TableHead>
                            <TableHead>{{
                                t('catalog.allowDecimal')
                            }}</TableHead>
                            <TableHead numeric>{{
                                t('catalog.products')
                            }}</TableHead>
                            <TableHead v-if="canManage" align="right">{{
                                t('common.actions')
                            }}</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableEmpty
                            v-if="units.length === 0"
                            :colspan="canManage ? 5 : 4"
                            :message="t('common.noRecords')"
                        />
                        <TableRow v-for="unit in units" :key="unit.id">
                            <TableCell class="font-medium">{{
                                unit.name
                            }}</TableCell>
                            <TableCell class="text-muted-foreground">{{
                                unit.short_name
                            }}</TableCell>
                            <TableCell>
                                <Badge
                                    :variant="
                                        unit.allow_decimal
                                            ? 'default'
                                            : 'secondary'
                                    "
                                >
                                    {{
                                        unit.allow_decimal
                                            ? t('common.yes')
                                            : t('common.no')
                                    }}
                                </Badge>
                            </TableCell>
                            <TableCell numeric>{{
                                unit.products_count
                            }}</TableCell>
                            <TableCell v-if="canManage" align="right">
                                <div class="inline-flex items-center gap-1">
                                    <Button
                                        type="button"
                                        variant="ghost"
                                        size="icon-sm"
                                        @click="openEdit(unit)"
                                    >
                                        <Pencil class="size-4" />
                                    </Button>
                                    <Button
                                        type="button"
                                        variant="ghost"
                                        size="icon-sm"
                                        class="text-destructive hover:text-destructive"
                                        @click="deleteTarget = unit"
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
                        editing ? t('common.edit') : t('catalog.addUnit')
                    }}</DialogTitle>
                </DialogHeader>
                <form class="grid gap-4" @submit.prevent="submit">
                    <FormField
                        label="Name"
                        for-id="unit-name"
                        :error="form.errors.name"
                        required
                    >
                        <Input
                            id="unit-name"
                            v-model="form.name"
                            placeholder="Kilogram"
                            required
                        />
                    </FormField>

                    <FormField
                        :label="t('catalog.shortName')"
                        for-id="unit-short"
                        :error="form.errors.short_name"
                        required
                    >
                        <Input
                            id="unit-short"
                            v-model="form.short_name"
                            placeholder="kg"
                            required
                        />
                    </FormField>

                    <Label
                        for="unit-decimal"
                        class="flex items-center gap-2 text-sm font-normal"
                    >
                        <Checkbox
                            id="unit-decimal"
                            v-model="form.allow_decimal"
                        />
                        <span>{{ t('catalog.allowDecimal') }}</span>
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
            :title="t('common.delete')"
            description="Are you sure you want to delete this unit?"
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
