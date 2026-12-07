<script setup>
const rows = [
    {
        name: 'Rahman Enterprise',
        phone: '+8801711-223344',
        purchased: '৳ 28,400.00',
        due: '৳ 4,250.00',
        settled: false,
    },
    {
        name: 'Karim General Store',
        phone: '+8801819-556677',
        purchased: '৳ 14,900.00',
        due: '৳ 2,600.00',
        settled: false,
    },
    {
        name: 'Nadia Ahmed',
        phone: '+8801912-889900',
        purchased: '৳ 6,150.00',
        due: '৳ 0.00',
        settled: true,
    },
];
</script>

<template>
    <div
        class="mt-10 overflow-hidden rounded-lg border border-[#E2E8F0] bg-white"
    >
        <div
            class="flex items-center justify-between border-b border-[#E2E8F0] px-6 py-4"
        >
            <span class="text-base font-semibold text-[#0F172A]">
                Customer Due (Baki) Ledger
            </span>
            <span class="text-sm font-medium text-[#DC2626] tabular-nums">
                Total Receivable: ৳ 6,850.00
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead
                    class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[#475569]"
                >
                    <tr>
                        <th class="px-6 py-3.5 font-medium">Customer</th>
                        <th class="px-6 py-3.5 font-medium">Phone</th>
                        <th class="px-6 py-3.5 text-right font-medium">
                            Total Purchased
                        </th>
                        <th class="px-6 py-3.5 text-right font-medium">
                            Due Balance
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F1F5F9]">
                    <tr v-for="row in rows" :key="row.name">
                        <td class="px-6 py-4 font-medium">{{ row.name }}</td>
                        <td class="px-6 py-4 text-[#475569] tabular-nums">
                            {{ row.phone }}
                        </td>
                        <td class="px-6 py-4 text-right tabular-nums">
                            {{ row.purchased }}
                        </td>
                        <td
                            class="px-6 py-4 text-right tabular-nums"
                            :class="
                                row.settled
                                    ? 'font-medium text-[#059669]'
                                    : 'font-semibold text-[#DC2626]'
                            "
                        >
                            {{ row.due }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
