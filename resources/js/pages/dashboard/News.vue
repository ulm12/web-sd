<script setup lang="ts">
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import { CheckCircle2, Newspaper, Pencil, Plus, Trash2, X } from '@lucide/vue';
import { computed, ref } from 'vue';
import { formatIndonesianDate, type NewsItem } from '@/landing-page/js/landing';
import { dashboard } from '@/routes';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Kelola Berita', href: '/dashboard/berita' },
        ],
    },
});

defineProps<{
    news: NewsItem[];
}>();

const page = usePage();
const flashSuccess = computed(
    () => (page.props.flash as { success?: string } | undefined)?.success,
);

const isModalOpen = ref(false);
const editingId = ref<number | null>(null);

const form = useForm({
    title: '',
    category: 'Berita',
    excerpt: '',
    content: '',
    author_name: 'Admin Sekolah',
    published_at: '',
    is_published: true,
    image: null as File | null,
    remove_image: false,
});

function openCreate() {
    editingId.value = null;
    form.reset();
    form.category = 'Berita';
    form.author_name = 'Admin Sekolah';
    form.published_at = new Date().toISOString().slice(0, 10);
    form.is_published = true;
    isModalOpen.value = true;
}

function openEdit(item: NewsItem) {
    editingId.value = item.id;
    form.title = item.title;
    form.category = item.category;
    form.excerpt = item.excerpt ?? '';
    form.content = item.content;
    form.author_name = item.author_name;
    form.published_at = item.published_at ? item.published_at.slice(0, 10) : '';
    form.is_published = item.is_published;
    form.image = null;
    form.remove_image = false;
    isModalOpen.value = true;
}

function submit() {
    const url = editingId.value
        ? `/dashboard/berita/${editingId.value}`
        : '/dashboard/berita';

    form.post(url, {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            isModalOpen.value = false;
        },
    });
}

function removeItem(id: number) {
    if (confirm('Hapus berita ini?')) {
        router.delete(`/dashboard/berita/${id}`, { preserveScroll: true });
    }
}
</script>

<template>
    <Head title="Kelola Berita" />

    <div class="mx-auto flex w-full max-w-6xl flex-1 flex-col gap-6 p-4 md:p-6">
        <div
            class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
        >
            <div>
                <h1 class="text-2xl font-bold">Kelola Berita & Pengumuman</h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Terbitkan dan kelola artikel berita untuk halaman landing
                    page.
                </p>
            </div>
            <button
                type="button"
                class="inline-flex cursor-pointer items-center gap-2 rounded-lg bg-[#E31721] px-4 py-2.5 text-xs font-bold tracking-wider text-white uppercase transition hover:bg-[#b81018]"
                @click="openCreate"
            >
                <Plus class="h-4 w-4" />
                Tambah Berita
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
                v-for="item in news"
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
                        <Newspaper class="h-10 w-10 text-[#E31721]" />
                    </div>
                    <span
                        :class="[
                            'absolute top-2 right-2 rounded px-2 py-0.5 text-[10px] font-bold text-white uppercase',
                            item.is_published
                                ? 'bg-emerald-600'
                                : 'bg-slate-600',
                        ]"
                    >
                        {{ item.is_published ? 'Terbit' : 'Draft' }}
                    </span>
                </div>
                <div class="flex flex-1 flex-col p-4">
                    <div
                        class="flex items-center justify-between text-xs text-muted-foreground"
                    >
                        <span class="font-bold text-[#E31721]">{{
                            item.category
                        }}</span>
                        <span>{{
                            formatIndonesianDate(item.published_at)
                        }}</span>
                    </div>
                    <h2 class="mt-2 line-clamp-2 text-base font-bold">
                        {{ item.title }}
                    </h2>
                    <p class="mt-1 line-clamp-2 text-xs text-muted-foreground">
                        {{ item.excerpt }}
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

        <div
            v-if="isModalOpen"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4"
        >
            <div
                class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-xl border border-border bg-card p-6 shadow-xl"
            >
                <div
                    class="flex items-center justify-between border-b border-border pb-3"
                >
                    <h2 class="text-lg font-bold">
                        {{ editingId ? 'Edit Berita' : 'Tambah Berita Baru' }}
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
                            >Judul Berita *</label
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
                                <option>Berita</option>
                                <option>Pengumuman</option>
                                <option>Kegiatan</option>
                                <option>Prestasi</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase"
                                >Penulis *</label
                            >
                            <input
                                v-model="form.author_name"
                                type="text"
                                required
                                class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                            />
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase"
                                >Tanggal Terbit</label
                            >
                            <input
                                v-model="form.published_at"
                                type="date"
                                class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                            />
                        </div>
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase"
                            >Ringkasan Singkat</label
                        >
                        <textarea
                            v-model="form.excerpt"
                            rows="2"
                            class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                        />
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase"
                            >Isi Berita *</label
                        >
                        <textarea
                            v-model="form.content"
                            rows="6"
                            required
                            class="mt-1 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
                        />
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="text-xs font-semibold uppercase"
                                >Gambar Sampul Berita</label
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
                                id="news_pub"
                                v-model="form.is_published"
                                type="checkbox"
                                class="h-4 w-4 accent-[#E31721]"
                            />
                            <label for="news_pub" class="text-sm font-medium"
                                >Publikasikan di Website</label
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
