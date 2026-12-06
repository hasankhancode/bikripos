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
    categories: { type: Array, default: () => [] },
    canManage: { type: Boolean, default: false },
});

const { t } = useI18n();

const modalOpen = ref(false);
const editing = ref(null);
const deleteTarget = ref(null);
const deleting = ref(false);

const form = useForm({
    name: '',
    parent_id: '',
    is_active: true,
});

const openCreate = () => {
    editing.value = null;
    form.reset();
    form.clearErrors();
    form.is_active = true;
    modalOpen.value = true;
};

const openEdit = (cat) => {
    editing.value = cat;
    form.clearErrors();
    form.name = cat.name;
    form.parent_id = cat.parent_id ? String(cat.parent_id) : '';
    form.is_active = Boolean(cat.is_active);
    modalOpen.value = true;
};

const submit = () => {
    const payload = form.transform((data) => ({
        ...data,
        parent_id: data.parent_id ? Number(data.parent_id) : null,
    }));

    if (editing.value) {
        payload.put(`/categories/${editing.value.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                modalOpen.value = false;
            },
        });
        return;
    }

    payload.post('/categories', {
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
    router.delete(`/categories/${deleteTarget.value.id}`, {
        preserveScroll: true,
        onFinish: () => {
            deleting.value = false;
            deleteTarget.value = null;
        },
    });
};
</script>

<template>
    <Head :title="t('catalog.categories')" />

    <div class="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
        <PageHeader :title="t('catalog.categories')">
            <template v-if="canManage" #actions>
                <Button type="button" @click="openCreate">
                    <Plus class="size-4" />
                    {{ t('catalog.addCategory') }}
                </Button>
            </template>
        </PageHeader>

        <CatalogTabs />

        <Card>
            <CardContent class="p-0">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>{{ t('catalog.categories') }}</TableHead>
                            <TableHead>Parent</TableHead>
                            <TableHead numeric>{{
                                t('catalog.products')
                            }}</TableHead>
                            <TableHead>{{ t('common.status') }}</TableHead>
                            <TableHead v-if="canManage" align="right">{{
                                t('common.actions')
                            }}</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableEmpty
                            v-if="categories.length === 0"
                            :colspan="canManage ? 5 : 4"
                            :message="t('common.noRecords')"
                        />
                        <TableRow v-for="cat in categories" :key="cat.id">
                            <TableCell class="font-medium">{{
                                cat.name
                            }}</TableCell>
                            <TableCell class="text-muted-foreground">{{
                                cat.parent?.name || '—'
                            }}</TableCell>
                            <TableCell numeric>{{
                                cat.products_count
                            }}</TableCell>
                            <TableCell>
                                <Badge
                                    :variant="
                                        cat.is_active ? 'default' : 'secondary'
                                    "
                                >
                                    {{
                                        cat.is_active
                                            ? t('common.active')
                                            : t('common.inactive')
                                    }}
                                </Badge>
                            </TableCell>
                            <TableCell v-if="canManage" align="right">
                                <div class="inline-flex items-center gap-1">
                                    <Button
                                        type="button"
                                        variant="ghost"
                                        size="icon-sm"
                                        @click="openEdit(cat)"
                                    >
                                        <Pencil class="size-4" />
                                    </Button>
                                    <Button
                                        type="button"
                                        variant="ghost"
                                        size="icon-sm"
                                        class="text-destructive hover:text-destructive"
                                        @click="deleteTarget = cat"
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
                            editing
                                ? t('common.edit')
                                : t('catalog.addCategory')
                        }}
                    </DialogTitle>
                </DialogHeader>
                <form class="grid gap-4" @submit.prevent="submit">
                    <FormField
                        label="Name"
                        for-id="cat-name"
                        :error="form.errors.name"
                        required
                    >
                        <Input id="cat-name" v-model="form.name" required />
                    </FormField>

                    <FormField
                        label="Parent Category"
                        for-id="cat-parent"
                        :error="form.errors.parent_id"
                    >
                        <Select v-model="form.parent_id">
                            <SelectTrigger id="cat-parent">
                                <SelectValue placeholder="None" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem
                                    v-for="cat in categories.filter(
                                        (c) => c.id !== editing?.id,
                                    )"
                                    :key="cat.id"
                                    :value="String(cat.id)"
                                >
                                    {{ cat.name }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                    </FormField>

                    <Label
                        for="cat-active"
                        class="flex items-center gap-2 text-sm font-normal"
                    >
                        <Checkbox id="cat-active" v-model="form.is_active" />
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
            :title="t('common.delete')"
            description="Are you sure you want to delete this category?"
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
