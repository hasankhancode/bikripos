<script setup>
import { ref, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { Printer, Search, XCircle } from '@lucide/vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { ConfirmDialog } from '@/components/ui/confirm-dialog';
import { Input } from '@/components/ui/input';
import { MoneyText } from '@/components/ui/money';
import { PageHeader } from '@/components/ui/page-header';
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
    sales: { type: Object, required: true },
    filters: { type: Object, default: () => ({ search: '' }) },
    canVoid: { type: Boolean, default: false },
});

const { t } = useI18n();

const search = ref(props.filters.search ?? '');
let timer = null;
watch(search, (val) => {
    clearTimeout(timer);
    timer = setTimeout(() => {
        router.get(
            '/sales',
            { search: val || undefined },
            { preserveState: true, replace: true },
        );
    }, 300);
});

const voidTarget = ref(null);
const voiding = ref(false);

const confirmVoid = () => {
    if (!voidTarget.value) {
        return;
    }
    voiding.value = true;
    router.post(
        `/sales/${voidTarget.value.id}/void`,
        {},
        {
            preserveScroll: true,
            onFinish: () => {
                voiding.value = false;
                voidTarget.value = null;
            },
        },
    );
};
</script>

<template>
    <Head :title="t('pos.salesTitle')" />

    <div class="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
        <PageHeader :title="t('pos.salesTitle')">
            <template #actions>
                <Button as-child>
                    <Link href="/pos">{{ t('pos.title') }}</Link>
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
                :placeholder="`${t('pos.invoice')}...`"
            />
        </div>

        <Card>
            <CardContent class="p-0">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>{{ t('pos.invoice') }}</TableHead>
                            <TableHead>{{ t('purchases.date') }}</TableHead>
                            <TableHead>{{ t('pos.customer') }}</TableHead>
                            <TableHead numeric>{{ t('pos.total') }}</TableHead>
                            <TableHead numeric>{{
                                t('purchases.paid')
                            }}</TableHead>
                            <TableHead numeric>{{
                                t('purchases.due')
                            }}</TableHead>
                            <TableHead>{{ t('common.status') }}</TableHead>
                            <TableHead align="right">{{
                                t('common.actions')
                            }}</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableEmpty
                            v-if="sales.data.length === 0"
                            :colspan="8"
                            :message="t('common.noRecords')"
                        />
                        <TableRow v-for="sale in sales.data" :key="sale.id">
                            <TableCell class="font-medium tabular-nums">{{
                                sale.invoice_no
                            }}</TableCell>
                            <TableCell
                                class="text-muted-foreground tabular-nums"
                            >
                                {{
                                    String(sale.sold_at)
                                        .slice(0, 16)
                                        .replace('T', ' ')
                                }}
                            </TableCell>
                            <TableCell>{{
                                sale.customer?.name || t('pos.walkIn')
                            }}</TableCell>
                            <TableCell numeric
                                ><MoneyText :amount="sale.total_amount"
                            /></TableCell>
                            <TableCell numeric
                                ><MoneyText
                                    :amount="sale.paid_amount"
                                    tone="positive"
                            /></TableCell>
                            <TableCell numeric>
                                <MoneyText
                                    :amount="sale.due_amount"
                                    :tone="
                                        Number(sale.due_amount) > 0
                                            ? 'negative'
                                            : 'muted'
                                    "
                                />
                            </TableCell>
                            <TableCell>
                                <Badge
                                    :variant="
                                        sale.status === 'completed'
                                            ? 'default'
                                            : 'destructive'
                                    "
                                    class="capitalize"
                                >
                                    {{ sale.status }}
                                </Badge>
                            </TableCell>
                            <TableCell align="right">
                                <div class="inline-flex items-center gap-1">
                                    <Button
                                        variant="ghost"
                                        size="icon-sm"
                                        as-child
                                    >
                                        <Link
                                            :href="`/sales/${sale.id}/receipt`"
                                        >
                                            <Printer class="size-4" />
                                        </Link>
                                    </Button>
                                    <Button
                                        v-if="
                                            canVoid &&
                                            sale.status === 'completed'
                                        "
                                        type="button"
                                        variant="ghost"
                                        size="icon-sm"
                                        class="text-destructive"
                                        @click="voidTarget = sale"
                                    >
                                        <XCircle class="size-4" />
                                    </Button>
                                </div>
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </CardContent>
        </Card>

        <ConfirmDialog
            :open="Boolean(voidTarget)"
            title="Void Sale"
            description="Voiding this sale will restore branch stock and reverse any customer due. Continue?"
            confirm-label="Void Sale"
            :cancel-label="t('common.cancel')"
            :processing="voiding"
            @update:open="
                (v) => {
                    if (!v) voidTarget = null;
                }
            "
            @confirm="confirmVoid"
        />
    </div>
</template>
