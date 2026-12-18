<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    status: { type: String, default: null },
});

const form = useForm({
    email: '',
});

function submit() {
    form.post('/forgot-password');
}
</script>

<template>
    <Head title="Forgot password" />

    <header>
        <h2>Forgot your password?</h2>
        <p>Enter your email address and we will send you a password reset link.</p>
    </header>

    <section>
        <div v-if="props.status" class="alert" role="status">
            <section>{{ props.status }}</section>
        </div>

        <form @submit.prevent="submit" class="grid gap-4">
            <div v-if="form.errors.email" role="group" class="field" data-invalid>
                <label for="email">Email</label>
                <input id="email" type="email" v-model="form.email" autocomplete="email" autofocus aria-invalid="true" aria-describedby="email-error">
                <p id="email-error" role="alert">{{ form.errors.email }}</p>
            </div>
            <div v-else role="group" class="field">
                <label for="email">Email</label>
                <input id="email" type="email" v-model="form.email" autocomplete="email" autofocus>
            </div>

            <button type="submit" class="btn w-full" :disabled="form.processing">Email password reset link</button>
        </form>
    </section>

    <footer>
        <p class="text-sm text-muted-foreground">Remembered your password? <Link href="/login" class="link">Log in</Link></p>
    </footer>
</template>
