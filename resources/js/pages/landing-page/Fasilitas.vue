<script setup lang="ts">
import Fasilitas from '@/landing-page/pages/Fasilitas.vue';
import type {
    FacilityItem,
    SchoolSettingsData,
} from '@/landing-page/js/landing';

defineProps<{
    settings: SchoolSettingsData;
    facilities: FacilityItem[];
}>();
</script>

<template>
    <Fasilitas :settings="settings" :facilities="facilities" />
</template>
