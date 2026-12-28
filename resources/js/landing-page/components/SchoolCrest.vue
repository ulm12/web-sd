<script setup lang="ts">
defineProps<{
    logoUrl: string | null;
    schoolName: string;
    size?: 'sm' | 'md' | 'lg';
}>();
</script>

<template>
    <div class="inline-flex items-center justify-center">
        <img
            v-if="logoUrl"
            :src="logoUrl"
            :alt="schoolName"
            :class="[
                'object-contain drop-shadow-md',
                size === 'lg'
                    ? 'h-16 w-16'
                    : size === 'sm'
                      ? 'h-9 w-9'
                      : 'h-12 w-12',
            ]"
        />
        <div
            v-else
            :class="[
                'school-crest-fallback flex items-center justify-center text-white',
                size === 'lg'
                    ? 'h-16 w-16'
                    : size === 'sm'
                      ? 'h-9 w-9'
                      : 'h-12 w-12',
            ]"
        >
            <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 72 72"
                fill="none"
                stroke="currentColor"
                stroke-linecap="round"
                stroke-linejoin="round"
                :class="
                    size === 'sm'
                        ? 'h-9 w-9'
                        : size === 'lg'
                          ? 'h-16 w-16'
                          : 'h-12 w-12'
                "
                role="img"
                :aria-label="schoolName"
            >
                <path
                    d="M36 5 53 11v19c0 15-7.8 25.3-17 32C26.8 55.3 19 45 19 30V11L36 5Z"
                    stroke-width="1.55"
                />
                <path
                    d="M14 23c-5 4-7 10-6 16 1 5 4 9 8 12M13 30c-2 4-2 8 0 11M58 23c5 4 7 10 6 16-1 5-4 9-8 12M59 30c2 4 2 8 0 11"
                    stroke-width="1.4"
                />
                <path
                    d="m12 27 5 1-1-5m42 4-5 1 1-5M15 40l5-1-3-4m43 5-5-1 3-4M20 50l4-3-4-2m32 5-4-3 4-2"
                    stroke-width="1.25"
                />
                <path
                    d="M25 23h22v17H25zM36 23v17M25 28h22M29 19h14M36 17v6"
                    stroke-width="1.45"
                />
                <path
                    d="M28 46h16M31 46v5m10-5v5M25 54h22M31 59h10"
                    stroke-width="1.4"
                />
            </svg>
        </div>
    </div>
</template>
