<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Award } from '@lucide/vue';
import { computed, ref } from 'vue';
import type {
    AchievementItem,
    SchoolSettingsData,
} from '@/landing-page/js/landing';
import LandingLayout from '@/landing-page/layouts/LandingLayout.vue';

const props = defineProps<{
    settings: SchoolSettingsData;
    achievements: AchievementItem[];
}>();

const selectedCategory = ref('Semua');

const categories = computed(() => {
    const unique = new Set(props.achievements.map((item) => item.category));
    return ['Semua', ...Array.from(unique)];
});

const filteredAchievements = computed(() => {
    if (selectedCategory.value === 'Semua') {
        return props.achievements;
    }
    return props.achievements.filter(
        (item) => item.category === selectedCategory.value,
    );
});
</script>

<template>
    <Head :title="`Prestasi - ${settings.school_name}`" />

    <LandingLayout :settings="settings" :solid-header="true">
        <section class="lp-page-banner">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <p
                    class="text-xs font-bold tracking-[0.22em] text-[#E31721] uppercase"
                >
                    Prestasi & Penghargaan
                </p>
                <h1 class="mt-2 text-3xl font-bold sm:text-4xl">
                    Prestasi {{ settings.school_name }}
                </h1>
                <p class="mt-3 max-w-2xl text-sm text-slate-300 sm:text-base">
                    Dokumentasi pencapaian siswa dan siswi dalam berbagai ajang
                    kompetisi akademik, olahraga, seni, dan keagamaan.
                </p>
            </div>
        </section>

        <section class="bg-slate-50 py-14 sm:py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <!-- Filter Kategori -->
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

                <!-- Grid Prestasi -->
                <div
                    v-if="filteredAchievements.length > 0"
                    class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3"
                >
                    <article
                        v-for="item in filteredAchievements"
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
                                <Award class="h-12 w-12 opacity-90" />
                            </div>
                            <span
                                class="absolute top-3 left-3 rounded bg-slate-900/90 px-3 py-1 text-xs font-bold text-white"
                            >
                                Tahun {{ item.year }}
                            </span>
                        </div>
                        <div class="flex flex-1 flex-col p-6">
                            <div class="flex items-center gap-2">
                                <span class="lp-badge-red">{{
                                    item.category
                                }}</span>
                                <span
                                    class="text-xs font-semibold text-slate-500"
                                    style="text-align: right; flex: 1;"
                                >
                                    Tingkat {{ item.level }}
                                </span>
                            </div>
                            <h2 class="mt-3 text-lg font-bold text-slate-900">
                                {{ item.title }}
                            </h2>
                            <p
                                v-if="item.student_name"
                                class="mt-2 text-xs font-semibold text-[#E31721]"
                            >
                                Peraih: {{ item.student_name }}
                            </p>
                            <p
                                class="mt-3 text-sm leading-relaxed text-slate-600"
                            >
                                {{ item.description }}
                            </p>
                        </div>
                    </article>
                </div>

                <div
                    v-else
                    class="mt-12 rounded-xl border border-dashed border-slate-300 bg-white p-12 text-center text-sm text-slate-500"
                >
                    Belum ada data prestasi pada kategori ini.
                </div>
            </div>
        </section>
    </LandingLayout>
</template>
