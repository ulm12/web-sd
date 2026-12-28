<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    Award,
    Building2,
    Calendar,
    ChevronRight,
    Newspaper,
    Pause,
    Play,
    Users,
} from '@lucide/vue';
import { computed } from 'vue';
import SectionHeader from '@/landing-page/components/SectionHeader.vue';
import {
    formatIndonesianDate,
    useHeroImageSlider,
    useHeroPillarRotation,
    type AchievementItem,
    type FacilityItem,
    type NewsItem,
    type SchoolSettingsData,
} from '@/landing-page/js/landing';
import LandingLayout from '@/landing-page/layouts/LandingLayout.vue';

const props = defineProps<{
    settings: SchoolSettingsData;
    achievements: AchievementItem[];
    facilities: FacilityItem[];
    latestNews: NewsItem[];
}>();

const pillars = computed(() => {
    if (props.settings.hero_pillars && props.settings.hero_pillars.length > 0) {
        return props.settings.hero_pillars;
    }
    return [
        {
            title: 'AKADEMIK',
            description:
                'Pondasi pembelajaran aktif untuk berpikir kritis dan kreatif.',
        },
        {
            title: 'PRESTASI',
            description:
                'Mengasah bakat siswa di bidang sains, olahraga, seni, dan agama.',
        },
        {
            title: 'FASILITAS',
            description:
                'Lingkungan belajar nyaman, aman, dan mendukung tumbuh kembang.',
        },
        {
            title: 'KARAKTER',
            description:
                'Membentuk pribadi disiplin, jujur, santun, dan berakhlak mulia.',
        },
    ];
});

const { activePillarIndex, selectPillar } = useHeroPillarRotation(
    pillars.value.length,
);

const heroSlides = computed(() => {
    const images = [
        props.settings.hero_image_url,
        ...props.facilities.map((item) => item.image_url),
        ...props.achievements.map((item) => item.image_url),
        ...props.latestNews.map((item) => item.image_url),
    ].filter((image): image is string => Boolean(image));

    const fallbackImages = [
        'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=2200&q=85',
        'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=2200&q=85',
        'https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?auto=format&fit=crop&w=2200&q=85',
    ];

    return [...new Set([...images, ...fallbackImages])].slice(0, 5);
});

const { activeSlideIndex, isPlaying, selectSlide, start, stop } =
    useHeroImageSlider(heroSlides.value.length);

const heroBackgroundStyle = computed(() => ({
    backgroundImage: `url('${heroSlides.value[activeSlideIndex.value]}')`,
    backgroundPosition: 'center 42%',
}));

const handleHeroKeydown = (event: KeyboardEvent) => {
    if (event.key === 'ArrowLeft') {
        selectSlide(activeSlideIndex.value - 1);
    } else if (event.key === 'ArrowRight') {
        selectSlide(activeSlideIndex.value + 1);
    }
};
</script>

