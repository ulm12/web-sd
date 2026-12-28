<script setup lang="ts">
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import { Award, CheckCircle2, Pencil, Plus, Trash2, X } from '@lucide/vue';
import { computed, ref } from 'vue';
import type { AchievementItem } from '@/landing-page/js/landing';
import { dashboard } from '@/routes';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Kelola Prestasi', href: '/dashboard/prestasi' },
        ],
    },
});

defineProps<{
    achievements: AchievementItem[];
}>();

const page = usePage();
const flashSuccess = computed(
    () => (page.props.flash as { success?: string } | undefined)?.success,
);

const isModalOpen = ref(false);
const editingId = ref<number | null>(null);

const form = useForm({
    title: '',
    category: 'Akademik',
    level: 'Kabupaten',
    year: String(new Date().getFullYear()),
    student_name: '',
    description: '',
    is_featured: true,
    sort_order: 0,
    image: null as File | null,
    remove_image: false,
});

function openCreate() {
    editingId.value = null;
    form.reset();
    form.category = 'Akademik';
    form.level = 'Kabupaten';
    form.year = String(new Date().getFullYear());
    form.is_featured = true;
    isModalOpen.value = true;
}

function openEdit(item: AchievementItem) {
    editingId.value = item.id;
    form.title = item.title;
    form.category = item.category;
    form.level = item.level;
    form.year = item.year;
    form.student_name = item.student_name ?? '';
    form.description = item.description ?? '';
    form.is_featured = item.is_featured;
    form.sort_order = item.sort_order;
    form.image = null;
    form.remove_image = false;
    isModalOpen.value = true;
}

function submit() {
    const url = editingId.value
        ? `/dashboard/prestasi/${editingId.value}`
        : '/dashboard/prestasi';

    form.post(url, {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            isModalOpen.value = false;
        },
    });
}

function removeItem(id: number) {
    if (confirm('Hapus data prestasi ini?')) {
        router.delete(`/dashboard/prestasi/${id}`, { preserveScroll: true });
    }
}
</script>

