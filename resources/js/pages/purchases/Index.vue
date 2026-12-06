<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { Plus } from '@lucide/vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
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

defineProps({
    purchases: { type: Object, required: true },
    canCreate: { type: Boolean, default: false },
});

const { t } = useI18n();
</script>

<template>
    <Head :title="t('purchases.title')" />

    <div class="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
        <PageHeader
            :title="t('purchases.title')"
            :description="t('purchases.subtitle')"
        >
            <template v-if="canCreate" #actions>
                <Button as-child>
                    <Link href="/purchases/create">
                        <Plus class="size-4" />
                        {{ t('purchases.add') }}
                    </Link>
                </Button>
            </template>
        </PageHeader>

        <Card>
            <CardContent class="p-0">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>{{
                                t('purchases.reference')
                            }}</TableHead>
                            <TableHead>{{ t('purchases.date') }}</TableHead>
                            <TableHead>{{ t('purchases.supplier') }}</TableHead>
                            <TableHead>{{ t('purchases.branch') }}</TableHead>
                            <TableHead numeric>{{
                                t('purchases.total')
                            }}</TableHead>
                            <TableHead numeric>{{
                                t('purchases.paid')
                            }}</TableHead>
                            <TableHead numeric>{{
                                t('purchases.due')
                            }}</TableHead>
                            <TableHead>{{ t('common.status') }}</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableEmpty
                            v-if="purchases.data.length === 0"
                            :colspan="8"
                            :message="t('common.noRecords')"
                        />
                        <TableRow v-for="p in purchases.data" :key="p.id">
                            <TableCell class="font-medium tabular-nums">{{
                                p.reference_no
                            }}</TableCell>
                            <TableCell
                                class="text-muted-foreground tabular-nums"
                            >
                                {{ String(p.purchase_date).slice(0, 10) }}
                            </TableCell>
                            <TableCell>{{
                                p.supplier?.name || 'Walk-in / Direct'
                            }}</TableCell>
                            <TableCell class="text-muted-foreground">{{
                                p.branch?.name
                            }}</TableCell>
                            <TableCell numeric
                                ><MoneyText :amount="p.total_amount"
                            /></TableCell>
                            <TableCell numeric
                                ><MoneyText
                                    :amount="p.paid_amount"
                                    tone="positive"
                            /></TableCell>
                            <TableCell numeric>
                                <MoneyText
                                    :amount="p.due_amount"
                                    :tone="
                                        Number(p.due_amount) > 0
                                            ? 'negative'
                                            : 'muted'
                                    "
                                />
                            </TableCell>
                            <TableCell>
                                <Badge
                                    :variant="
                                        p.status === 'received'
                                            ? 'default'
                                            : 'secondary'
                                    "
                                    class="capitalize"
                                >
                                    {{ p.status }}
                                </Badge>
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </CardContent>
        </Card>
    </div>
</template>
