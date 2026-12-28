<script setup lang="ts">
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { CheckCircle2, ImagePlus, Save, Trash2 } from '@lucide/vue';
import { computed, ref } from 'vue';
import type { SchoolSettingsData } from '@/landing-page/js/landing';
import { update as updateLandingSettings } from '@/actions/App/Http/Controllers/Dashboard/SchoolSettingController';
import { dashboard } from '@/routes';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            {
                title: 'Pengaturan Beranda, Profil & Peta',
                href: '/dashboard/landing-settings',
            },
        ],
    },
});

const props = defineProps<{
    settings: SchoolSettingsData;
}>();

const page = usePage();
const flashSuccess = computed(
    () => (page.props.flash as { success?: string } | undefined)?.success,
);

const activeTab = ref<'hero' | 'profil' | 'kontak'>('hero');

const form = useForm({
    school_name: props.settings.school_name ?? 'SDN 138/1 Jangga Baru',
    tagline: props.settings.tagline ?? '',
    hero_subtitle: props.settings.hero_subtitle ?? '',
    hero_title: props.settings.hero_title ?? '',
    hero_cta_text: props.settings.hero_cta_text ?? 'SELENGKAPNYA',
    hero_cta_link: props.settings.hero_cta_link ?? '/profil',
    principal_name: props.settings.principal_name ?? '',
    principal_title: props.settings.principal_title ?? '',
    principal_message: props.settings.principal_message ?? '',
    history: props.settings.history ?? '',
    vision: props.settings.vision ?? '',
    mission: props.settings.mission ?? '',
    npsn: props.settings.npsn ?? '',
    accreditation: props.settings.accreditation ?? 'B',
    student_count: props.settings.student_count ?? 0,
    teacher_count: props.settings.teacher_count ?? 0,
    study_group_count: props.settings.study_group_count ?? 0,
    address: props.settings.address ?? '',
    phone: props.settings.phone ?? '',
    email: props.settings.email ?? '',
    whatsapp: props.settings.whatsapp ?? '',
    operating_hours: props.settings.operating_hours ?? '',
    map_embed_url: props.settings.map_embed_url ?? '',
    facebook_url: props.settings.facebook_url ?? '',
    instagram_url: props.settings.instagram_url ?? '',
    youtube_url: props.settings.youtube_url ?? '',
    footer_description: props.settings.footer_description ?? '',
    logo: null as File | null,
    hero_image_files: [] as File[],
    remove_hero_images: [] as number[],
    principal_photo: null as File | null,
    profile_image: null as File | null,
    remove_logo: false,
    remove_principal_photo: false,
    remove_profile_image: false,
});

const heroImageError = computed(
    () =>
        form.errors.hero_image_files ??
        Object.entries(form.errors).find(([field]) =>
            field.startsWith('hero_image_files.'),
        )?.[1],
);

function handleFileChange(
    event: Event,
    field: 'logo' | 'principal_photo' | 'profile_image',
    removeField:
        | 'remove_logo'
        | 'remove_principal_photo'
        | 'remove_profile_image',
) {
    const input = event.target as HTMLInputElement;
    if (input.files && input.files[0]) {
        form[field] = input.files[0];
        form[removeField] = false;
    }
}

function handleHeroImagesChange(event: Event) {
    const input = event.target as HTMLInputElement;

    if (input.files) {
        form.hero_image_files = [
            ...form.hero_image_files,
            ...Array.from(input.files),
        ];
    }

    input.value = '';
}

function removePendingHeroImage(index: number) {
    form.hero_image_files = form.hero_image_files.filter(
        (_, fileIndex) => fileIndex !== index,
    );
}

function toggleHeroImageRemoval(imageId: number) {
    form.remove_hero_images = form.remove_hero_images.includes(imageId)
        ? form.remove_hero_images.filter((id) => id !== imageId)
        : [...form.remove_hero_images, imageId];
}

