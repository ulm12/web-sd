<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';

defineOptions({
    layout: {
        title: 'Persetujuan Akun',
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Persetujuan Akun', href: '/dashboard/persetujuan-akun' },
        ],
    },
});

defineProps<{
    users: Array<{
        id: number;
        name: string;
        email: string;
        created_at: string;
    }>;
}>();
</script>

<template>
    <Head title="Persetujuan Akun" />
    <div class="flex h-full flex-1 flex-col gap-5 p-4 md:p-6">
        <div>
            <h1 class="text-2xl font-bold">Persetujuan Pendaftaran</h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Setelah disetujui, akun pendaftar akan ditandai terverifikasi.
            </p>
        </div>

        <div class="overflow-hidden rounded-xl border border-border bg-card">
            <div
                v-for="user in users"
                :key="user.id"
                class="flex flex-col justify-between gap-4 border-b border-border p-5 last:border-b-0 sm:flex-row sm:items-center"
            >
                <div>
                    <p class="font-semibold">{{ user.name }}</p>
                    <p class="text-sm text-muted-foreground">
                        {{ user.email }}
                    </p>
                    <p class="mt-1 text-xs text-muted-foreground">
                        Mendaftar
                        {{
                            new Date(user.created_at).toLocaleDateString(
                                'id-ID',
                            )
                        }}
                    </p>
                </div>
                <Form
                    :action="`/dashboard/persetujuan-akun/${user.id}/approve`"
                    method="patch"
                    v-slot="{ processing }"
                >
                    <Button type="submit" :disabled="processing">
                        Setujui akun
                    </Button>
                </Form>
            </div>
            <p
                v-if="users.length === 0"
                class="p-8 text-center text-sm text-muted-foreground"
            >
                Tidak ada pendaftaran yang menunggu persetujuan.
            </p>
        </div>
    </div>
</template>
