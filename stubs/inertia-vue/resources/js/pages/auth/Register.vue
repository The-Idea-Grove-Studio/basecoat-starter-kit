<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

function submit() {
    form.post('/register', {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
}
</script>

<template>
    <Head title="Register" />

    <header>
        <h2>Create an account</h2>
        <p>Get started with your new account.</p>
    </header>

    <section>
        <form @submit.prevent="submit" class="grid gap-4">
            <div v-if="form.errors.name" role="group" class="field" data-invalid>
                <label for="name">Name</label>
                <input id="name" type="text" v-model="form.name" autocomplete="name" autofocus aria-invalid="true" aria-describedby="name-error">
                <p id="name-error" role="alert">{{ form.errors.name }}</p>
            </div>
            <div v-else role="group" class="field">
                <label for="name">Name</label>
                <input id="name" type="text" v-model="form.name" autocomplete="name" autofocus>
            </div>

            <div v-if="form.errors.email" role="group" class="field" data-invalid>
                <label for="email">Email</label>
                <input id="email" type="email" v-model="form.email" autocomplete="email" aria-invalid="true" aria-describedby="email-error">
                <p id="email-error" role="alert">{{ form.errors.email }}</p>
            </div>
            <div v-else role="group" class="field">
                <label for="email">Email</label>
                <input id="email" type="email" v-model="form.email" autocomplete="email">
            </div>

            <div v-if="form.errors.password" role="group" class="field" data-invalid>
                <label for="password">Password</label>
                <input id="password" type="password" v-model="form.password" autocomplete="new-password" aria-invalid="true" aria-describedby="password-error">
                <p id="password-error" role="alert">{{ form.errors.password }}</p>
            </div>
            <div v-else role="group" class="field">
                <label for="password">Password</label>
                <input id="password" type="password" v-model="form.password" autocomplete="new-password">
            </div>

            <div role="group" class="field">
                <label for="password_confirmation">Confirm password</label>
                <input id="password_confirmation" type="password" v-model="form.password_confirmation" autocomplete="new-password">
            </div>

            <button type="submit" class="btn w-full" :disabled="form.processing">Register</button>
        </form>
    </section>

    <footer>
        <p class="text-sm text-muted-foreground">Already have an account? <Link href="/login" class="link">Log in</Link></p>
    </footer>
</template>
