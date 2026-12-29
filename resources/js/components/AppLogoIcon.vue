<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

defineOptions({
    inheritAttrs: false,
});

type Props = {
    className?: HTMLAttributes['class'];
};

defineProps<Props>();
</script>

<template>
    <img
        src="/logo-sekolah.png"
        alt="Logo SD Negeri 138/1 Jangga Baru"
        :class="className"
        v-bind="$attrs"
    />
</template>
