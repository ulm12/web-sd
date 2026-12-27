<script setup lang="ts">
import Kontak from '@/landing-page/pages/Kontak.vue';
import type { SchoolSettingsData } from '@/landing-page/js/landing';

defineProps<{
    settings: SchoolSettingsData;
}>();
</script>

<template>
    <Kontak :settings="settings" />
</template>
