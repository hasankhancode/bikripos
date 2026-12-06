<script setup>
import { ref, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { Search } from '@lucide/vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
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
    tenants: { type: Object, required: true },
    filters: { type: Object, default: () => ({ search: '' }) },
});

const { t } = useI18n();

const search = ref(props.filters.search ?? '');
let timer = null;
watch(search, (val) => {
    clearTimeout(timer);
    timer = setTimeout(() => {
        router.get(
            '/admin/tenants',
            { search: val || undefined },
            { preserveState: true, replace: true },
        );
    }, 300);
});

const toggleTenant = (tenantId) => {
    router.post(
        `/admin/tenants/${tenantId}/toggle`,
        {},
        { preserveScroll: true },
    );
};
</script>

<template>
    <Head title="Registered Shops" />

    <div class="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Registered Shops"
            description="Activate or suspend shop workspaces across the platform"
        />

        <div class="relative max-w-sm">
            <Search
                class="pointer-events-none absolute top-2.5 left-3 size-4 text-muted-foreground"
            />
            <Input
                v-model="search"
                class="pl-9"
                placeholder="Search shop name, phone, email..."
            />
        </div>

        <Card>
            <CardContent class="p-0">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>Shop Name</TableHead>
                            <TableHead>Phone</TableHead>
                            <TableHead>Email</TableHead>
                            <TableHead numeric>Branches</TableHead>
                            <TableHead numeric>Users</TableHead>
                            <TableHead>Status</TableHead>
                            <TableHead align="right">Action</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableEmpty
                            v-if="tenants.data.length === 0"
                            :colspan="7"
                            :message="t('common.noRecords')"
                        />
                        <TableRow
                            v-for="tenant in tenants.data"
                            :key="tenant.id"
                        >
                            <TableCell class="font-medium">
                                <Link
                                    :href="`/admin/tenants/${tenant.id}`"
                                    class="text-primary hover:underline"
                                >
                                    {{ tenant.name }}
                                </Link>
                            </TableCell>
                            <TableCell class="tabular-nums">{{
                                tenant.phone || '—'
                            }}</TableCell>
                            <TableCell class="text-muted-foreground">{{
                                tenant.email || '—'
                            }}</TableCell>
                            <TableCell numeric>{{
                                tenant.branches_count
                            }}</TableCell>
                            <TableCell numeric>{{
                                tenant.users_count
                            }}</TableCell>
                            <TableCell>
                                <Badge
                                    :variant="
                                        tenant.is_active
                                            ? 'default'
                                            : 'destructive'
                                    "
                                >
                                    {{
                                        tenant.is_active
                                            ? 'Active'
                                            : 'Suspended'
                                    }}
                                </Badge>
                            </TableCell>
                            <TableCell align="right">
                                <Button
                                    type="button"
                                    variant="outline"
                                    size="sm"
                                    @click="toggleTenant(tenant.id)"
                                >
                                    {{
                                        tenant.is_active
                                            ? 'Suspend'
                                            : 'Activate'
                                    }}
                                </Button>
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </CardContent>
        </Card>
    </div>
</template>
