<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    Clock,
    Mail,
    MapPin,
    Menu,
    MessageCircle,
    Phone,
    X,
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
const { isScrolled, isDrawerOpen, openDrawer, closeDrawer } =
    useLandingNavigation();
const centeredNavItems = LANDING_NAV_ITEMS.filter(
    (item) => item.href !== '/kontak',
);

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
                            v-for="item in centeredNavItems"
                            :key="item.href"
                            :href="item.href"
                            :class="[
                                'lp-header-link',
                                isActive(item.href) ? 'is-active' : '',
                            ]"
                        >
                            <span>{{ item.label }}</span>
                        </Link>
                    </nav>
                    <Link
                        href="/kontak"
                        aria-label="Kontak Kami"
                        :class="[
                            'lp-header-contact',
                            isActive('/kontak') ? 'is-active' : '',
                        ]"
                    >
                        <Phone class="h-4 w-4" aria-hidden="true" />
                        <span>Kontak Kami</span>
                    </Link>
                    <button
                        type="button"
                        class="lp-header-menu-toggle"
                        aria-label="Buka menu navigasi"
                        aria-controls="lp-mobile-navigation"
                        :aria-expanded="isDrawerOpen"
                        @click="openDrawer"
                    >
                        <Menu class="h-6 w-6" aria-hidden="true" />
                    </button>
                </div>
            </div>
        </header>

        <Transition name="lp-drawer">
            <div v-if="isDrawerOpen" class="lp-mobile-drawer">
                <button
                    type="button"
                    class="lp-drawer-backdrop"
                    aria-label="Tutup menu navigasi"
                    @click="closeDrawer"
                />
                <aside
                    id="lp-mobile-navigation"
                    class="lp-drawer-panel lp-mobile-drawer-panel"
                    role="dialog"
                    aria-modal="true"
                    aria-label="Menu navigasi"
                >
                    <div class="lp-mobile-drawer-header">
                        <span class="lp-mobile-drawer-title">Menu</span>
                        <button
                            type="button"
                            class="lp-mobile-drawer-close"
                            aria-label="Tutup menu navigasi"
                            @click="closeDrawer"
                        >
                            <X class="h-5 w-5" aria-hidden="true" />
                        </button>
                    </div>
                    <nav
                        class="lp-mobile-drawer-nav"
                        aria-label="Navigasi utama"
                    >
                        <Link
                            v-for="item in LANDING_NAV_ITEMS"
                            :key="item.href"
                            :href="item.href"
                            :class="[
                                'lp-mobile-drawer-link',
                                isActive(item.href) ? 'is-active' : '',
                            ]"
                            @click="closeDrawer"
                        >
                            {{ item.label }}
                        </Link>
                    </nav>
                    <Link
                        href="/kontak"
                        aria-label="Kontak Kami"
                        :class="[
                            'lp-header-contact',
                            'lp-mobile-drawer-contact',
                            isActive('/kontak') ? 'is-active' : '',
                        ]"
                        @click="closeDrawer"
                    >
                        <Phone class="h-4 w-4" aria-hidden="true" />
                        <span>Kontak Kami</span>
                    </Link>
                </aside>
            </div>
        </Transition>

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

        <!-- School footer -->
        <footer class="lp-footer">
            <div
                class="lp-footer-content mx-auto max-w-7xl px-4 sm:px-6 lg:px-8"
            >
                <div class="lp-footer-grid">
                    <!-- Column 1: School Identity -->
                    <div class="lp-footer-identity">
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

                        <p class="mt-4 text-sm leading-relaxed text-slate-300">
                            {{
                                settings.footer_description ||
                                'Sekolah Dasar Negeri yang berkomitmen menghadirkan pendidikan berkualitas dan berkarakter.'
                            }}
                        </p>

                        <div
                            class="lp-footer-socials"
                            role="group"
                            aria-label="Media sosial sekolah"
                        >
                            <a
                                v-if="whatsappUrl"
                                :href="whatsappUrl"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="lp-social-icon"
                                aria-label="WhatsApp"
                                title="WhatsApp"
                            >
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path
                                        d="M20.5 3.5A11.9 11.9 0 0 0 1.8 17.8L.2 23.7l6-1.6A11.9 11.9 0 0 0 20.5 3.5ZM12 21.1a9.8 9.8 0 0 1-5-1.4l-.4-.2-3.5.9.9-3.4-.2-.4A9.8 9.8 0 1 1 12 21.1Zm5.4-7.3c-.3-.2-1.8-.9-2.1-1-.3-.1-.5-.2-.7.2-.2.3-.8 1-1 1.2-.2.2-.4.2-.7.1-.3-.2-1.3-.5-2.5-1.6-.9-.8-1.6-1.8-1.8-2.1-.2-.3 0-.5.1-.6l.5-.6c.2-.2.2-.3.3-.5.1-.2 0-.4 0-.6l-1-2.3c-.3-.6-.5-.5-.7-.5h-.6c-.2 0-.6.1-.9.4-.3.3-1.2 1.1-1.2 2.7s1.2 3.1 1.4 3.3c.2.2 2.3 3.5 5.6 4.8.8.3 1.4.5 1.9.6.8.2 1.5.2 2 .1.6-.1 1.8-.7 2.1-1.4.3-.7.3-1.3.2-1.4-.1-.1-.3-.2-.6-.4Z"
                                    />
                                </svg>
                            </a>
                            <a
                                v-if="settings.facebook_url"
                                :href="settings.facebook_url"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="lp-social-icon"
                                aria-label="Facebook"
                                title="Facebook"
                            >
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path
                                        d="M13.5 21v-8h2.7l.4-3.1h-3.1v-2c0-.9.3-1.5 1.6-1.5h1.7V3.6c-.8-.1-1.6-.2-2.4-.2-2.4 0-4 1.5-4 4.2v2.3H7.7V13h2.7v8h3.1Z"
                                    />
                                </svg>
                            </a>
                            <a
                                v-if="settings.instagram_url"
                                :href="settings.instagram_url"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="lp-social-icon"
                                aria-label="Instagram"
                                title="Instagram"
                            >
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path
                                        d="M7.5 2h9A5.5 5.5 0 0 1 22 7.5v9a5.5 5.5 0 0 1-5.5 5.5h-9A5.5 5.5 0 0 1 2 16.5v-9A5.5 5.5 0 0 1 7.5 2Zm0 2A3.5 3.5 0 0 0 4 7.5v9A3.5 3.5 0 0 0 7.5 20h9a3.5 3.5 0 0 0 3.5-3.5v-9A3.5 3.5 0 0 0 16.5 4h-9ZM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6Zm5.25-3.5a1.25 1.25 0 1 1 0 2.5 1.25 1.25 0 0 1 0-2.5Z"
                                    />
                                </svg>
                            </a>
                            <a
                                v-if="settings.youtube_url"
                                :href="settings.youtube_url"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="lp-social-icon"
                                aria-label="YouTube"
                                title="YouTube"
                            >
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path
                                        d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8ZM9.6 15.6V8.4l6.2 3.6-6.2 3.6Z"
                                    />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Column 2: Navigation -->
                    <div class="lp-footer-column">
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
                        </ul>
                    </div>

                    <!-- Column 3: Contact Info -->
                    <div class="lp-footer-column lp-footer-contact-column">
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
                                <Mail class="h-4 w-4 shrink-0 text-[#E31721]" />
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
                </div>
            </div>

            <div class="lp-footer-legal">
                <div
                    class="lp-footer-bottom mx-auto max-w-7xl px-4 sm:px-6 lg:px-8"
                >
                    <p>
                        &copy; {{ new Date().getFullYear() }}
                        {{ settings.school_name }}. Seluruh hak cipta
                        dilindungi.
                    </p>
                    <p>
                        {{
                            settings.address ||
                            'Desa Jangga Baru, Kec. Batin XXIV, Kab. Batang Hari'
                        }}
                    </p>
                </div>
            </div>
        </footer>
    </div>
</template>