<template>
    <Head :title="`Beranda - ${settings.school_name}`" />

    <LandingLayout :settings="settings">
        <!-- HERO SECTION -->
        <section class="lp-hero" @keydown="handleHeroKeydown">
            <Transition name="lp-hero-image">
                <div
                    :key="activeSlideIndex"
                    class="lp-hero-bg"
                    :style="heroBackgroundStyle"
                    aria-hidden="true"
                />
            </Transition>
            <div class="lp-hero-overlay" />

            <!-- Spacer for fixed header -->
            <div class="relative z-10 h-32 sm:h-24" />

            <!-- Center Hero Content -->
            <div
                class="relative z-10 mx-auto flex max-w-4xl flex-col items-center px-4 py-12 text-center sm:px-6"
            >
                <h1 class="lp-hero-title mt-5 font-bold text-white">
                    {{ settings.hero_title }}
                </h1>
                <p v-if="settings.tagline" class="lp-hero-tagline">
                    {{ settings.tagline }}
                </p>
                <div class="mt-8">
                    <Link
                        :href="settings.hero_cta_link || '/profil'"
                        class="lp-btn-primary"
                    >
                        <span>{{
                            settings.hero_cta_text || 'SELENGKAPNYA'
                        }}</span>
                        <span class="lp-hero-cta-arrow" aria-hidden="true"
                            >&#8599;</span
                        >
                    </Link>
                </div>
                <div
                    v-if="heroSlides.length > 1"
                    class="lp-hero-pagination"
                    aria-label="Pilih foto beranda"
                >
                    <button
                        v-for="(_, index) in heroSlides"
                        :key="index"
                        type="button"
                        :class="[
                            'lp-hero-dot',
                            { 'is-active': activeSlideIndex === index },
                        ]"
                        :aria-label="`Tampilkan foto ${index + 1}`"
                        :aria-pressed="activeSlideIndex === index"
                        @click="selectSlide(index)"
                    />
                    <span>{{
                        String(activeSlideIndex + 1).padStart(2, '0')
                    }}</span>
                    <span class="lp-hero-pagination-divider">/</span>
                    <span>{{
                        String(heroSlides.length).padStart(2, '0')
                    }}</span>
                    <button
                        type="button"
                        class="lp-hero-play-toggle"
                        :aria-label="
                            isPlaying ? 'Jeda slider foto' : 'Putar slider foto'
                        "
                        :aria-pressed="isPlaying"
                        @click="isPlaying ? stop() : start()"
                    >
                        <Pause v-if="isPlaying" class="h-3 w-3" />
                        <Play v-else class="h-3 w-3" />
                    </button>
                </div>
            </div>
        </section>

        <!-- SAMBUTAN KEPALA SEKOLAH & STATISTIK -->
        <section id="sambutan" class="bg-white py-16 sm:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid items-center gap-12 lg:grid-cols-12">
                    <div class="lg:col-span-5">
                        <div
                            class="relative overflow-hidden rounded-xl border border-slate-200 bg-slate-100 shadow-lg"
                        >
                            <img
                                v-if="settings.principal_photo_url"
                                :src="settings.principal_photo_url"
                                :alt="settings.principal_name"
                                class="aspect-[4/4.3] w-full object-cover"
                            />
                            <div
                                v-else
                                class="flex aspect-[4/4.3] flex-col items-center justify-center bg-gradient-to-br from-slate-800 to-slate-900 p-8 text-center text-white"
                            >
                                <Users class="mb-3 h-14 w-14 text-[#E31721]" />
                                <p class="text-base font-bold">
                                    {{ settings.principal_name }}
                                </p>
                                <p class="mt-1 text-xs text-slate-300">
                                    {{ settings.principal_title }}
                                </p>
                            </div>
                            <div
                                class="border-t-4 border-[#E31721] bg-slate-900 px-5 py-4 text-white"
                            >
                                <p class="text-sm font-bold">
                                    {{ settings.principal_name }}
                                </p>
                                <p class="text-xs text-slate-300">
                                    {{ settings.principal_title }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-7">
                        <SectionHeader
                            kicker="Sambutan Kepala Sekolah"
                            :title="`Selamat Datang di ${settings.school_name}`"
                        />
                        <div
                            class="mt-5 space-y-3 text-sm leading-relaxed whitespace-pre-line text-slate-600 sm:text-base"
                        >
                            {{ settings.principal_message }}
                        </div>

                        <div class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-4">
                            <div
                                class="rounded-lg border border-slate-200 bg-slate-50 p-4 text-center"
                            >
                                <p
                                    class="text-2xl font-extrabold text-[#E31721]"
                                >
                                    {{ settings.student_count }}
                                </p>
                                <p
                                    class="mt-1 text-xs font-semibold text-slate-600 uppercase"
                                >
                                    Siswa Aktif
                                </p>
                            </div>
                            <div
                                class="rounded-lg border border-slate-200 bg-slate-50 p-4 text-center"
                            >
                                <p
                                    class="text-2xl font-extrabold text-[#E31721]"
                                >
                                    {{ settings.teacher_count }}
                                </p>
                                <p
                                    class="mt-1 text-xs font-semibold text-slate-600 uppercase"
                                >
                                    Guru & Tendik
                                </p>
                            </div>
                            <div
                                class="rounded-lg border border-slate-200 bg-slate-50 p-4 text-center"
                            >
                                <p
                                    class="text-2xl font-extrabold text-[#E31721]"
                                >
                                    {{ settings.study_group_count }}
                                </p>
                                <p
                                    class="mt-1 text-xs font-semibold text-slate-600 uppercase"
                                >
                                    Rombel
                                </p>
                            </div>
                            <div
                                class="rounded-lg border border-slate-200 bg-slate-50 p-4 text-center"
                            >
                                <p
                                    class="text-2xl font-extrabold text-[#E31721]"
                                >
                                    {{ settings.accreditation || 'B' }}
                                </p>
                                <p
                                    class="mt-1 text-xs font-semibold text-slate-600 uppercase"
                                >
                                    Akreditasi
                                </p>
                            </div>
                        </div>

                        <div class="mt-7">
                            <Link href="/profil" class="lp-btn-outline">
                                <span>Lihat Profil Lengkap</span>
                                <ChevronRight class="h-4 w-4" />
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- PRESTASI UNGGULAN -->
        <section class="border-t border-slate-200 bg-slate-50 py-16 sm:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div
                    class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end"
                >
                    <SectionHeader
                        kicker="Prestasi Sekolah"
                        title="Capaian & Prestasi Siswa"
                        subtitle="Berbagai penghargaan akademik maupun non-akademik yang diraih siswa SDN 138/1 Jangga Baru."
                    />
                    <Link
                        href="/prestasi"
                        class="inline-flex items-center gap-1.5 text-xs font-bold tracking-wider text-[#E31721] uppercase hover:underline"
                    >
                        <span>Semua Prestasi</span>
                        <ChevronRight class="h-4 w-4" />
                    </Link>
                </div>

                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <article
                        v-for="item in achievements"
                        :key="item.id"
                        class="lp-card flex flex-col"
                    >
                        <div class="relative aspect-[16/10] bg-slate-200">
                            <img
                                v-if="item.image_url"
                                :src="item.image_url"
                                :alt="item.title"
                                class="h-full w-full object-cover"
                            />
                            <div
                                v-else
                                class="flex h-full w-full items-center justify-center bg-gradient-to-br from-[#E31721]/90 to-[#7a0a10] text-white"
                            >
                                <Award class="h-11 w-11 opacity-90" />
                            </div>
                            <span
                                class="absolute top-3 left-3 rounded bg-slate-900/85 px-2.5 py-1 text-[11px] font-bold text-white"
                            >
                                {{ item.year }}
                            </span>
                        </div>
                        <div class="flex flex-1 flex-col p-5">
                            <div class="flex items-center gap-2">
                                <span class="lp-badge-red">{{
                                    item.category
                                }}</span>
                                <span
                                    class="text-xs font-medium text-slate-500"
                                >
                                    {{ item.level }}
                                </span>
                            </div>
                            <h3
                                class="mt-3 line-clamp-2 text-base font-bold text-slate-900"
                            >
                                {{ item.title }}
                            </h3>
                            <p
                                v-if="item.student_name"
                                class="mt-2 text-xs font-semibold text-slate-600"
                            >
                                {{ item.student_name }}
                            </p>
                            <p
                                class="mt-2 line-clamp-3 text-xs leading-relaxed text-slate-500"
                            >
                                {{ item.description }}
                            </p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- FASILITAS SEKOLAH -->
        <section class="bg-white py-16 sm:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div
                    class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end"
                >
                    <SectionHeader
                        kicker="Sarana & Prasarana"
                        title="Fasilitas Pendukung Belajar"
                        subtitle="Lingkungan belajar yang tertata rapi untuk kenyamanan dan keamanan seluruh peserta didik."
                    />
                    <Link
                        href="/fasilitas"
                        class="inline-flex items-center gap-1.5 text-xs font-bold tracking-wider text-[#E31721] uppercase hover:underline"
                    >
                        <span>Lihat Semua Fasilitas</span>
                        <ChevronRight class="h-4 w-4" />
                    </Link>
                </div>

                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <article
                        v-for="item in facilities"
                        :key="item.id"
                        class="lp-card flex flex-col"
                    >
                        <div class="relative aspect-[16/10] bg-slate-200">
                            <img
                                v-if="item.image_url"
                                :src="item.image_url"
                                :alt="item.name"
                                class="h-full w-full object-cover"
                            />
                            <div
                                v-else
                                class="flex h-full w-full items-center justify-center bg-gradient-to-br from-slate-800 to-slate-900 text-white"
                            >
                                <Building2 class="h-11 w-11 text-[#E31721]" />
                            </div>
                        </div>
                        <div class="flex flex-1 flex-col p-5">
                            <span class="lp-badge-red self-start">{{
                                item.category
                            }}</span>
                            <h3 class="mt-3 text-base font-bold text-slate-900">
                                {{ item.name }}
                            </h3>
                            <p
                                class="mt-2 line-clamp-3 text-xs leading-relaxed text-slate-500"
                            >
                                {{ item.description }}
                            </p>
                            <div
                                v-if="item.capacity"
                                class="mt-auto pt-4 text-xs font-semibold text-slate-700"
                            >
                                Kapasitas: {{ item.capacity }}
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- BERITA TERBARU -->
        <section class="border-t border-slate-200 bg-slate-50 py-16 sm:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div
                    class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end"
                >
                    <SectionHeader
                        kicker="Kabar Sekolah"
                        title="Berita & Pengumuman Terbaru"
                        subtitle="Informasi kegiatan sekolah, pengumuman PPDB, dan agenda terbaru SDN 138/1 Jangga Baru."
                    />
                    <Link
                        href="/berita"
                        class="inline-flex items-center gap-1.5 text-xs font-bold tracking-wider text-[#E31721] uppercase hover:underline"
                    >
                        <span>Semua Berita</span>
                        <ChevronRight class="h-4 w-4" />
                    </Link>
                </div>

                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    <article
                        v-for="article in latestNews"
                        :key="article.id"
                        class="lp-card flex flex-col"
                    >
                        <Link
                            :href="`/berita/${article.slug}`"
                            class="block aspect-[16/10] bg-slate-200"
                        >
                            <img
                                v-if="article.image_url"
                                :src="article.image_url"
                                :alt="article.title"
                                class="h-full w-full object-cover"
                            />
                            <div
                                v-else
                                class="flex h-full w-full items-center justify-center bg-gradient-to-br from-slate-800 to-[#3a090e] text-white"
                            >
                                <Newspaper class="h-10 w-10 text-[#E31721]" />
                            </div>
                        </Link>
                        <div class="flex flex-1 flex-col p-5">
                            <div
                                class="flex items-center justify-between gap-2"
                            >
                                <span class="lp-badge-red">{{
                                    article.category
                                }}</span>
                                <span
                                    class="inline-flex items-center gap-1 text-xs text-slate-500"
                                >
                                    <Calendar class="h-3.5 w-3.5" />
                                    {{
                                        formatIndonesianDate(
                                            article.published_at,
                                        )
                                    }}
                                </span>
                            </div>
                            <Link :href="`/berita/${article.slug}`">
                                <h3
                                    class="mt-3 line-clamp-2 text-base font-bold text-slate-900 transition hover:text-[#E31721]"
                                >
                                    {{ article.title }}
                                </h3>
                            </Link>
                            <p
                                class="mt-2 line-clamp-3 text-xs leading-relaxed text-slate-600"
                            >
                                {{ article.excerpt }}
                            </p>
                            <Link
                                :href="`/berita/${article.slug}`"
                                class="mt-auto inline-flex items-center gap-1 pt-4 text-xs font-bold text-[#E31721] uppercase hover:underline"
                            >
                                <span>Baca Selengkapnya</span>
                                <ChevronRight class="h-3.5 w-3.5" />
                            </Link>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- CTA KONTAK KAMI -->
        <section class="bg-[#E31721] py-14 text-white">
            <div
                class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-6 px-4 text-center sm:px-6 md:flex-row md:text-left lg:px-8"
            >
                <div>
                    <p
                        class="text-xs font-bold tracking-[0.2em] text-white/85 uppercase"
                    >
                        Informasi & Pendaftaran
                    </p>
                    <h2 class="mt-1.5 text-2xl font-bold sm:text-3xl">
                        Ada Pertanyaan Seputar {{ settings.school_name }}?
                    </h2>
                    <p class="mt-2 text-sm text-white/90">
                        Hubungi kami untuk informasi PPDB, jadwal sekolah, atau
                        kunjungan langsung ke lokasi.
                    </p>
                </div>
                <Link
                    href="/kontak"
                    class="shrink-0 rounded-sm bg-white px-7 py-3.5 text-xs font-bold tracking-[0.16em] text-[#E31721] uppercase shadow-lg transition hover:bg-slate-100"
                >
                    Hubungi Kami
                </Link>
            </div>
        </section>
    </LandingLayout>
</template>
