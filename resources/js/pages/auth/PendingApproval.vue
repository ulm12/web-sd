<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { logout } from '@/routes';
import { Button } from '@/components/ui/button';

defineOptions({
    layout: {
        title: 'Menunggu Persetujuan',
        description: 'Pendaftaran Anda sedang diperiksa oleh admin.',
    },
});
</script>

<template>
    <Head title="Menunggu Persetujuan" />
    <div class="space-y-5 text-center">
        <p class="text-sm leading-6 text-muted-foreground">
            Pendaftaranmu berhasil dan sedang menunggu persetujuan admin. Kamu
            dapat menggunakan akun setelah disetujui.
        </p>
        <Link :href="logout()" method="post" as="button">
            <Button variant="outline">Keluar</Button>
        </Link>
    </div>
</template>
