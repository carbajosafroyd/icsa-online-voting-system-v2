<script setup lang="ts">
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
import admin from '@/routes/admin';
import { type NavItem } from '@/types';
import { Link } from '@inertiajs/vue3';
import { BookOpen, Folder, LayoutGrid, ChartColumnBig, Network, Users, User, Bell, Briefcase, ScrollText  } from 'lucide-vue-next';
import { BookOpen, Folder, LayoutGrid, ChartColumnBig, Network, Users, User, Bell, Briefcase, Archive } from 'lucide-vue-next';
import { BookOpen, Folder, LayoutGrid, ChartColumnBig, Network, Users, User, Bell, Briefcase, TrendingUp  } from 'lucide-vue-next';
import AppLogo from './AppLogo.vue';

const mainNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: admin.dashboard.url(),
        icon: LayoutGrid,
    },
    {
        title: 'Result',
        href: admin.result.url(),
        icon: ChartColumnBig,
    },
    {
        title: 'Analytics',
        href: '/admin/analytics',
        icon: TrendingUp,
    },
    {
        title: 'Election',
        href: admin.election.url(),
        icon: Network,
    },
    {
        title: 'Positions',
        href: admin.position.url(),
        icon: Briefcase,
    },
     {
        title: 'Voters',
        href: admin.voters.url(),
        icon: Users,
    },
    {
        title: 'Candidates',
        href: admin.candidates.url(),
        icon: User,
    },
    {
        title: 'Announcement',
        href: admin.announcement.url(),
        icon: Bell,
    },
    {
        title: 'Logs',
        href: '#',
        icon: ScrollText,
        items: [
            {
                title: 'Vote Audit Logs',
                href: admin.logs.votes.url(),
            },
            {
                title: 'Activity Logs',
                href: admin.logs.activity.url(),
            },
        ],
        title: 'Archive',
        href: '/admin/archive',
        icon: Archive,
    },
];

const footerNavItems: NavItem[] = [
    {
        title: 'Github Repo',
        href: 'https://github.com/carbajosafroyd/icsa-ovs-lara-vue',
        icon: Folder,
    },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="admin.dashboard.url()">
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
