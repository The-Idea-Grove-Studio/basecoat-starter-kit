<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    token: { type: String, required: true },
    email: { type: String, default: '' },
    status: { type: String, default: null },
});

const form = useForm({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
});

function submit() {
    form.post('/reset-password', {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
}
</script>

<template>
    <Head title="Reset password" />

    <header>
        <h2>Reset password</h2>
        <p>Choose a new password for your account.</p>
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

            <button type="submit" class="btn w-full" :disabled="form.processing">Reset password</button>
        </form>
    </section>

    <footer>
        <p class="text-sm text-muted-foreground">Back to <Link href="/login" class="link">log in</Link></p>
    </footer>
</template>
