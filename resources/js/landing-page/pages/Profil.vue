<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { CheckCircle2, School, Target, Users } from '@lucide/vue';
import { computed } from 'vue';
import SectionHeader from '@/landing-page/components/SectionHeader.vue';
import {
    parseMissionLines,
    type SchoolSettingsData,
} from '@/landing-page/js/landing';
import LandingLayout from '@/landing-page/layouts/LandingLayout.vue';

const props = defineProps<{
    settings: SchoolSettingsData;
}>();

const missionLines = computed(() => parseMissionLines(props.settings.mission));
</script>

<template>
    <Head :title="`Profil - ${settings.school_name}`" />

    <LandingLayout :settings="settings" :solid-header="true">
        <section class="lp-page-banner">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <p
                    class="text-xs font-bold tracking-[0.22em] text-[#E31721] uppercase"
                >
                    Profil Sekolah
                </p>
                <h1 class="mt-2 text-3xl font-bold sm:text-4xl">
                    {{ settings.school_name }}
                </h1>
                <p class="mt-3 max-w-2xl text-sm text-slate-300 sm:text-base">
                    {{ settings.tagline }}
                </p>
            </div>
        </section>

        <!-- Identitas & Statistik -->
        <section class="bg-white py-14 sm:py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                    <div
                        class="rounded-lg border border-slate-200 bg-slate-50 p-5"
                    >
                        <p
                            class="text-xs font-semibold text-slate-500 uppercase"
                        >
                            NPSN
                        </p>
                        <p class="mt-1 text-xl font-bold text-slate-900">
                            {{ settings.npsn || '-' }}
                        </p>
                    </div>
                    <div
                        class="rounded-lg border border-slate-200 bg-slate-50 p-5"
                    >
                        <p
                            class="text-xs font-semibold text-slate-500 uppercase"
                        >
                            Akreditasi
                        </p>
                        <p class="mt-1 text-xl font-bold text-[#E31721]">
                            {{ settings.accreditation || 'B' }}
                        </p>
                    </div>
                    <div
                        class="rounded-lg border border-slate-200 bg-slate-50 p-5"
                    >
                        <p
                            class="text-xs font-semibold text-slate-500 uppercase"
                        >
                            Jumlah Siswa
                        </p>
                        <p class="mt-1 text-xl font-bold text-slate-900">
                            {{ settings.student_count }} Siswa
                        </p>
                    </div>
                    <div
                        class="rounded-lg border border-slate-200 bg-slate-50 p-5"
                    >
                        <p
                            class="text-xs font-semibold text-slate-500 uppercase"
                        >
                            Tenaga Pendidik
                        </p>
                        <p class="mt-1 text-xl font-bold text-slate-900">
                            {{ settings.teacher_count }} Guru
                        </p>
                    </div>
                    <div
                        class="rounded-lg border border-slate-200 bg-slate-50 p-5"
                    >
                        <p
                            class="text-xs font-semibold text-slate-500 uppercase"
                        >
                            Rombongan Belajar
                        </p>
                        <p class="mt-1 text-xl font-bold text-slate-900">
                            {{ settings.study_group_count }} Kelas
                        </p>
                    </div>
                </div>

                <!-- Sejarah & Foto Sekolah -->
                <div class="mt-14 grid items-center gap-10 lg:grid-cols-12">
                    <div class="lg:col-span-6">
                        <SectionHeader
                            kicker="Sejarah Singkat"
                            :title="`Mengenal ${settings.school_name}`"
                        />
                        <div
                            class="mt-5 space-y-4 text-sm leading-relaxed whitespace-pre-line text-slate-600 sm:text-base"
                        >
                            {{ settings.history }}
                        </div>
                    </div>

                    <div class="lg:col-span-6">
                        <div
                            class="overflow-hidden rounded-xl border border-slate-200 bg-slate-100 shadow-md"
                        >
                            <img
                                v-if="settings.profile_image_url"
                                :src="settings.profile_image_url"
                                :alt="settings.school_name"
                                class="aspect-[16/10] w-full object-cover"
                            />
                            <div
                                v-else
                                class="flex aspect-[16/10] flex-col items-center justify-center bg-gradient-to-br from-slate-800 to-slate-900 p-8 text-white"
                            >
                                <School class="mb-3 h-14 w-14 text-[#E31721]" />
                                <p class="text-base font-bold">
                                    {{ settings.school_name }}
                                </p>
                                <p class="mt-1 text-xs text-slate-300">
                                    Kec. Batin XXIV, Kab. Batang Hari
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Visi & Misi -->
        <section class="border-t border-slate-200 bg-slate-50 py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-8 lg:grid-cols-12">
                    <div
                        class="rounded-xl border-t-4 border-[#E31721] bg-white p-8 shadow-sm lg:col-span-5"
                    >
                        <div class="flex items-center gap-3">
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#E31721]/10 text-[#E31721]"
                            >
                                <Target class="h-5 w-5" />
                            </div>
                            <h2 class="text-xl font-bold text-slate-900">
                                Visi Sekolah
                            </h2>
                        </div>
                        <p
                            class="mt-5 text-base leading-relaxed font-medium text-slate-700"
                        >
                            "{{ settings.vision }}"
                        </p>
                    </div>

                    <div
                        class="rounded-xl border-t-4 border-slate-900 bg-white p-8 shadow-sm lg:col-span-7"
                    >
                        <div class="flex items-center gap-3">
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#E31721]/10 text-[#E31721]"
                            >
                                <Users class="h-5 w-5" />
                            </div>
                            <h2 class="text-xl font-bold text-slate-900">
                                Misi Sekolah
                            </h2>
                        </div>
                        <ul class="mt-5 space-y-3">
                            <li
                                v-for="(line, index) in missionLines"
                                :key="index"
                                class="flex items-start gap-3 text-sm leading-relaxed text-slate-600 sm:text-base"
                            >
                                <CheckCircle2
                                    class="mt-0.5 h-5 w-5 shrink-0 text-[#E31721]"
                                />
                                <span>{{ line }}</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="mt-12 text-center">
                    <Link href="/kontak" class="lp-btn-primary">
                        Hubungi Sekolah
                    </Link>
                </div>
            </div>
        </section>
    </LandingLayout>
</template>
