<script setup lang="ts">
import Berita from '@/landing-page/pages/Berita.vue';
import type { NewsItem, SchoolSettingsData } from '@/landing-page/js/landing';

defineProps<{
    settings: SchoolSettingsData;
    news: NewsItem[];
}>();
</script>

<template>
    <Berita :settings="settings" :news="news" />
</template>
