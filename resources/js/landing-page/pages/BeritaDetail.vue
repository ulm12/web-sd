<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, Calendar, Newspaper, User } from '@lucide/vue';
import {
    formatIndonesianDate,
    type NewsItem,
    type SchoolSettingsData,
} from '@/landing-page/js/landing';
import LandingLayout from '@/landing-page/layouts/LandingLayout.vue';

defineProps<{
    settings: SchoolSettingsData;
    article: NewsItem;
    relatedNews: NewsItem[];
}>();
</script>

<template>
    <Head :title="`${article.title} - ${settings.school_name}`" />

    <LandingLayout :settings="settings" :solid-header="true">
        <section class="lp-page-banner">
            <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
                <Link
                    href="/berita"
                    class="inline-flex items-center gap-2 text-xs font-bold tracking-wider text-slate-300 uppercase transition hover:text-white"
                >
                    <ArrowLeft class="h-4 w-4" />
                    <span>Kembali ke Berita</span>
                </Link>
                <div class="mt-4 flex flex-wrap items-center gap-3">
                    <span
                        class="rounded-full bg-[#E31721] px-3 py-1 text-xs font-bold text-white uppercase"
                    >
                        {{ article.category }}
                    </span>
                    <span
                        class="inline-flex items-center gap-1.5 text-xs text-slate-300"
                    >
                        <Calendar class="h-3.5 w-3.5" />
                        {{ formatIndonesianDate(article.published_at) }}
                    </span>
                    <span
                        class="inline-flex items-center gap-1.5 text-xs text-slate-300"
                    >
                        <User class="h-3.5 w-3.5" />
                        {{ article.author_name }}
                    </span>
                </div>
                <h1
                    class="mt-4 text-2xl leading-tight font-bold sm:text-4xl"
                >
                    {{ article.title }}
                </h1>
            </div>
        </section>

        <section class="bg-white py-12 sm:py-16">
            <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
                <div
                    v-if="article.image_url"
                    class="mb-8 overflow-hidden rounded-xl border border-slate-200 shadow-md"
                >
                    <img
                        :src="article.image_url"
                        :alt="article.title"
                        class="max-h-[460px] w-full object-cover"
                    />
                </div>

                <div
                    class="prose max-w-none text-base leading-relaxed whitespace-pre-line text-slate-700"
                >
                    {{ article.content }}
                </div>

                <div
                    v-if="relatedNews.length > 0"
                    class="mt-16 border-t border-slate-200 pt-10"
                >
                    <h2 class="text-xl font-bold text-slate-900">
                        Berita Lainnya
                    </h2>
                    <div class="mt-6 grid gap-6 sm:grid-cols-3">
                        <Link
                            v-for="item in relatedNews"
                            :key="item.id"
                            :href="`/berita/${item.slug}`"
                            class="lp-card flex flex-col"
                        >
                            <div class="aspect-[16/10] bg-slate-200">
                                <img
                                    v-if="item.image_url"
                                    :src="item.image_url"
                                    :alt="item.title"
                                    class="h-full w-full object-cover"
                                />
                                <div
                                    v-else
                                    class="flex h-full w-full items-center justify-center bg-slate-800 text-white"
                                >
                                    <Newspaper
                                        class="h-8 w-8 text-[#E31721]"
                                    />
                                </div>
                            </div>
                            <div class="p-4">
                                <span class="lp-badge-red">{{
                                    item.category
                                }}</span>
                                <h3
                                    class="mt-2 line-clamp-2 text-sm font-bold text-slate-900"
                                >
                                    {{ item.title }}
                                </h3>
                            </div>
                        </Link>
                    </div>
                </div>
            </div>
        </section>
    </LandingLayout>
</template>
