<script setup lang="ts">
import Prestasi from '@/landing-page/pages/Prestasi.vue';
import type {
    AchievementItem,
    SchoolSettingsData,
} from '@/landing-page/js/landing';

defineProps<{
    settings: SchoolSettingsData;
    achievements: AchievementItem[];
}>();
</script>

<template>
    <Prestasi :settings="settings" :achievements="achievements" />
</template>