<template>
    <Head title="Kelola Prestasi" />

    <div class="mx-auto flex w-full max-w-6xl flex-1 flex-col gap-6 p-4 md:p-6">
        <div
            class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
        >
            <div>
                <h1 class="text-2xl font-bold">Kelola Prestasi Sekolah</h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Tambah, ubah, dan hapus data prestasi siswa SDN 138/1 Jangga
                    Baru.
                </p>
            </div>
            <button
                type="button"
                class="inline-flex cursor-pointer items-center gap-2 rounded-lg bg-[#E31721] px-4 py-2.5 text-xs font-bold tracking-wider text-white uppercase transition hover:bg-[#b81018]"
                @click="openCreate"
            >
                <Plus class="h-4 w-4" />
                Tambah Prestasi
            </button>
        </div>

        <div
            v-if="flashSuccess"
            class="flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800"
        >
            <CheckCircle2 class="h-5 w-5 shrink-0" />
            <span>{{ flashSuccess }}</span>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div
                v-for="item in achievements"
                :key="item.id"
                class="flex flex-col overflow-hidden rounded-xl border border-border bg-card"
            >
                <div class="relative aspect-[16/9] bg-muted">
                    <img
                        v-if="item.image_url"
                        :src="item.image_url"
                        :alt="item.title"
                        class="h-full w-full object-cover"
                    />
                    <div
                        v-else
                        class="flex h-full w-full items-center justify-center bg-slate-900 text-white"
                    >
                        <Award class="h-10 w-10 text-[#E31721]" />
                    </div>
                    <span
                        v-if="item.is_featured"
                        class="absolute top-2 right-2 rounded bg-[#E31721] px-2 py-0.5 text-[10px] font-bold text-white uppercase"
                    >
                        Unggulan
                    </span>
                </div>
                <div class="flex flex-1 flex-col p-4">
                    <div
                        class="flex items-center justify-between text-xs text-muted-foreground"
                    >
                        <span class="font-bold text-[#E31721]"
                            >{{ item.category }} &bull; {{ item.level }}</span
                        >
                        <span>{{ item.year }}</span>
                    </div>
                    <h2 class="mt-2 line-clamp-2 text-base font-bold">
                        {{ item.title }}
                    </h2>
                    <p
                        v-if="item.student_name"
                        class="mt-1 text-xs font-medium text-muted-foreground"
                    >
                        {{ item.student_name }}
                    </p>
                    <div
                        class="mt-auto flex items-center justify-end gap-2 border-t border-border pt-3"
                    >
                        <button
                            type="button"
                            class="inline-flex cursor-pointer items-center gap-1 rounded border border-border px-2.5 py-1 text-xs font-semibold hover:bg-muted"
                            @click="openEdit(item)"
                        >
                            <Pencil class="h-3.5 w-3.5" /> Edit
                        </button>
                        <button
                            type="button"
                            class="inline-flex cursor-pointer items-center gap-1 rounded border border-[#E31721]/30 px-2.5 py-1 text-xs font-semibold text-[#E31721] hover:bg-[#E31721]/10"
                            @click="removeItem(item.id)"
                        >
                            <Trash2 class="h-3.5 w-3.5" /> Hapus
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Form -->
        <div
            v-if="isModalOpen"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4"
        >
            <div
                class="max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-xl border border-border bg-card p-6 shadow-xl"
            >
                <div
                    class="flex items-center justify-between border-b border-border pb-3"
                >
                    <h2 class="text-lg font-bold">
                        {{
                            editingId ? 'Edit Prestasi' : 'Tambah Prestasi Baru'
                        }}
                    </h2>
                    <button
                        type="button"
                        class="cursor-pointer p-1"
                        @click="isModalOpen = false"
                    >
                        <X class="h-5 w-5" />
                    </button>
                </div>

                <form class="mt-4 space-y-4" @submit.prevent="submit">
                    <div>
                        <label class="text-xs font-semibold uppercase"
                            >Judul Prestasi *</label
                        >
                        <input
                            v-model="form.title"
                            type="text"
                            required
                            class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                        />
                    </div>
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label class="text-xs font-semibold uppercase"
                                >Kategori</label
                            >
                            <select
                                v-model="form.category"
                                class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                            >
                                <option>Akademik</option>
                                <option>Olahraga</option>
                                <option>Seni</option>
                                <option>Keagamaan</option>
                                <option>Non-Akademik</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase"
                                >Tingkat</label
                            >
                            <select
                                v-model="form.level"
                                class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                            >
                                <option>Kecamatan</option>
                                <option>Kabupaten</option>
                                <option>Provinsi</option>
                                <option>Nasional</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase"
                                >Tahun *</label
                            >
                            <input
                                v-model="form.year"
                                type="text"
                                required
                                class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                            />
                        </div>
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase"
                            >Nama Siswa / Tim Peraih</label
                        >
                        <input
                            v-model="form.student_name"
                            type="text"
                            class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                        />
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase"
                            >Deskripsi</label
                        >
                        <textarea
                            v-model="form.description"
                            rows="3"
                            class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                        />
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="text-xs font-semibold uppercase"
                                >Foto Prestasi</label
                            >
                            <input
                                type="file"
                                accept="image/*"
                                class="mt-1 w-full text-xs"
                                @change="
                                    form.image =
                                        ($event.target as HTMLInputElement)
                                            .files?.[0] ?? null
                                "
                            />
                        </div>
                        <div class="flex items-center gap-2 pt-4">
                            <input
                                id="ach_feat"
                                v-model="form.is_featured"
                                type="checkbox"
                                class="h-4 w-4 accent-[#E31721]"
                            />
                            <label for="ach_feat" class="text-sm font-medium"
                                >Tampilkan di Beranda</label
                            >
                        </div>
                    </div>
                    <div
                        class="flex justify-end gap-2 border-t border-border pt-4"
                    >
                        <button
                            type="button"
                            class="cursor-pointer rounded-lg border border-border px-4 py-2 text-xs font-semibold"
                            @click="isModalOpen = false"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="cursor-pointer rounded-lg bg-[#E31721] px-5 py-2 text-xs font-bold text-white uppercase"
                        >
                            {{ form.processing ? 'Menyimpan...' : 'Simpan' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
