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
    brands: { type: Array, default: () => [] },
    canManage: { type: Boolean, default: false },
});

const { t } = useI18n();

const modalOpen = ref(false);
const editing = ref(null);
const deleteTarget = ref(null);
const deleting = ref(false);
const previewUrl = ref(null);

const form = useForm({
    name: '',
    logo: null,
    is_active: true,
});

const openCreate = () => {
    editing.value = null;
    previewUrl.value = null;
    form.reset();
    form.clearErrors();
    form.logo = null;
    form.is_active = true;
    modalOpen.value = true;
};

const openEdit = (brand) => {
    editing.value = brand;
    previewUrl.value = brand.logo_path ? `/storage/${brand.logo_path}` : null;
    form.clearErrors();
    form.name = brand.name;
    form.logo = null;
    form.is_active = Boolean(brand.is_active);
    modalOpen.value = true;
};

const onLogoChange = (event) => {
    const file = event.target.files?.[0] ?? null;
    form.logo = file;
    if (file) {
        previewUrl.value = URL.createObjectURL(file);
    }
};

const submit = () => {
    if (editing.value) {
        form.transform((data) => ({
            ...data,
            _method: 'put',
        })).post(`/brands/${editing.value.id}`, {
            preserveScroll: true,
            forceFormData: true,
            onSuccess: () => {
                modalOpen.value = false;
            },
        });
        return;
    }

    form.post('/brands', {
        preserveScroll: true,
        forceFormData: true,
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
    router.delete(`/brands/${deleteTarget.value.id}`, {
        preserveScroll: true,
        onFinish: () => {
            deleting.value = false;
            deleteTarget.value = null;
        },
    });
};
</script>

<template>
    <Head :title="t('catalog.brands')" />

    <div class="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
        <PageHeader :title="t('catalog.brands')">
            <template v-if="canManage" #actions>
                <Button type="button" @click="openCreate">
                    <Plus class="size-4" />
                    {{ t('catalog.addBrand') }}
                </Button>
            </template>
        </PageHeader>

        <CatalogTabs />

        <Card>
            <CardContent class="p-0">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>{{ t('catalog.brand') }}</TableHead>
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
                            v-if="brands.length === 0"
                            :colspan="canManage ? 4 : 3"
                            :message="t('common.noRecords')"
                        />
                        <TableRow v-for="brand in brands" :key="brand.id">
                            <TableCell class="font-medium">
                                <div class="flex items-center gap-2.5">
                                    <img
                                        v-if="brand.logo_path"
                                        :src="`/storage/${brand.logo_path}`"
                                        :alt="brand.name"
                                        class="size-8 rounded border border-border object-cover"
                                    />
                                    <span>{{ brand.name }}</span>
                                </div>
                            </TableCell>
                            <TableCell numeric>{{
                                brand.products_count
                            }}</TableCell>
                            <TableCell>
                                <Badge
                                    :variant="
                                        brand.is_active
                                            ? 'default'
                                            : 'secondary'
                                    "
                                >
                                    {{
                                        brand.is_active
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
                                        @click="openEdit(brand)"
                                    >
                                        <Pencil class="size-4" />
                                    </Button>
                                    <Button
                                        type="button"
                                        variant="ghost"
                                        size="icon-sm"
                                        class="text-destructive hover:text-destructive"
                                        @click="deleteTarget = brand"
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
                        editing ? t('common.edit') : t('catalog.addBrand')
                    }}</DialogTitle>
                </DialogHeader>
                <form class="grid gap-4" @submit.prevent="submit">
                    <FormField
                        label="Name"
                        for-id="brand-name"
                        :error="form.errors.name"
                        required
                    >
                        <Input id="brand-name" v-model="form.name" required />
                    </FormField>

                    <FormField
                        label="Brand Logo (Optional)"
                        for-id="brand-logo"
                        :error="form.errors.logo"
                    >
                        <div class="flex items-center gap-3">
                            <img
                                v-if="previewUrl"
                                :src="previewUrl"
                                alt="Brand logo"
                                class="size-10 rounded border border-border object-cover"
                            />
                            <Input
                                id="brand-logo"
                                type="file"
                                accept="image/png,image/jpeg,image/webp"
                                @change="onLogoChange"
                            />
                        </div>
                    </FormField>

                    <Label
                        for="brand-active"
                        class="flex items-center gap-2 text-sm font-normal"
                    >
                        <Checkbox id="brand-active" v-model="form.is_active" />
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
            description="Are you sure you want to delete this brand?"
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
