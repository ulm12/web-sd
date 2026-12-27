<script setup lang="ts">
import BeritaDetail from '@/landing-page/pages/BeritaDetail.vue';
import type { NewsItem, SchoolSettingsData } from '@/landing-page/js/landing';

defineProps<{
    settings: SchoolSettingsData;
    article: NewsItem;
    relatedNews: NewsItem[];
}>();
</script>

<template>
    <BeritaDetail
        :settings="settings"
        :article="article"
        :related-news="relatedNews"
    />
</template>
