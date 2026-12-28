<script setup lang="ts">
import { Head, router, usePage } from '@inertiajs/vue3';
import { Check, CheckCircle2, Mail, Trash2 } from '@lucide/vue';
import { computed } from 'vue';
import { formatIndonesianDate } from '@/landing-page/js/landing';
import { dashboard } from '@/routes';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Pesan Masuk', href: '/dashboard/pesan' },
        ],
    },
});

defineProps<{
    messages: Array<{
        id: number;
        name: string;
        email: string | null;
        phone: string | null;
        subject: string;
        message: string;
        is_read: boolean;
        created_at: string;
    }>;
}>();

const page = usePage();
const flashSuccess = computed(
    () => (page.props.flash as { success?: string } | undefined)?.success,
);

function toggleRead(id: number) {
    router.patch(`/dashboard/pesan/${id}/read`, {}, { preserveScroll: true });
}

function removeMessage(id: number) {
    if (confirm('Hapus pesan ini?')) {
        router.delete(`/dashboard/pesan/${id}`, { preserveScroll: true });
    }
}
</script>

<template>
    <Head title="Pesan Masuk" />

    <div class="mx-auto flex w-full max-w-5xl flex-1 flex-col gap-6 p-4 md:p-6">
        <div>
            <h1 class="text-2xl font-bold">Pesan Masuk dari Kontak Kami</h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Daftar pesan yang dikirim pengunjung melalui halaman Kontak
                Kami.
            </p>
        </div>

        <div
            v-if="flashSuccess"
            class="flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800"
        >
            <CheckCircle2 class="h-5 w-5 shrink-0" />
            <span>{{ flashSuccess }}</span>
        </div>

        <div class="space-y-4">
            <div
                v-for="msg in messages"
                :key="msg.id"
                :class="[
                    'rounded-xl border bg-card p-5',
                    msg.is_read ? 'border-border' : 'border-[#E31721]/60',
                ]"
            >
                <div
                    class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start"
                >
                    <div>
                        <div class="flex items-center gap-2">
                            <span
                                v-if="!msg.is_read"
                                class="rounded-full bg-[#E31721] px-2 py-0.5 text-[10px] font-bold text-white uppercase"
                            >
                                Baru
                            </span>
                            <h2 class="text-base font-bold">
                                {{ msg.subject }}
                            </h2>
                        </div>
                        <p class="mt-1 text-xs text-muted-foreground">
                            Dari:
                            <strong class="text-foreground">{{
                                msg.name
                            }}</strong>
                            <span v-if="msg.email">
                                &bull; {{ msg.email }}</span
                            >
                            <span v-if="msg.phone">
                                &bull; {{ msg.phone }}</span
                            >
                            &bull; {{ formatIndonesianDate(msg.created_at) }}
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            class="inline-flex cursor-pointer items-center gap-1 rounded border border-border px-2.5 py-1 text-xs font-semibold hover:bg-muted"
                            @click="toggleRead(msg.id)"
                        >
                            <Check class="h-3.5 w-3.5" />
                            {{
                                msg.is_read
                                    ? 'Tandai Belum Dibaca'
                                    : 'Tandai Dibaca'
                            }}
                        </button>
                        <button
                            type="button"
                            class="inline-flex cursor-pointer items-center gap-1 rounded border border-[#E31721]/30 px-2.5 py-1 text-xs font-semibold text-[#E31721] hover:bg-[#E31721]/10"
                            @click="removeMessage(msg.id)"
                        >
                            <Trash2 class="h-3.5 w-3.5" /> Hapus
                        </button>
                    </div>
                </div>
                <p
                    class="mt-3 text-sm leading-relaxed whitespace-pre-line text-foreground/90"
                >
                    {{ msg.message }}
                </p>
            </div>

            <div
                v-if="messages.length === 0"
                class="flex flex-col items-center justify-center rounded-xl border border-dashed border-border bg-card p-12 text-center text-sm text-muted-foreground"
            >
                <Mail class="mb-2 h-8 w-8 text-muted-foreground/60" />
                Belum ada pesan masuk.
            </div>
        </div>
    </div>
</template>
