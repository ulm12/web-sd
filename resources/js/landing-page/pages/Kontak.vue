<script setup lang="ts">
import { Head, useForm, usePage } from '@inertiajs/vue3';
import {
    CheckCircle2,
    Clock,
    Mail,
    MapPin,
    MessageCircle,
    Phone,
    Send,
} from '@lucide/vue';
import { computed } from 'vue';
import {
    buildWhatsappUrl,
    type SchoolSettingsData,
} from '@/landing-page/js/landing';
import LandingLayout from '@/landing-page/layouts/LandingLayout.vue';

const props = defineProps<{
    settings: SchoolSettingsData;
}>();

const page = usePage();
const flashSuccess = computed(
    () => (page.props.flash as { success?: string } | undefined)?.success,
);
const whatsappUrl = computed(() => buildWhatsappUrl(props.settings.whatsapp));

const form = useForm({
    name: '',
    email: '',
    phone: '',
    subject: '',
    message: '',
});

function submit() {
    form.post('/kontak', {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
        },
    });
}
</script>

<template>
    <Head :title="`Kontak Kami - ${settings.school_name}`" />

    <LandingLayout :settings="settings" :solid-header="true">
        <section class="lp-page-banner">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <p
                    class="text-xs font-bold tracking-[0.22em] text-[#E31721] uppercase"
                >
                    Hubungi Kami
                </p>
                <h1 class="mt-2 text-3xl font-bold sm:text-4xl">
                    Kontak {{ settings.school_name }}
                </h1>
                <p class="mt-3 max-w-2xl text-sm text-slate-300 sm:text-base">
                    Silakan hubungi kami untuk informasi PPDB, layanan
                    administrasi sekolah, maupun kritik dan saran.
                </p>
            </div>
        </section>

        <section class="lp-contact-section bg-slate-50 py-14 sm:py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="lp-contact-grid grid gap-8 lg:grid-cols-12">
                    <!-- Informasi Kontak -->
                    <div class="space-y-6 lg:col-span-5">
                        <div
                            class="lp-contact-info-card rounded-xl border border-slate-200 bg-white p-7 shadow-sm"
                        >
                            <h2 class="text-lg font-bold text-slate-900">
                                Informasi Kontak Resmi
                            </h2>
                            <ul class="mt-6 space-y-5 text-sm text-slate-600">
                                <li
                                    v-if="settings.address"
                                    class="flex items-start gap-3.5"
                                >
                                    <div
                                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#E31721]/10 text-[#E31721]"
                                    >
                                        <MapPin class="h-5 w-5" />
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-900">
                                            Alamat Sekolah
                                        </p>
                                        <p class="mt-0.5 leading-relaxed">
                                            {{ settings.address }}
                                        </p>
                                    </div>
                                </li>
                                <li
                                    v-if="settings.phone"
                                    class="flex items-start gap-3.5"
                                >
                                    <div
                                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#E31721]/10 text-[#E31721]"
                                    >
                                        <Phone class="h-5 w-5" />
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-900">
                                            Telepon
                                        </p>
                                        <p class="mt-0.5">
                                            {{ settings.phone }}
                                        </p>
                                    </div>
                                </li>
                                <li
                                    v-if="settings.email"
                                    class="flex items-start gap-3.5"
                                >
                                    <div
                                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#E31721]/10 text-[#E31721]"
                                    >
                                        <Mail class="h-5 w-5" />
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-900">
                                            Email
                                        </p>
                                        <p class="mt-0.5 break-all">
                                            {{ settings.email }}
                                        </p>
                                    </div>
                                </li>
                                <li
                                    v-if="settings.operating_hours"
                                    class="flex items-start gap-3.5"
                                >
                                    <div
                                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#E31721]/10 text-[#E31721]"
                                    >
                                        <Clock class="h-5 w-5" />
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-900">
                                            Jam Layanan
                                        </p>
                                        <p class="mt-0.5">
                                            {{ settings.operating_hours }}
                                        </p>
                                    </div>
                                </li>
                            </ul>

                            <a
                                v-if="whatsappUrl"
                                :href="whatsappUrl"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="lp-btn-primary mt-7 w-full"
                            >
                                <MessageCircle class="h-4 w-4" />
                                <span>Chat via WhatsApp</span>
                            </a>
                        </div>
                    </div>

                    <!-- Form Kirim Pesan -->
                    <div class="lg:col-span-7">
                        <div
                            class="lp-contact-form-card rounded-xl border border-slate-200 bg-white p-7 shadow-sm sm:p-9"
                        >
                            <h2 class="text-lg font-bold text-slate-900">
                                Kirim Pesan Langsung
                            </h2>
                            <p class="mt-1 text-sm text-slate-500">
                                Pesan Anda akan langsung tersimpan dan
                                diteruskan ke admin sekolah.
                            </p>

                            <div
                                v-if="flashSuccess"
                                class="mt-5 flex items-center gap-2.5 rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800"
                            >
                                <CheckCircle2 class="h-5 w-5 shrink-0" />
                                <span>{{ flashSuccess }}</span>
                            </div>

                            <form
                                class="mt-6 space-y-5"
                                @submit.prevent="submit"
                            >
                                <div class="grid gap-5 sm:grid-cols-2">
                                    <div>
                                        <label
                                            class="block text-xs font-bold tracking-wider text-slate-700 uppercase"
                                        >
                                            Nama Lengkap *
                                        </label>
                                        <input
                                            v-model="form.name"
                                            type="text"
                                            required
                                            placeholder="Masukkan nama Anda"
                                            class="mt-1.5 w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm text-slate-900 focus:border-[#E31721] focus:ring-2 focus:ring-[#E31721]/20 focus:outline-none"
                                        />
                                        <p
                                            v-if="form.errors.name"
                                            class="mt-1 text-xs text-[#E31721]"
                                        >
                                            {{ form.errors.name }}
                                        </p>
                                    </div>
                                    <div>
                                        <label
                                            class="block text-xs font-bold tracking-wider text-slate-700 uppercase"
                                        >
                                            No. Telepon / WhatsApp
                                        </label>
                                        <input
                                            v-model="form.phone"
                                            type="text"
                                            placeholder="08xxxxxxxxxx"
                                            class="mt-1.5 w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm text-slate-900 focus:border-[#E31721] focus:ring-2 focus:ring-[#E31721]/20 focus:outline-none"
                                        />
                                    </div>
                                </div>

                                <div class="grid gap-5 sm:grid-cols-2">
                                    <div>
                                        <label
                                            class="block text-xs font-bold tracking-wider text-slate-700 uppercase"
                                        >
                                            Email
                                        </label>
                                        <input
                                            v-model="form.email"
                                            type="email"
                                            placeholder="nama@email.com"
                                            class="mt-1.5 w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm text-slate-900 focus:border-[#E31721] focus:ring-2 focus:ring-[#E31721]/20 focus:outline-none"
                                        />
                                    </div>
                                    <div>
                                        <label
                                            class="block text-xs font-bold tracking-wider text-slate-700 uppercase"
                                        >
                                            Subjek Pesan *
                                        </label>
                                        <input
                                            v-model="form.subject"
                                            type="text"
                                            required
                                            placeholder="Contoh: Informasi PPDB"
                                            class="mt-1.5 w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm text-slate-900 focus:border-[#E31721] focus:ring-2 focus:ring-[#E31721]/20 focus:outline-none"
                                        />
                                        <p
                                            v-if="form.errors.subject"
                                            class="mt-1 text-xs text-[#E31721]"
                                        >
                                            {{ form.errors.subject }}
                                        </p>
                                    </div>
                                </div>

                                <div>
                                    <label
                                        class="block text-xs font-bold tracking-wider text-slate-700 uppercase"
                                    >
                                        Isi Pesan *
                                    </label>
                                    <textarea
                                        v-model="form.message"
                                        rows="5"
                                        required
                                        placeholder="Tuliskan pertanyaan atau pesan Anda di sini..."
                                        class="mt-1.5 w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm text-slate-900 focus:border-[#E31721] focus:ring-2 focus:ring-[#E31721]/20 focus:outline-none"
                                    />
                                    <p
                                        v-if="form.errors.message"
                                        class="mt-1 text-xs text-[#E31721]"
                                    >
                                        {{ form.errors.message }}
                                    </p>
                                </div>

                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="lp-btn-primary cursor-pointer disabled:opacity-60"
                                >
                                    <Send class="h-4 w-4" />
                                    <span>{{
                                        form.processing
                                            ? 'Mengirim...'
                                            : 'Kirim Pesan'
                                    }}</span>
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Peta lokasi sekolah -->
                    <section class="lp-contact-map-card lg:col-span-12">
                        <div class="lp-contact-map-heading">
                            <div>
                                <p>LOKASI SEKOLAH</p>
                                <h2>Temukan kami di Jangga Baru</h2>
                            </div>
                            <span class="lp-contact-map-pin" aria-hidden="true">
                                <MapPin class="h-5 w-5" />
                            </span>
                        </div>
                        <div class="lp-contact-map-layout">
                            <div class="lp-contact-map-frame">
                                <iframe
                                    v-if="settings.map_embed_url"
                                    :src="settings.map_embed_url"
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"
                                    :title="`Peta lokasi ${settings.school_name}`"
                                    allowfullscreen
                                />
                                <div v-else class="lp-contact-map-empty">
                                    <MapPin class="h-7 w-7" />
                                    <p>
                                        Peta lokasi belum diatur oleh admin
                                        sekolah.
                                    </p>
                                </div>
                            </div>
                            <aside class="lp-contact-map-details">
                                <span class="lp-contact-map-label"
                                    >ALAMAT KAMI</span
                                >
                                <p>
                                    {{
                                        settings.address ||
                                        'Jangga Baru, Kabupaten Batang Hari, Jambi'
                                    }}
                                </p>
                                <div
                                    v-if="settings.operating_hours"
                                    class="lp-contact-map-hours"
                                >
                                    <Clock class="h-4 w-4 shrink-0" />
                                    <span>{{ settings.operating_hours }}</span>
                                </div>
                                <a
                                    v-if="settings.phone"
                                    :href="`tel:${settings.phone}`"
                                    class="lp-contact-map-phone"
                                >
                                    <Phone class="h-4 w-4" />
                                    {{ settings.phone }}
                                </a>
                            </aside>
                        </div>
                    </section>
                </div>
            </div>
        </section>
    </LandingLayout>
</template>
