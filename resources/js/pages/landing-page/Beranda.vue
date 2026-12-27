<script setup lang="ts">
import Beranda from '@/landing-page/pages/Beranda.vue';
import type {
    AchievementItem,
    FacilityItem,
    NewsItem,
    SchoolSettingsData,
} from '@/landing-page/js/landing';

defineProps<{
    settings: SchoolSettingsData;
    achievements: AchievementItem[];
    facilities: FacilityItem[];
    latestNews: NewsItem[];
}>();
</script>

<template>
    <Beranda
        :settings="settings"
        :achievements="achievements"
        :facilities="facilities"
        :latest-news="latestNews"
    />
</template>
