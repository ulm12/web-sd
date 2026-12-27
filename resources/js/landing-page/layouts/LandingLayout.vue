<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    Clock,
    ExternalLink,
    Mail,
    MapPin,
    MessageCircle,
    Phone,
} from '@lucide/vue';
import { computed } from 'vue';
import SchoolCrest from '@/landing-page/components/SchoolCrest.vue';
import {
    buildWhatsappUrl,
    LANDING_NAV_ITEMS,
    useLandingNavigation,
    type SchoolSettingsData,
} from '@/landing-page/js/landing';
import '@/landing-page/css/landing.css';

const props = withDefaults(
    defineProps<{
        settings: SchoolSettingsData;
        solidHeader?: boolean;
    }>(),
    {
        solidHeader: false,
    },
);

const page = usePage();
const currentUrl = computed(() => page.url.split('?')[0]);
const { isScrolled } = useLandingNavigation();

const whatsappUrl = computed(() => buildWhatsappUrl(props.settings.whatsapp));

function isActive(href: string): boolean {
    if (href === '/') {
        return currentUrl.value === '/';
    }
    return currentUrl.value.startsWith(href);
}
</script>

<template>
    <div class="landing-page-root">
        <!-- Top Header -->
        <header
            :class="[
                'lp-header',
                { 'is-scrolled': isScrolled, 'is-solid': solidHeader },
            ]"
        >
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="lp-header-inner">
                    <Link href="/" class="lp-header-brand">
                        <SchoolCrest
                            :logo-url="settings.logo_url"
                            :school-name="settings.school_name"
                            size="md"
                        />
                    </Link>
                    <nav class="lp-header-nav" aria-label="Navigasi utama">
                    <Link
                        v-for="item in LANDING_NAV_ITEMS"
                        :key="item.href"
                        :href="item.href"
                        :class="[
                            'lp-header-link',
                            isActive(item.href)
                                ? 'is-active'
                                : '',
                        ]"
                    >
                        <span>{{ item.label }}</span>
                    </Link>
                    </nav>
                </div>
            </div>
        </header>

        <!-- Page Main Content -->
        <main class="flex-1">
            <slot />
        </main>

        <!-- Floating Quick Contact Button (Matches Reference Right Circle) -->
        <Link
            href="/kontak"
            class="lp-floating-badge"
            title="Hubungi SDN 138/1 Jangga Baru"
            aria-label="Kontak Kami"
        >
            <MessageCircle class="h-5 w-5" />
        </Link>

        <!-- Footer with Embedded Location Map -->
        <footer class="lp-footer">
            <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-14 lg:px-8">
                <div class="grid items-start gap-10 sm:grid-cols-2 lg:grid-cols-12 lg:gap-8">
                    <!-- Column 1: School Identity -->
                    <div class="sm:col-span-2 lg:col-span-3">
                        <div class="flex items-center gap-3.5">
                            <SchoolCrest
                                :logo-url="settings.logo_url"
                                :school-name="settings.school_name"
                                size="md"
                            />
                            <div>
                                <h3
                                    class="text-base font-bold tracking-wide text-white"
                                >
                                    {{ settings.school_name }}
                                </h3>
                                <p
                                    v-if="settings.npsn"
                                    class="text-xs font-medium text-[#E31721]"
                                >
                                    NPSN: {{ settings.npsn }} &bull; Akreditasi
                                    {{ settings.accreditation || 'B' }}
                                </p>
                            </div>
                        </div>

                        <p
                            class="mt-4 text-sm leading-relaxed text-slate-300"
                        >
                            {{
                                settings.footer_description ||
                                'Sekolah Dasar Negeri yang berkomitmen menghadirkan pendidikan berkualitas dan berkarakter.'
                            }}
                        </p>

                        <div class="mt-5 flex flex-wrap gap-2.5">
                            <a
                                v-if="whatsappUrl"
                                :href="whatsappUrl"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 rounded bg-[#E31721] px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-[#b81018]"
                            >
                                <MessageCircle class="h-3.5 w-3.5" />
                                WhatsApp
                            </a>
                            <a
                                v-if="settings.facebook_url"
                                :href="settings.facebook_url"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1 rounded border border-slate-700 px-3 py-1.5 text-xs font-medium text-slate-300 transition hover:border-[#E31721] hover:text-white"
                            >
                                Facebook
                                <ExternalLink class="h-3 w-3" />
                            </a>
                            <a
                                v-if="settings.instagram_url"
                                :href="settings.instagram_url"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1 rounded border border-slate-700 px-3 py-1.5 text-xs font-medium text-slate-300 transition hover:border-[#E31721] hover:text-white"
                            >
                                Instagram
                                <ExternalLink class="h-3 w-3" />
                            </a>
                            <a
                                v-if="settings.youtube_url"
                                :href="settings.youtube_url"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1 rounded border border-slate-700 px-3 py-1.5 text-xs font-medium text-slate-300 transition hover:border-[#E31721] hover:text-white"
                            >
                                YouTube
                                <ExternalLink class="h-3 w-3" />
                            </a>
                        </div>
                    </div>

                    <!-- Column 2: Navigation -->
                    <div class="lg:col-span-2">
                        <h4
                            class="text-xs font-bold tracking-[0.16em] text-white uppercase"
                        >
                            Navigasi
                        </h4>
                        <ul class="mt-4 space-y-2.5 text-sm">
                            <li
                                v-for="item in LANDING_NAV_ITEMS"
                                :key="item.href"
                            >
                                <Link
                                    :href="item.href"
                                    class="text-slate-300 transition hover:text-[#E31721]"
                                >
                                    {{ item.label }}
                                </Link>
                            </li>
                            <li>
                                <Link
                                    :href="
                                        page.props.auth?.user
                                            ? '/dashboard'
                                            : '/login'
                                    "
                                    class="text-slate-400 transition hover:text-white"
                                >
                                    Dashboard Admin
                                </Link>
                            </li>
                        </ul>
                    </div>

                    <!-- Column 3: Contact Info -->
                    <div class="lg:col-span-3">
                        <h4
                            class="text-xs font-bold tracking-[0.16em] text-white uppercase"
                        >
                            Kontak
                        </h4>
                        <ul class="mt-4 space-y-3 text-sm text-slate-300">
                            <li
                                v-if="settings.address"
                                class="flex items-start gap-2.5"
                            >
                                <MapPin
                                    class="mt-0.5 h-4 w-4 shrink-0 text-[#E31721]"
                                />
                                <span>{{ settings.address }}</span>
                            </li>
                            <li
                                v-if="settings.phone"
                                class="flex items-center gap-2.5"
                            >
                                <Phone
                                    class="h-4 w-4 shrink-0 text-[#E31721]"
                                />
                                <span>{{ settings.phone }}</span>
                            </li>
                            <li
                                v-if="settings.email"
                                class="flex items-center gap-2.5"
                            >
                                <Mail
                                    class="h-4 w-4 shrink-0 text-[#E31721]"
                                />
                                <span class="break-all">{{
                                    settings.email
                                }}</span>
                            </li>
                            <li
                                v-if="settings.operating_hours"
                                class="flex items-center gap-2.5"
                            >
                                <Clock
                                    class="h-4 w-4 shrink-0 text-[#E31721]"
                                />
                                <span>{{ settings.operating_hours }}</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Column 4: Peta Lokasi Sekolah -->
                    <div class="sm:col-span-2 lg:col-span-4">
                        <div class="flex items-center justify-between">
                            <h4
                                class="text-xs font-bold tracking-[0.16em] text-white uppercase"
                            >
                                Peta Lokasi Sekolah
                            </h4>
                            <span
                                class="text-[11px] font-medium text-slate-400"
                            >
                                Jangga Baru, Batang Hari
                            </span>
                        </div>
                        <div
                            class="mt-4 overflow-hidden rounded-lg border border-slate-700/80 bg-slate-900"
                        >
                            <iframe
                                v-if="settings.map_embed_url"
                                :src="settings.map_embed_url"
                                class="lp-footer-map"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                :title="`Peta Lokasi ${settings.school_name}`"
                                allowfullscreen
                            />
                            <div
                                v-else
                                class="flex h-[230px] flex-col items-center justify-center p-6 text-center text-xs text-slate-400"
                            >
                                <MapPin class="mb-2 h-6 w-6 text-[#E31721]" />
                                <p>
                                    URL Peta Lokasi belum diatur. Silakan atur
                                    melalui Dashboard Admin.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-800 bg-[#0b0d11]">
                <div
                    class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-4 py-4 text-xs text-slate-400 sm:flex-row sm:px-6 lg:px-8"
                >
                    <p>
                        &copy; {{ new Date().getFullYear() }}
                        {{ settings.school_name }}. Seluruh hak cipta
                        dilindungi.
                    </p>
                    <p>Desa Jangga Baru, Kec. Batin XXIV, Kab. Batang Hari</p>
                </div>
            </div>
        </footer>
    </div>
</template>
