<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, Printer } from '@lucide/vue';
import { Button } from '@/components/ui/button';
import { MoneyText } from '@/components/ui/money';
import { useI18n } from '@/composables/useI18n';

defineProps({
    sale: { type: Object, required: true },
    shop: { type: Object, default: null },
});

const { t } = useI18n();

const printPage = () => {
    window.print();
};
</script>

<template>
    <Head :title="`${t('pos.receipt')} — ${sale.invoice_no}`" />

    <div class="mx-auto flex max-w-md flex-col gap-4 p-4 md:p-6">
        <div class="flex items-center justify-between print:hidden">
            <Button variant="outline" size="sm" as-child>
                <Link href="/pos">
                    <ArrowLeft class="size-4" />
                    {{ t('pos.backToPos') }}
                </Link>
            </Button>
            <Button type="button" size="sm" @click="printPage">
                <Printer class="size-4" />
                {{ t('pos.printReceipt') }}
            </Button>
        </div>

        <div
            class="rounded-lg border border-border bg-white p-5 text-slate-900 print:border-0 print:p-0"
        >
            <div
                class="border-b border-dashed border-slate-300 pb-3 text-center"
            >
                <img
                    v-if="shop?.logo_url"
                    :src="shop.logo_url"
                    :alt="shop.name"
                    class="mx-auto mb-2 size-12 rounded object-cover"
                />
                <div class="text-lg font-bold">
                    {{ shop?.name || 'BikriPOS' }}
                </div>
                <div v-if="sale.branch?.name" class="text-xs text-slate-600">
                    {{ sale.branch.name }}
                </div>
                <div v-if="shop?.address" class="text-xs text-slate-600">
                    {{ shop.address }}
                </div>
                <div v-if="shop?.phone" class="text-xs text-slate-600">
                    {{ shop.phone }}
                </div>
            </div>

            <div
                class="space-y-1 border-b border-dashed border-slate-300 py-3 text-xs"
            >
                <div class="flex justify-between">
                    <span>Invoice:</span>
                    <span class="font-semibold tabular-nums">{{
                        sale.invoice_no
                    }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Date:</span>
                    <span class="tabular-nums">{{
                        String(sale.sold_at).slice(0, 16).replace('T', ' ')
                    }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Customer:</span>
                    <span>{{ sale.customer?.name || t('pos.walkIn') }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Cashier:</span>
                    <span>{{ sale.user?.name }}</span>
                </div>
            </div>

            <table
                class="w-full border-b border-dashed border-slate-300 py-2 text-xs"
            >
                <thead>
                    <tr class="border-b border-slate-200 text-left">
                        <th class="py-1.5 font-medium">Item</th>
                        <th class="py-1.5 text-right font-medium">Qty</th>
                        <th class="py-1.5 text-right font-medium">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="item in sale.items" :key="item.id">
                        <td class="py-1 pr-2">{{ item.product_name }}</td>
                        <td class="py-1 text-right tabular-nums">
                            {{ Number(item.quantity) }}
                        </td>
                        <td class="py-1 text-right tabular-nums">
                            <MoneyText :amount="item.line_total" />
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="space-y-1 pt-3 text-xs">
                <div class="flex justify-between">
                    <span>{{ t('pos.subtotal') }}</span>
                    <MoneyText :amount="sale.subtotal" />
                </div>
                <div
                    v-if="Number(sale.discount_amount) > 0"
                    class="flex justify-between"
                >
                    <span>{{ t('pos.discount') }}</span>
                    <MoneyText :amount="-Number(sale.discount_amount)" />
                </div>
                <div
                    v-if="Number(sale.tax_amount) > 0"
                    class="flex justify-between"
                >
                    <span>{{ t('pos.vat') }}</span>
                    <MoneyText :amount="sale.tax_amount" />
                </div>
                <div
                    class="flex justify-between border-t border-slate-200 pt-1.5 text-sm font-bold"
                >
                    <span>{{ t('pos.total') }}</span>
                    <MoneyText :amount="sale.total_amount" />
                </div>
                <div class="flex justify-between">
                    <span>{{ t('pos.paid') }}</span>
                    <MoneyText :amount="sale.paid_amount" />
                </div>
                <div
                    v-if="Number(sale.change_amount) > 0"
                    class="flex justify-between"
                >
                    <span>{{ t('pos.change') }}</span>
                    <MoneyText :amount="sale.change_amount" />
                </div>
                <div
                    v-if="Number(sale.due_amount) > 0"
                    class="flex justify-between font-semibold text-red-600"
                >
                    <span>{{ t('pos.due') }}</span>
                    <MoneyText :amount="sale.due_amount" />
                </div>
            </div>

            <div
                class="mt-4 border-t border-dashed border-slate-300 pt-3 text-center text-[11px] text-slate-500"
            >
                Thank you for shopping with us!
            </div>
        </div>
    </div>
</template>
