<script setup>
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

function submit() {
    form.put('/settings/password', {
        preserveScroll: true,
        onFinish: () => form.reset('current_password', 'password', 'password_confirmation'),
    });
}
</script>

<template>
    <Head title="Password settings" />

    <div class="max-w-2xl space-y-6">
        <header>
            <h1 class="text-2xl font-semibold">Password settings</h1>
            <p class="text-muted-foreground">Change the password used to sign in.</p>
        </header>

        <div class="card">
            <header>
                <h2>Update password</h2>
                <p>Use a long, random password to keep your account secure.</p>
            </header>
            <section>
                <form @submit.prevent="submit" class="grid gap-4">
                    <div v-if="form.errors.current_password" role="group" class="field" data-invalid>
                        <label for="current_password">Current password</label>
                        <input id="current_password" type="password" v-model="form.current_password" autocomplete="current-password" aria-invalid="true" aria-describedby="current_password-error">
                        <p id="current_password-error" role="alert">{{ form.errors.current_password }}</p>
                    </div>
                    <div v-else role="group" class="field">
                        <label for="current_password">Current password</label>
                        <input id="current_password" type="password" v-model="form.current_password" autocomplete="current-password">
                    </div>

                    <div v-if="form.errors.password" role="group" class="field" data-invalid>
                        <label for="password">New password</label>
                        <input id="password" type="password" v-model="form.password" autocomplete="new-password" aria-invalid="true" aria-describedby="password-error">
                        <p id="password-error" role="alert">{{ form.errors.password }}</p>
                    </div>
                    <div v-else role="group" class="field">
                        <label for="password">New password</label>
                        <input id="password" type="password" v-model="form.password" autocomplete="new-password">
                    </div>

                    <div role="group" class="field">
                        <label for="password_confirmation">Confirm password</label>
                        <input id="password_confirmation" type="password" v-model="form.password_confirmation" autocomplete="new-password">
                    </div>

                    <div>
                        <button type="submit" class="btn" :disabled="form.processing">Update password</button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</template>
