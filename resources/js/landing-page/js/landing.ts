import { onMounted, onUnmounted, ref, watch } from 'vue';

export interface HeroPillar {
    title: string;
    description: string;
}

export interface HeroImage {
    id: number;
    image_url: string;
}

export interface SchoolSettingsData {
    school_name: string;
    tagline: string | null;
    logo_url: string | null;
    hero_subtitle: string;
    hero_title: string;
    hero_cta_text: string;
    hero_cta_link: string;
    hero_image_url: string | null;
    hero_images: HeroImage[];
    hero_pillars: HeroPillar[] | null;
    principal_name: string;
    principal_title: string;
    principal_photo_url: string | null;
    principal_message: string | null;
    profile_image_url: string | null;
    history: string | null;
    vision: string | null;
    mission: string | null;
    npsn: string | null;
    accreditation: string | null;
    student_count: number;
    teacher_count: number;
    study_group_count: number;
    address: string | null;
    phone: string | null;
    email: string | null;
    whatsapp: string | null;
    operating_hours: string | null;
    map_embed_url: string | null;
    facebook_url: string | null;
    instagram_url: string | null;
    youtube_url: string | null;
    footer_description: string | null;
}

export interface AchievementItem {
    id: number;
    title: string;
    category: string;
    level: string;
    year: string;
    student_name: string | null;
    description: string | null;
    image_url: string | null;
    is_featured: boolean;
    sort_order: number;
}

export interface FacilityItem {
    id: number;
    name: string;
    category: string;
    capacity: string | null;
    condition: string;
    description: string | null;
    image_url: string | null;
    is_featured: boolean;
    sort_order: number;
}

export interface NewsItem {
    id: number;
    title: string;
    slug: string;
    category: string;
    excerpt: string | null;
    content: string;
    image_url: string | null;
    author_name: string;
    published_at: string | null;
    is_published: boolean;
}

export const LANDING_NAV_ITEMS = [
    { label: 'Beranda', href: '/' },
    { label: 'Profil', href: '/profil' },
    { label: 'Prestasi', href: '/prestasi' },
    { label: 'Fasilitas', href: '/fasilitas' },
    { label: 'Berita', href: '/berita' },
    { label: 'Kontak Kami', href: '/kontak' },
] as const;

export function useLandingNavigation() {
    const isScrolled = ref(false);
    const isDrawerOpen = ref(false);

    const handleScroll = () => {
        isScrolled.value = window.scrollY > 36;
    };

    const openDrawer = () => {
        isDrawerOpen.value = true;
    };

    const closeDrawer = () => {
        isDrawerOpen.value = false;
    };

    const handleKeydown = (event: KeyboardEvent) => {
        if (event.key === 'Escape') {
            closeDrawer();
        }
    };

    watch(
        isDrawerOpen,
        (isOpen) => {
            document.body.style.overflow = isOpen ? 'hidden' : '';
        },
        { flush: 'sync' },
    );

    onMounted(() => {
        handleScroll();
        window.addEventListener('scroll', handleScroll, { passive: true });
        window.addEventListener('keydown', handleKeydown);
    });

    onUnmounted(() => {
        window.removeEventListener('scroll', handleScroll);
        window.removeEventListener('keydown', handleKeydown);
        document.body.style.overflow = '';
    });

    return {
        isScrolled,
        isDrawerOpen,
        openDrawer,
        closeDrawer,
    };
}

export function useHeroPillarRotation(totalPillars: number) {
    const activePillarIndex = ref(0);
    let intervalId: ReturnType<typeof setInterval> | null = null;

    const selectPillar = (index: number) => {
        activePillarIndex.value = index;
    };

    onMounted(() => {
        if (totalPillars <= 1) {
            return;
        }
        intervalId = setInterval(() => {
            activePillarIndex.value =
                (activePillarIndex.value + 1) % totalPillars;
        }, 5000);
    });

    onUnmounted(() => {
        if (intervalId) {
            clearInterval(intervalId);
        }
    });

    return {
        activePillarIndex,
        selectPillar,
    };
}

export function useHeroImageSlider(totalSlides: number, interval = 6500) {
    const activeSlideIndex = ref(0);
    const isPlaying = ref(false);
    let intervalId: ReturnType<typeof setInterval> | null = null;

    const stop = () => {
        if (intervalId) {
            clearInterval(intervalId);
            intervalId = null;
        }
        isPlaying.value = false;
    };

    const start = () => {
        if (totalSlides <= 1 || intervalId) {
            return;
        }

        isPlaying.value = true;
        intervalId = setInterval(() => {
            activeSlideIndex.value = (activeSlideIndex.value + 1) % totalSlides;
        }, interval);
    };

    const selectSlide = (index: number) => {
        if (totalSlides > 0) {
            activeSlideIndex.value = (index + totalSlides) % totalSlides;
        }
    };

    onMounted(() => {
        if (
            totalSlides <= 1 ||
            window.matchMedia('(prefers-reduced-motion: reduce)').matches
        ) {
            return;
        }
        start();
    });

    onUnmounted(() => {
        stop();
    });

    return { activeSlideIndex, isPlaying, selectSlide, start, stop };
}

export function formatIndonesianDate(dateString: string | null): string {
    if (!dateString) {
        return '-';
    }

    const date = new Date(dateString);
    if (Number.isNaN(date.getTime())) {
        return dateString;
    }

    return new Intl.DateTimeFormat('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    }).format(date);
}

export function parseMissionLines(mission: string | null): string[] {
    if (!mission) {
        return [];
    }

    return mission
        .split('\n')
        .map((line) => line.trim())
        .filter((line) => line.length > 0);
}

export function buildWhatsappUrl(whatsapp: string | null): string | null {
    if (!whatsapp) {
        return null;
    }
    const digits = whatsapp.replace(/\D/g, '');
    if (!digits) {
        return null;
    }
    return `https://wa.me/${digits}`;
}
