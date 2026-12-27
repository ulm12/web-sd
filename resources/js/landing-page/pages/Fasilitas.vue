<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Building2 } from '@lucide/vue';
import { computed, ref } from 'vue';
import type {
    FacilityItem,
    SchoolSettingsData,
} from '@/landing-page/js/landing';
import LandingLayout from '@/landing-page/layouts/LandingLayout.vue';

const props = defineProps<{
    settings: SchoolSettingsData;
    facilities: FacilityItem[];
}>();

const selectedCategory = ref('Semua');

const categories = computed(() => {
    const unique = new Set(props.facilities.map((item) => item.category));
    return ['Semua', ...Array.from(unique)];
});

const filteredFacilities = computed(() => {
    if (selectedCategory.value === 'Semua') {
        return props.facilities;
    }
    return props.facilities.filter(
        (item) => item.category === selectedCategory.value,
    );
});
</script>

<template>
    <Head :title="`Fasilitas - ${settings.school_name}`" />

    <LandingLayout :settings="settings" :solid-header="true">
        <section class="lp-page-banner">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <p
                    class="text-xs font-bold tracking-[0.22em] text-[#E31721] uppercase"
                >
                    Sarana & Prasarana
                </p>
                <h1 class="mt-2 text-3xl font-bold sm:text-4xl">
                    Fasilitas {{ settings.school_name }}
                </h1>
                <p class="mt-3 max-w-2xl text-sm text-slate-300 sm:text-base">
                    Berbagai fasilitas penunjang pembelajaran yang aman, bersih,
                    dan ramah anak untuk mendukung aktivitas akademik dan
                    ekstrakurikuler.
                </p>
            </div>
        </section>

        <section class="bg-slate-50 py-14 sm:py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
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

                <div
                    v-if="filteredFacilities.length > 0"
                    class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3"
                >
                    <article
                        v-for="item in filteredFacilities"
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
                                <Building2
                                    class="h-12 w-12 text-[#E31721]"
                                />
                            </div>
                            <span
                                class="absolute top-3 right-3 rounded bg-white/95 px-2.5 py-1 text-[11px] font-bold text-slate-800 shadow-sm"
                            >
                                Kondisi: {{ item.condition }}
                            </span>
                        </div>
                        <div class="flex flex-1 flex-col p-6">
                            <span class="lp-badge-red self-start">{{
                                item.category
                            }}</span>
                            <h2 class="mt-3 text-lg font-bold text-slate-900">
                                {{ item.name }}
                            </h2>
                            <p
                                class="mt-3 text-sm leading-relaxed text-slate-600"
                            >
                                {{ item.description }}
                            </p>
                            <div
                                v-if="item.capacity"
                                class="mt-auto border-t border-slate-100 pt-4 text-xs font-semibold text-slate-700"
                            >
                                Kapasitas: {{ item.capacity }}
                            </div>
                        </div>
                    </article>
                </div>

                <div
                    v-else
                    class="mt-12 rounded-xl border border-dashed border-slate-300 bg-white p-12 text-center text-sm text-slate-500"
                >
                    Belum ada data fasilitas pada kategori ini.
                </div>
            </div>
        </section>
    </LandingLayout>
</template>
