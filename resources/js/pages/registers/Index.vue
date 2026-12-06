<script setup>
import { ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Lock, Unlock } from '@lucide/vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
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

const props = defineProps({
    openRegister: { type: Object, default: null },
    liveExpectedCash: { type: Number, default: null },
    history: { type: Array, default: () => [] },
    branches: { type: Array, default: () => [] },
    activeBranchId: { type: Number, required: true },
});

const { t } = useI18n();

const openModal = ref(false);
const closeModal = ref(false);

const openForm = useForm({
    branch_id: String(props.activeBranchId),
    opening_cash: 0,
    note: '',
});

const closeForm = useForm({
    closing_cash: props.liveExpectedCash ?? 0,
    note: '',
});

const submitOpen = () => {
    openForm
        .transform((d) => ({ ...d, branch_id: Number(d.branch_id) }))
        .post('/registers/open', {
            preserveScroll: true,
            onSuccess: () => {
                openModal.value = false;
            },
        });
};

const submitClose = () => {
    if (!props.openRegister) {
        return;
    }
    closeForm.post(`/registers/${props.openRegister.id}/close`, {
        preserveScroll: true,
        onSuccess: () => {
            closeModal.value = false;
        },
    });
};
</script>

<template>
    <Head :title="t('registers.title')" />

    <div class="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
        <PageHeader
            :title="t('registers.title')"
            :description="t('registers.subtitle')"
        >
            <template #actions>
                <Button
                    v-if="!openRegister"
                    type="button"
                    @click="openModal = true"
                >
                    <Unlock class="size-4" />
                    {{ t('registers.openShift') }}
                </Button>
                <Button
                    v-else
                    type="button"
                    variant="destructive"
                    @click="
                        closeForm.closing_cash = liveExpectedCash ?? 0;
                        closeModal = true;
                    "
                >
                    <Lock class="size-4" />
                    {{ t('registers.closeShift') }}
                </Button>
            </template>
        </PageHeader>

        <Card v-if="openRegister">
            <CardHeader>
                <CardTitle class="flex items-center justify-between text-base">
                    <span>Active Shift — {{ openRegister.branch?.name }}</span>
                    <Badge>Open</Badge>
                </CardTitle>
            </CardHeader>
            <CardContent class="grid gap-4 sm:grid-cols-3">
                <div>
                    <div class="text-xs text-muted-foreground">
                        {{ t('registers.openingCash') }}
                    </div>
                    <MoneyText
                        :amount="openRegister.opening_cash"
                        class="mt-1 text-xl font-semibold"
                    />
                </div>
                <div>
                    <div class="text-xs text-muted-foreground">
                        {{ t('registers.expectedCash') }}
                    </div>
                    <MoneyText
                        :amount="liveExpectedCash ?? 0"
                        tone="positive"
                        class="mt-1 text-xl font-semibold"
                    />
                </div>
                <div>
                    <div class="text-xs text-muted-foreground">
                        {{ t('registers.openedAt') }}
                    </div>
                    <div class="mt-1 text-sm font-medium tabular-nums">
                        {{
                            String(openRegister.opened_at)
                                .slice(0, 16)
                                .replace('T', ' ')
                        }}
                    </div>
                </div>
            </CardContent>
        </Card>

        <Card>
            <CardHeader>
                <CardTitle class="text-base">{{
                    t('registers.history')
                }}</CardTitle>
            </CardHeader>
            <CardContent class="p-0">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>{{ t('registers.openedAt') }}</TableHead>
                            <TableHead>Cashier</TableHead>
                            <TableHead numeric>{{
                                t('registers.openingCash')
                            }}</TableHead>
                            <TableHead numeric>{{
                                t('registers.expectedCash')
                            }}</TableHead>
                            <TableHead numeric>{{
                                t('registers.closingCash')
                            }}</TableHead>
                            <TableHead numeric>{{
                                t('registers.variance')
                            }}</TableHead>
                            <TableHead>{{ t('common.status') }}</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableEmpty
                            v-if="history.length === 0"
                            :colspan="7"
                            :message="t('common.noRecords')"
                        />
                        <TableRow v-for="reg in history" :key="reg.id">
                            <TableCell
                                class="text-muted-foreground tabular-nums"
                            >
                                {{
                                    String(reg.opened_at)
                                        .slice(0, 16)
                                        .replace('T', ' ')
                                }}
                            </TableCell>
                            <TableCell class="font-medium">{{
                                reg.user?.name
                            }}</TableCell>
                            <TableCell numeric
                                ><MoneyText :amount="reg.opening_cash"
                            /></TableCell>
                            <TableCell numeric>
                                <MoneyText
                                    v-if="reg.expected_cash !== null"
                                    :amount="reg.expected_cash"
                                />
                                <span v-else>—</span>
                            </TableCell>
                            <TableCell numeric>
                                <MoneyText
                                    v-if="reg.closing_cash !== null"
                                    :amount="reg.closing_cash"
                                />
                                <span v-else>—</span>
                            </TableCell>
                            <TableCell numeric>
                                <MoneyText
                                    v-if="
                                        reg.closing_cash !== null &&
                                        reg.expected_cash !== null
                                    "
                                    :amount="
                                        Number(reg.closing_cash) -
                                        Number(reg.expected_cash)
                                    "
                                    :tone="
                                        Number(reg.closing_cash) -
                                            Number(reg.expected_cash) <
                                        0
                                            ? 'negative'
                                            : 'positive'
                                    "
                                />
                                <span v-else>—</span>
                            </TableCell>
                            <TableCell>
                                <Badge
                                    :variant="
                                        reg.status === 'open'
                                            ? 'default'
                                            : 'secondary'
                                    "
                                    class="capitalize"
                                >
                                    {{ reg.status }}
                                </Badge>
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </CardContent>
        </Card>

        <Dialog v-model:open="openModal">
            <DialogContent class="sm:max-w-sm">
                <DialogHeader>
                    <DialogTitle>{{ t('registers.openShift') }}</DialogTitle>
                </DialogHeader>
                <form class="grid gap-4" @submit.prevent="submitOpen">
                    <FormField
                        :label="t('purchases.branch')"
                        :error="openForm.errors.branch_id"
                        required
                    >
                        <Select v-model="openForm.branch_id">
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
                        :label="t('registers.openingCash')"
                        :error="openForm.errors.opening_cash"
                        required
                    >
                        <Input
                            v-model="openForm.opening_cash"
                            type="number"
                            step="0.01"
                            min="0"
                            required
                        />
                    </FormField>
                    <FormField
                        :label="t('catalog.note')"
                        :error="openForm.errors.note"
                    >
                        <Input v-model="openForm.note" />
                    </FormField>
                    <DialogFooter>
                        <Button
                            type="button"
                            variant="outline"
                            @click="openModal = false"
                        >
                            {{ t('common.cancel') }}
                        </Button>
                        <Button type="submit" :disabled="openForm.processing">
                            <Spinner v-if="openForm.processing" />
                            {{ t('registers.openShift') }}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>

        <Dialog v-model:open="closeModal">
            <DialogContent class="sm:max-w-sm">
                <DialogHeader>
                    <DialogTitle>{{ t('registers.closeShift') }}</DialogTitle>
                </DialogHeader>
                <form class="grid gap-4" @submit.prevent="submitClose">
                    <div
                        class="rounded-md border border-border bg-muted/40 p-3 text-sm"
                    >
                        <span class="text-muted-foreground"
                            >{{ t('registers.expectedCash') }}:
                        </span>
                        <MoneyText
                            :amount="liveExpectedCash ?? 0"
                            class="font-semibold"
                        />
                    </div>
                    <FormField
                        :label="t('registers.closingCash')"
                        :error="closeForm.errors.closing_cash"
                        required
                    >
                        <Input
                            v-model="closeForm.closing_cash"
                            type="number"
                            step="0.01"
                            min="0"
                            required
                        />
                    </FormField>
                    <FormField
                        :label="t('catalog.note')"
                        :error="closeForm.errors.note"
                    >
                        <Input v-model="closeForm.note" />
                    </FormField>
                    <DialogFooter>
                        <Button
                            type="button"
                            variant="outline"
                            @click="closeModal = false"
                        >
                            {{ t('common.cancel') }}
                        </Button>
                        <Button
                            type="submit"
                            variant="destructive"
                            :disabled="closeForm.processing"
                        >
                            <Spinner v-if="closeForm.processing" />
                            {{ t('registers.closeShift') }}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    </div>
</template>
