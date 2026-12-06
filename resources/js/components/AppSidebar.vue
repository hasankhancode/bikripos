<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import {
    BarChart3,
    Building2,
    ClipboardList,
    CreditCard,
    Layers,
    LayoutGrid,
    Megaphone,
    Package,
    Receipt,
    Settings,
    ShieldCheck,
    ShoppingCart,
    Store,
    Truck,
    UserCheck,
    Users,
    Vault,
    Wallet,
    Warehouse,
} from '@lucide/vue';
import AppLogo from '@/components/AppLogo.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { useI18n } from '@/composables/useI18n';
import { dashboard } from '@/routes';

const page = usePage();
const { t } = useI18n();

const role = computed(() => page.props.auth?.user?.role ?? 'cashier');

const mainNavItems = computed(() => {
    if (role.value === 'super_admin') {
        return [
            {
                title: 'Overview',
                href: '/admin',
                icon: ShieldCheck,
            },
            {
                title: 'Plans & Pricing',
                href: '/admin/plans',
                icon: Layers,
            },
            {
                title: 'Registered Shops',
                href: '/admin/tenants',
                icon: Store,
            },
            {
                title: 'Subscriptions',
                href: '/admin/subscriptions',
                icon: CreditCard,
            },
            {
                title: 'Announcements',
                href: '/admin/announcements',
                icon: Megaphone,
            },
            {
                title: 'Expiring & Revenue',
                href: '/admin/reports',
                icon: BarChart3,
            },
        ];
    }

    const items = [
        {
            title: t('nav.dashboard'),
            href: dashboard(),
            icon: LayoutGrid,
        },
        {
            title: t('nav.pos'),
            href: '/pos',
            icon: ShoppingCart,
        },
        {
            title: t('nav.registers'),
            href: '/registers',
            icon: Vault,
        },
        {
            title: t('nav.sales'),
            href: '/sales',
            icon: Receipt,
        },
        {
            title: t('nav.customers'),
            href: '/customers',
            icon: UserCheck,
        },
        {
            title: t('nav.products'),
            href: '/products',
            icon: Package,
        },
        {
            title: t('nav.inventory'),
            href: '/inventory',
            icon: Warehouse,
        },
    ];

    if (
        role.value === 'owner' ||
        role.value === 'manager' ||
        role.value === 'accountant'
    ) {
        items.push(
            {
                title: t('nav.purchases'),
                href: '/purchases',
                icon: ClipboardList,
            },
            {
                title: t('nav.suppliers'),
                href: '/suppliers',
                icon: Truck,
            },
            {
                title: t('nav.expenses'),
                href: '/expenses',
                icon: Wallet,
            },
            {
                title: t('nav.reports'),
                href: '/reports',
                icon: BarChart3,
            },
        );
    }

    if (role.value === 'owner' || role.value === 'manager') {
        items.push(
            {
                title: t('nav.branches'),
                href: '/branches',
                icon: Building2,
            },
            {
                title: t('nav.staff'),
                href: '/staff',
                icon: Users,
            },
        );
    }

    if (role.value === 'owner') {
        items.push(
            {
                title: t('nav.shopSettings'),
                href: '/shop/settings',
                icon: Settings,
            },
            {
                title: t('nav.billing'),
                href: '/billing',
                icon: CreditCard,
            },
        );
    }

    return items;
});
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
