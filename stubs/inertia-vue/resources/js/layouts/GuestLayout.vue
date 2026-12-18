<script setup>
import ThemeSwitcher from '../components/ThemeSwitcher.vue';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';
</script>

<template>
    <div class="flex min-h-screen flex-col items-center justify-center gap-6 p-6">
        <div class="flex w-full max-w-md items-center justify-between">
            <a href="/" class="text-lg font-semibold">{{ appName }}</a>
            <ThemeSwitcher />
        </div>

        <div class="card w-full max-w-md">
            <slot />
        </div>
    </div>
</template>
