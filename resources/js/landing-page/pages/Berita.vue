<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Calendar, ChevronRight, Newspaper, Search, User } from '@lucide/vue';
import { computed, ref } from 'vue';
import {
    formatIndonesianDate,
    type NewsItem,
    type SchoolSettingsData,
} from '@/landing-page/js/landing';
import LandingLayout from '@/landing-page/layouts/LandingLayout.vue';

const props = defineProps<{
    settings: SchoolSettingsData;
    news: NewsItem[];
}>();

const selectedCategory = ref('Semua');
const searchQuery = ref('');

const categories = computed(() => {
    const unique = new Set(props.news.map((item) => item.category));
    return ['Semua', ...Array.from(unique)];
});

const filteredNews = computed(() => {
    return props.news.filter((item) => {
        const matchesCat =
            selectedCategory.value === 'Semua' ||
            item.category === selectedCategory.value;
        const q = searchQuery.value.trim().toLowerCase();
        const matchesQuery =
            !q ||
            item.title.toLowerCase().includes(q) ||
            (item.excerpt && item.excerpt.toLowerCase().includes(q));
        return matchesCat && matchesQuery;
    });
});
</script>

<template>
    <Head :title="`Berita - ${settings.school_name}`" />

    <LandingLayout :settings="settings" :solid-header="true">
        <section class="lp-page-banner">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <p
                    class="text-xs font-bold tracking-[0.22em] text-[#E31721] uppercase"
                >
                    Berita & Pengumuman
                </p>
                <h1 class="mt-2 text-3xl font-bold sm:text-4xl">
                    Kabar {{ settings.school_name }}
                </h1>
                <p class="mt-3 max-w-2xl text-sm text-slate-300 sm:text-base">
                    Berita kegiatan sekolah, pengumuman akademik, PPDB, serta
                    informasi terbaru untuk orang tua dan masyarakat.
                </p>
            </div>
        </section>

        <section class="bg-slate-50 py-14 sm:py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div
                    class="flex flex-col justify-between gap-4 md:flex-row md:items-center"
                >
                    <div class="flex flex-wrap gap-2">
                        <button
                            v-for="cat in categories"
                            :key="cat"
                            type="button"
                            :class="[
                                'cursor-pointer rounded-full px-4 py-2 text-xs font-bold tracking-wider uppercase transition',
                                selectedCategory === cat
                                    ? 'bg-[#E31721] text-white shadow-sm'
                                    : 'border border-slate-300 bg-white text-slate-700 hover:border-[#E31721] hover:text-[#E31721]',
                            ]"
                            @click="selectedCategory = cat"
                        >
                            {{ cat }}
                        </button>
                    </div>

                    <div class="relative w-full md:w-72">
                        <Search
                            class="absolute top-1/2 left-3.5 h-4 w-4 -translate-y-1/2 text-slate-400"
                        />
                        <input
                            v-model="searchQuery"
                            type="search"
                            placeholder="Cari berita..."
                            class="w-full rounded-lg border border-slate-300 bg-white py-2.5 pr-4 pl-10 text-sm text-slate-800 focus:border-[#E31721] focus:ring-2 focus:ring-[#E31721]/20 focus:outline-none"
                        />
                    </div>
                </div>

                <div
                    v-if="filteredNews.length > 0"
                    class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3"
                >
                    <article
                        v-for="article in filteredNews"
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
                                <Newspaper
                                    class="h-11 w-11 text-[#E31721]"
                                />
                            </div>
                        </Link>
                        <div class="flex flex-1 flex-col p-6">
                            <div class="flex items-center justify-between gap-2">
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
                                <h2
                                    class="mt-3 line-clamp-2 text-lg font-bold text-slate-900 transition hover:text-[#E31721]"
                                >
                                    {{ article.title }}
                                </h2>
                            </Link>

                            <p
                                class="mt-2.5 line-clamp-3 text-sm leading-relaxed text-slate-600"
                            >
                                {{ article.excerpt }}
                            </p>

                            <div
                                class="mt-auto flex items-center justify-between border-t border-slate-100 pt-4 text-xs"
                            >
                                <span
                                    class="inline-flex items-center gap-1.5 text-slate-500"
                                >
                                    <User class="h-3.5 w-3.5" />
                                    {{ article.author_name }}
                                </span>
                                <Link
                                    :href="`/berita/${article.slug}`"
                                    class="inline-flex items-center gap-1 font-bold text-[#E31721] uppercase hover:underline"
                                >
                                    <span>Baca</span>
                                    <ChevronRight class="h-3.5 w-3.5" />
                                </Link>
                            </div>
                        </div>
                    </article>
                </div>

                <div
                    v-else
                    class="mt-12 rounded-xl border border-dashed border-slate-300 bg-white p-12 text-center text-sm text-slate-500"
                >
                    Tidak ada berita yang sesuai dengan pencarian Anda.
                </div>
            </div>
        </section>
    </LandingLayout>
</template>
