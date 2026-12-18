<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    status: { type: String, default: null },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

function submit() {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    });
}
</script>

<template>
    <Head title="Log in" />

    <header>
        <h2>Log in</h2>
        <p>Welcome back. Enter your credentials to continue.</p>
    </header>

    <section>
        <div v-if="props.status" class="alert" role="status">
            <section>{{ props.status }}</section>
        </div>

        <form @submit.prevent="submit" class="grid gap-4">
            <div v-if="form.errors.email" role="group" class="field" data-invalid>
                <label for="email">Email</label>
                <input id="email" type="email" v-model="form.email" autocomplete="username" autofocus aria-invalid="true" aria-describedby="email-error">
                <p id="email-error" role="alert">{{ form.errors.email }}</p>
            </div>
            <div v-else role="group" class="field">
                <label for="email">Email</label>
                <input id="email" type="email" v-model="form.email" autocomplete="username" autofocus>
            </div>

            <div v-if="form.errors.password" role="group" class="field" data-invalid>
                <label for="password">Password</label>
                <input id="password" type="password" v-model="form.password" autocomplete="current-password" aria-invalid="true" aria-describedby="password-error">
                <p id="password-error" role="alert">{{ form.errors.password }}</p>
            </div>
            <div v-else role="group" class="field">
                <label for="password">Password</label>
                <input id="password" type="password" v-model="form.password" autocomplete="current-password">
            </div>

            <div class="flex items-center justify-between gap-4">
                <div role="group" class="field" data-orientation="horizontal">
                    <input id="remember" type="checkbox" v-model="form.remember">
                    <label for="remember" class="font-normal">Remember me</label>
                </div>
                <Link href="/forgot-password" class="link text-sm">Forgot password?</Link>
            </div>

            <button type="submit" class="btn w-full" :disabled="form.processing">Log in</button>
        </form>
    </section>

    <footer>
        <p class="text-sm text-muted-foreground">Don't have an account? <Link href="/register" class="link">Register</Link></p>
    </footer>
</template>
