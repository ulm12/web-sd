<script setup lang="ts">
import Profil from '@/landing-page/pages/Profil.vue';
import type { SchoolSettingsData } from '@/landing-page/js/landing';

defineProps<{
    settings: SchoolSettingsData;
}>();
</script>

<template>
    <Profil :settings="settings" />
</template>
