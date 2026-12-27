<script setup lang="ts">
defineProps<{
    kicker: string;
    title: string;
    subtitle?: string;
    align?: 'left' | 'center';
}>();
</script>

<template>
    <div :class="align === 'center' ? 'mx-auto max-w-2xl text-center' : ''">
        <span class="lp-section-kicker">
            <span class="inline-block h-0.5 w-6 bg-[#E31721]" />
            {{ kicker }}
        </span>
        <h2
            class="mt-2.5 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl"
        >
            {{ title }}
        </h2>
        <p
            v-if="subtitle"
            class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base"
        >
            {{ subtitle }}
        </p>
    </div>
</template>
