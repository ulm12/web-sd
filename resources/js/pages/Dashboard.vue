<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    Award,
    Building2,
    ExternalLink,
    Mail,
    UserRoundCheck,
    Newspaper,
    Settings2,
} from '@lucide/vue';
import { dashboard } from '@/routes';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});

defineProps<{
    stats: {
        achievements: number;
        facilities: number;
        news: number;
        unreadMessages: number;
        pendingUsers: number;
    };
    schoolName: string;
    recentNews: Array<{
        id: number;
        title: string;
        category: string;
        is_published: boolean;
        published_at: string | null;
    }>;
    recentMessages: Array<{
        id: number;
        name: string;
        subject: string;
        is_read: boolean;
        created_at: string;
    }>;
}>();

const isAdmin = usePage().props.auth.user.is_admin;
</script>

<template>
    <Head title="Dashboard CMS Sekolah" />

    <div class="flex h-full flex-1 flex-col gap-6 p-4 md:p-6">
        <div
            class="flex flex-col justify-between gap-4 rounded-xl border border-border bg-card p-6 sm:flex-row sm:items-center"
        >
            <div>
                <p
                    class="text-xs font-bold tracking-widest text-[#E31721] uppercase"
                >
                    Panel Admin Konten
                </p>
                <h1 class="mt-1 text-2xl font-bold text-foreground">
                    {{ schoolName }}
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Kelola seluruh informasi, foto, berita, prestasi, fasilitas,
                    dan peta lokasi landing page dari sini.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <Link
                    href="/dashboard/landing-settings"
                    class="inline-flex items-center gap-2 rounded-lg bg-[#E31721] px-4 py-2.5 text-xs font-bold tracking-wider text-white uppercase transition hover:bg-[#b81018]"
                >
                    <Settings2 class="h-4 w-4" />
                    Edit Beranda & Profil
                </Link>
                <a
                    href="/"
                    target="_blank"
                    class="inline-flex items-center gap-2 rounded-lg border border-border bg-background px-4 py-2.5 text-xs font-bold tracking-wider text-foreground uppercase transition hover:bg-muted"
                >
                    <ExternalLink class="h-4 w-4" />
                    Buka Website
                </a>
            </div>
        </div>

        <!-- Ringkasan Statistik -->
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <Link
                href="/dashboard/prestasi"
                class="rounded-xl border border-border bg-card p-5 transition hover:border-[#E31721]/50"
            >
                <div class="flex items-center justify-between">
                    <span
                        class="text-xs font-semibold text-muted-foreground uppercase"
                        >Total Prestasi</span
                    >
                    <Award class="h-5 w-5 text-[#E31721]" />
                </div>
                <p class="mt-3 text-3xl font-bold">{{ stats.achievements }}</p>
            </Link>

            <Link
                href="/dashboard/fasilitas"
                class="rounded-xl border border-border bg-card p-5 transition hover:border-[#E31721]/50"
            >
                <div class="flex items-center justify-between">
                    <span
                        class="text-xs font-semibold text-muted-foreground uppercase"
                        >Total Fasilitas</span
                    >
                    <Building2 class="h-5 w-5 text-[#E31721]" />
                </div>
                <p class="mt-3 text-3xl font-bold">{{ stats.facilities }}</p>
            </Link>

            <Link
                href="/dashboard/berita"
                class="rounded-xl border border-border bg-card p-5 transition hover:border-[#E31721]/50"
            >
                <div class="flex items-center justify-between">
                    <span
                        class="text-xs font-semibold text-muted-foreground uppercase"
                        >Total Berita</span
                    >
                    <Newspaper class="h-5 w-5 text-[#E31721]" />
                </div>
                <p class="mt-3 text-3xl font-bold">{{ stats.news }}</p>
            </Link>

            <Link
                href="/dashboard/pesan"
                class="rounded-xl border border-border bg-card p-5 transition hover:border-[#E31721]/50"
            >
                <div class="flex items-center justify-between">
                    <span
                        class="text-xs font-semibold text-muted-foreground uppercase"
                        >Pesan Belum Dibaca</span
                    >
                    <Mail class="h-5 w-5 text-[#E31721]" />
                </div>
                <p class="mt-3 text-3xl font-bold">
                    {{ stats.unreadMessages }}
                </p>
            </Link>

            <Link
                v-if="isAdmin"
                href="/dashboard/persetujuan-akun"
                class="rounded-xl border border-border bg-card p-5 transition hover:border-[#E31721]/50"
            >
                <div class="flex items-center justify-between">
                    <span
                        class="text-xs font-semibold text-muted-foreground uppercase"
                        >Pendaftaran Menunggu</span
                    >
                    <UserRoundCheck class="h-5 w-5 text-[#E31721]" />
                </div>
                <p class="mt-3 text-3xl font-bold">{{ stats.pendingUsers }}</p>
            </Link>
        </div>

        <!-- Berita Terbaru & Pesan Masuk -->
        <div class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-xl border border-border bg-card p-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-bold">Berita Terbaru</h2>
                    <Link
                        href="/dashboard/berita"
                        class="text-xs font-semibold text-[#E31721] hover:underline"
                    >
                        Kelola Berita &rarr;
                    </Link>
                </div>
                <div class="mt-4 divide-y divide-border">
                    <div
                        v-for="item in recentNews"
                        :key="item.id"
                        class="flex items-center justify-between gap-4 py-3 text-sm"
                    >
                        <span class="line-clamp-1 font-medium">{{
                            item.title
                        }}</span>
                        <span
                            class="shrink-0 rounded-full bg-muted px-2.5 py-0.5 text-xs font-semibold"
                        >
                            {{ item.category }}
                        </span>
                    </div>
                    <p
                        v-if="recentNews.length === 0"
                        class="py-6 text-center text-sm text-muted-foreground"
                    >
                        Belum ada berita.
                    </p>
                </div>
            </div>

            <div class="rounded-xl border border-border bg-card p-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-bold">Pesan Masuk Terbaru</h2>
                    <Link
                        href="/dashboard/pesan"
                        class="text-xs font-semibold text-[#E31721] hover:underline"
                    >
                        Lihat Semua &rarr;
                    </Link>
                </div>
                <div class="mt-4 divide-y divide-border">
                    <div
                        v-for="msg in recentMessages"
                        :key="msg.id"
                        class="flex items-center justify-between gap-4 py-3 text-sm"
                    >
                        <div>
                            <p class="font-medium">{{ msg.subject }}</p>
                            <p class="text-xs text-muted-foreground">
                                Dari: {{ msg.name }}
                            </p>
                        </div>
                        <span
                            :class="[
                                'shrink-0 rounded-full px-2.5 py-0.5 text-xs font-semibold',
                                msg.is_read
                                    ? 'bg-muted text-muted-foreground'
                                    : 'bg-[#E31721]/15 text-[#E31721]',
                            ]"
                        >
                            {{ msg.is_read ? 'Dibaca' : 'Baru' }}
                        </span>
                    </div>
                    <p
                        v-if="recentMessages.length === 0"
                        class="py-6 text-center text-sm text-muted-foreground"
                    >
                        Belum ada pesan masuk.
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>