function submit() {
    form.post(updateLandingSettings.url(), {
        forceFormData: true,
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Pengaturan Landing Page" />

    <div class="mx-auto flex w-full max-w-5xl flex-1 flex-col gap-6 p-4 md:p-6">
        <div
            class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
        >
            <div>
                <h1 class="text-2xl font-bold">
                    Pengaturan Landing Page & Profil
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Ubah gambar, teks hero, profil sekolah, kontak, dan peta
                    lokasi di footer.
                </p>
            </div>
            <button
                type="button"
                :disabled="form.processing"
                class="inline-flex cursor-pointer items-center gap-2 rounded-lg bg-[#E31721] px-5 py-2.5 text-xs font-bold tracking-wider text-white uppercase transition hover:bg-[#b81018] disabled:opacity-60"
                @click="submit"
            >
                <Save class="h-4 w-4" />
                <span>{{
                    form.processing ? 'Menyimpan...' : 'Simpan Semua Perubahan'
                }}</span>
            </button>
        </div>

        <div
            v-if="flashSuccess"
            class="flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800"
        >
            <CheckCircle2 class="h-5 w-5 shrink-0" />
            <span>{{ flashSuccess }}</span>
        </div>

        <!-- Tabs -->
        <div class="flex flex-wrap gap-2 border-b border-border pb-3">
            <button
                type="button"
                :class="[
                    'cursor-pointer rounded-lg px-4 py-2 text-xs font-bold tracking-wider uppercase transition',
                    activeTab === 'hero'
                        ? 'bg-[#E31721] text-white'
                        : 'bg-muted text-muted-foreground hover:text-foreground',
                ]"
                @click="activeTab = 'hero'"
            >
                Beranda & Hero
            </button>
            <button
                type="button"
                :class="[
                    'cursor-pointer rounded-lg px-4 py-2 text-xs font-bold tracking-wider uppercase transition',
                    activeTab === 'profil'
                        ? 'bg-[#E31721] text-white'
                        : 'bg-muted text-muted-foreground hover:text-foreground',
                ]"
                @click="activeTab = 'profil'"
            >
                Profil & Kepala Sekolah
            </button>
            <button
                type="button"
                :class="[
                    'cursor-pointer rounded-lg px-4 py-2 text-xs font-bold tracking-wider uppercase transition',
                    activeTab === 'kontak'
                        ? 'bg-[#E31721] text-white'
                        : 'bg-muted text-muted-foreground hover:text-foreground',
                ]"
                @click="activeTab = 'kontak'"
            >
                Kontak & Peta Footer
            </button>
        </div>

        <form class="space-y-6" @submit.prevent="submit">
            <!-- TAB 1: BERANDA & HERO -->
            <div v-show="activeTab === 'hero'" class="space-y-6">
                <div class="rounded-xl border border-border bg-card p-6">
                    <h2 class="text-base font-bold">Identitas & Hero Utama</h2>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="text-xs font-semibold uppercase"
                                >Nama Sekolah</label
                            >
                            <input
                                v-model="form.school_name"
                                type="text"
                                class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                            />
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase"
                                >Tagline Sekolah</label
                            >
                            <input
                                v-model="form.tagline"
                                type="text"
                                class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                            />
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase"
                                >Subjudul Hero (Atas)</label
                            >
                            <input
                                v-model="form.hero_subtitle"
                                type="text"
                                class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                            />
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase"
                                >Judul Besar Hero</label
                            >
                            <input
                                v-model="form.hero_title"
                                type="text"
                                class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                            />
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase"
                                >Teks Tombol CTA</label
                            >
                            <input
                                v-model="form.hero_cta_text"
                                type="text"
                                class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                            />
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase"
                                >Link Tombol CTA</label
                            >
                            <input
                                v-model="form.hero_cta_link"
                                type="text"
                                class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                            />
                        </div>
                    </div>

                    <!-- Logo & Hero Image Upload -->
                    <div class="mt-6 grid gap-6 sm:grid-cols-2">
                        <div class="rounded-lg border border-border p-4">
                            <label class="text-xs font-semibold uppercase"
                                >Logo / Lambang Sekolah</label
                            >
                            <div
                                v-if="settings.logo_url && !form.remove_logo"
                                class="mt-3 flex items-center gap-3"
                            >
                                <img
                                    :src="settings.logo_url"
                                    alt="Logo"
                                    class="h-14 w-14 rounded border object-contain p-1"
                                />
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1 text-xs font-semibold text-[#E31721] hover:underline"
                                    @click="form.remove_logo = true"
                                >
                                    <Trash2 class="h-3.5 w-3.5" /> Hapus Logo
                                </button>
                            </div>
                            <label
                                class="mt-3 flex cursor-pointer items-center gap-2 rounded-lg border border-dashed border-input px-3 py-2 text-xs font-medium hover:bg-muted"
                            >
                                <ImagePlus class="h-4 w-4 text-[#E31721]" />
                                <span>{{
                                    form.logo
                                        ? form.logo.name
                                        : 'Pilih File Logo (PNG/JPG)'
                                }}</span>
                                <input
                                    type="file"
                                    accept="image/*"
                                    class="hidden"
                                    @change="
                                        handleFileChange(
                                            $event,
                                            'logo',
                                            'remove_logo',
                                        )
                                    "
                                />
                            </label>
                        </div>

                        <div class="rounded-lg border border-border p-4">
                            <div
                                class="flex flex-wrap items-start justify-between gap-3"
                            >
                                <div>
                                    <h3 class="text-xs font-semibold uppercase">
                                        Foto Latar Hero Beranda
                                    </h3>
                                    <p
                                        class="mt-1 text-xs text-muted-foreground"
                                    >
                                        Tambahkan satu atau beberapa foto untuk
                                        slider hero.
                                    </p>
                                </div>
                                <label
                                    class="inline-flex cursor-pointer items-center gap-2 rounded-lg border border-dashed border-input px-3 py-2 text-xs font-medium hover:bg-muted"
                                >
                                    <ImagePlus class="h-4 w-4 text-[#E31721]" />
                                    <span>Tambah Foto</span>
                                    <input
                                        type="file"
                                        accept="image/jpeg,image/png,image/webp"
                                        multiple
                                        class="hidden"
                                        @change="handleHeroImagesChange"
                                    />
                                </label>
                            </div>

                            <div
                                v-if="settings.hero_images.length"
                                class="mt-4 grid grid-cols-2 gap-3 lg:grid-cols-3"
                            >
                                <div
                                    v-for="image in settings.hero_images"
                                    :key="image.id"
                                    class="overflow-hidden rounded-lg border border-border"
                                    :class="{
                                        'opacity-50':
                                            form.remove_hero_images.includes(
                                                image.id,
                                            ),
                                    }"
                                >
                                    <img
                                        :src="image.image_url"
                                        alt="Foto latar hero"
                                        class="aspect-video w-full object-cover"
                                    />
                                    <button
                                        type="button"
                                        class="w-full px-3 py-2 text-xs font-semibold text-[#E31721] hover:bg-muted"
                                        @click="
                                            toggleHeroImageRemoval(image.id)
                                        "
                                    >
                                        {{
                                            form.remove_hero_images.includes(
                                                image.id,
                                            )
                                                ? 'Batalkan hapus'
                                                : 'Hapus foto'
                                        }}
                                    </button>
                                </div>
                            </div>

                            <div
                                v-if="form.hero_image_files.length"
                                class="mt-3 space-y-2"
                            >
                                <div
                                    v-for="(
                                        file, index
                                    ) in form.hero_image_files"
                                    :key="`${file.name}-${index}`"
                                    class="flex items-center justify-between gap-3 rounded-lg bg-muted px-3 py-2 text-xs"
                                >
                                    <span class="truncate">{{
                                        file.name
                                    }}</span>
                                    <button
                                        type="button"
                                        class="shrink-0 font-semibold text-[#E31721]"
                                        :aria-label="`Hapus ${file.name} dari daftar unggahan`"
                                        @click="removePendingHeroImage(index)"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </div>

                            <p
                                v-if="heroImageError"
                                class="mt-2 text-xs text-destructive"
                            >
                                {{ heroImageError }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 2: PROFIL & KEPALA SEKOLAH -->
            <div v-show="activeTab === 'profil'" class="space-y-6">
                <div class="rounded-xl border border-border bg-card p-6">
                    <h2 class="text-base font-bold">Sambutan Kepala Sekolah</h2>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="text-xs font-semibold uppercase"
                                >Nama Kepala Sekolah</label
                            >
                            <input
                                v-model="form.principal_name"
                                type="text"
                                class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                            />
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase"
                                >Jabatan</label
                            >
                            <input
                                v-model="form.principal_title"
                                type="text"
                                class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                            />
                        </div>
                        <div class="sm:col-span-2">
                            <label class="text-xs font-semibold uppercase"
                                >Isi Sambutan</label
                            >
                            <textarea
                                v-model="form.principal_message"
                                rows="4"
                                class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                            />
                        </div>
                        <div class="rounded-lg border border-border p-4">
                            <label class="text-xs font-semibold uppercase"
                                >Foto Kepala Sekolah</label
                            >
                            <div
                                v-if="
                                    settings.principal_photo_url &&
                                    !form.remove_principal_photo
                                "
                                class="mt-2 flex items-center gap-3"
                            >
                                <img
                                    :src="settings.principal_photo_url"
                                    alt="Kepala Sekolah"
                                    class="h-14 w-14 rounded object-cover"
                                />
                                <button
                                    type="button"
                                    class="text-xs font-semibold text-[#E31721]"
                                    @click="form.remove_principal_photo = true"
                                >
                                    Hapus
                                </button>
                            </div>
                            <label
                                class="mt-2 flex cursor-pointer items-center gap-2 rounded-lg border border-dashed border-input px-3 py-2 text-xs"
                            >
                                <ImagePlus class="h-4 w-4 text-[#E31721]" />
                                <span>{{
                                    form.principal_photo
                                        ? form.principal_photo.name
                                        : 'Upload Foto Kepala Sekolah'
                                }}</span>
                                <input
                                    type="file"
                                    accept="image/*"
                                    class="hidden"
                                    @change="
                                        handleFileChange(
                                            $event,
                                            'principal_photo',
                                            'remove_principal_photo',
                                        )
                                    "
                                />
                            </label>
                        </div>
                        <div class="rounded-lg border border-border p-4">
                            <label class="text-xs font-semibold uppercase"
                                >Foto Gedung / Profil Sekolah</label
                            >
                            <div
                                v-if="
                                    settings.profile_image_url &&
                                    !form.remove_profile_image
                                "
                                class="mt-2 flex items-center gap-3"
                            >
                                <img
                                    :src="settings.profile_image_url"
                                    alt="Profil"
                                    class="h-14 w-20 rounded object-cover"
                                />
                                <button
                                    type="button"
                                    class="text-xs font-semibold text-[#E31721]"
                                    @click="form.remove_profile_image = true"
                                >
                                    Hapus
                                </button>
                            </div>
                            <label
                                class="mt-2 flex cursor-pointer items-center gap-2 rounded-lg border border-dashed border-input px-3 py-2 text-xs"
                            >
                                <ImagePlus class="h-4 w-4 text-[#E31721]" />
                                <span>{{
                                    form.profile_image
                                        ? form.profile_image.name
                                        : 'Upload Foto Profil Sekolah'
                                }}</span>
                                <input
                                    type="file"
                                    accept="image/*"
                                    class="hidden"
                                    @change="
                                        handleFileChange(
                                            $event,
                                            'profile_image',
                                            'remove_profile_image',
                                        )
                                    "
                                />
                            </label>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-border bg-card p-6">
                    <h2 class="text-base font-bold">
                        Statistik, Sejarah, Visi & Misi
                    </h2>
                    <div class="mt-4 grid gap-4 sm:grid-cols-5">
                        <div>
                            <label class="text-xs font-semibold uppercase"
                                >NPSN</label
                            >
                            <input
                                v-model="form.npsn"
                                type="text"
                                class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                            />
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase"
                                >Akreditasi</label
                            >
                            <input
                                v-model="form.accreditation"
                                type="text"
                                class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                            />
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase"
                                >Jml Siswa</label
                            >
                            <input
                                v-model.number="form.student_count"
                                type="number"
                                min="0"
                                class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                            />
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase"
                                >Jml Guru</label
                            >
                            <input
                                v-model.number="form.teacher_count"
                                type="number"
                                min="0"
                                class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                            />
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase"
                                >Jml Rombel</label
                            >
                            <input
                                v-model.number="form.study_group_count"
                                type="number"
                                min="0"
                                class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                            />
                        </div>
                    </div>
                    <div class="mt-4 space-y-4">
                        <div>
                            <label class="text-xs font-semibold uppercase"
                                >Sejarah Sekolah</label
                            >
                            <textarea
                                v-model="form.history"
                                rows="4"
                                class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                            />
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase"
                                >Visi</label
                            >
                            <textarea
                                v-model="form.vision"
                                rows="2"
                                class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                            />
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase"
                                >Misi (Pisahkan tiap poin dengan baris
                                baru)</label
                            >
                            <textarea
                                v-model="form.mission"
                                rows="5"
                                class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                            />
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 3: KONTAK & PETA FOOTER -->
            <div v-show="activeTab === 'kontak'" class="space-y-6">
                <div class="rounded-xl border border-border bg-card p-6">
                    <h2 class="text-base font-bold">
                        Kontak, Media Sosial & Peta Lokasi Footer
                    </h2>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label class="text-xs font-semibold uppercase"
                                >Alamat Lengkap</label
                            >
                            <textarea
                                v-model="form.address"
                                rows="2"
                                class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                            />
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase"
                                >Telepon</label
                            >
                            <input
                                v-model="form.phone"
                                type="text"
                                class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                            />
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase"
                                >WhatsApp (format 628xxx)</label
                            >
                            <input
                                v-model="form.whatsapp"
                                type="text"
                                class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                            />
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase"
                                >Email Sekolah</label
                            >
                            <input
                                v-model="form.email"
                                type="email"
                                class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                            />
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase"
                                >Jam Operasional</label
                            >
                            <input
                                v-model="form.operating_hours"
                                type="text"
                                class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                            />
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase"
                                >URL Facebook</label
                            >
                            <input
                                v-model="form.facebook_url"
                                type="text"
                                class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                            />
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase"
                                >URL Instagram</label
                            >
                            <input
                                v-model="form.instagram_url"
                                type="text"
                                class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                            />
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase"
                                >URL YouTube</label
                            >
                            <input
                                v-model="form.youtube_url"
                                type="text"
                                class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                            />
                        </div>
                        <div class="sm:col-span-2">
                            <label class="text-xs font-semibold uppercase"
                                >Deskripsi Singkat Footer</label
                            >
                            <textarea
                                v-model="form.footer_description"
                                rows="2"
                                class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                            />
                        </div>
                        <div class="sm:col-span-2">
                            <label class="text-xs font-semibold uppercase"
                                >URL Embed Peta Lokasi (Google Maps /
                                OpenStreetMap Embed URL)</label
                            >
                            <input
                                v-model="form.map_embed_url"
                                type="text"
                                class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                            />
                            <div
                                v-if="form.map_embed_url"
                                class="mt-3 overflow-hidden rounded-lg border border-border"
                            >
                                <iframe
                                    :src="form.map_embed_url"
                                    class="h-56 w-full border-0"
                                    loading="lazy"
                                    title="Preview Peta Lokasi"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</template>
