<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    Award,
    Building2,
    ExternalLink,
    LayoutGrid,
    Mail,
    Newspaper,
    Settings2,
    UserRoundCheck,
} from '@lucide/vue';
import AppLogo from '@/components/AppLogo.vue';
import NavFooter from '@/components/NavFooter.vue';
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
import { dashboard } from '@/routes';
import type { NavItem } from '@/types';

const mainNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: dashboard(),
        icon: LayoutGrid,
    },
    {
        title: 'Beranda, Profil & Peta',
        href: '/dashboard/landing-settings',
        icon: Settings2,
    },
    {
        title: 'Kelola Prestasi',
        href: '/dashboard/prestasi',
        icon: Award,
    },
    {
        title: 'Kelola Fasilitas',
        href: '/dashboard/fasilitas',
        icon: Building2,
    },
    {
        title: 'Kelola Berita',
        href: '/dashboard/berita',
        icon: Newspaper,
    },
    {
        title: 'Pesan Masuk',
        href: '/dashboard/pesan',
        icon: Mail,
    },
];

if (usePage().props.auth.user.is_admin) {
    mainNavItems.push({
        title: 'Persetujuan Akun',
        href: '/dashboard/persetujuan-akun',
        icon: UserRoundCheck,
    });
}

const footerNavItems: NavItem[] = [
    {
        title: 'Lihat Landing Page',
        href: '/',
        icon: ExternalLink,
    },
];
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
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
