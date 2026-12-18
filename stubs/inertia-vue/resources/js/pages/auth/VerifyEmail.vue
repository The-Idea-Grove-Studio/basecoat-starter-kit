<script setup>
import { Head, router } from '@inertiajs/vue3';

const props = defineProps({
    status: { type: String, default: null },
});

function resend() {
    router.post('/email/verification-notification', {}, { preserveScroll: true });
}

function logout() {
    router.post('/logout');
}
</script>

<template>
    <Head title="Verify email" />

    <header>
        <h2>Verify your email address</h2>
        <p>Before getting started, please verify your email address by clicking the link we just emailed to you.</p>
    </header>

    <section class="space-y-4">
        <div v-if="props.status === 'verification-link-sent'" class="alert" role="status">
            <section>A new verification link has been sent to your email address.</section>
        </div>

        <button type="button" class="btn w-full" @click="resend">Resend verification email</button>
    </section>

    <footer>
        <button type="button" class="btn w-full" data-variant="outline" @click="logout">Log out</button>
    </footer>
</template>
