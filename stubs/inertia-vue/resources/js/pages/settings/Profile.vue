<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3';

const page = usePage();
const user = page.props.auth.user;

const form = useForm({
    name: user.name,
    email: user.email,
});

function submit() {
    form.patch('/settings/profile', {
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Profile settings" />

    <div class="max-w-2xl space-y-6">
        <header>
            <h1 class="text-2xl font-semibold">Profile settings</h1>
            <p class="text-muted-foreground">Update your name and email address.</p>
        </header>

        <div class="card">
            <header>
                <h2>Profile information</h2>
                <p>Changing your email address will require you to verify it again.</p>
            </header>
            <section>
                <form @submit.prevent="submit" class="grid gap-4">
                    <div v-if="form.errors.name" role="group" class="field" data-invalid>
                        <label for="name">Name</label>
                        <input id="name" type="text" v-model="form.name" autocomplete="name" aria-invalid="true" aria-describedby="name-error">
                        <p id="name-error" role="alert">{{ form.errors.name }}</p>
                    </div>
                    <div v-else role="group" class="field">
                        <label for="name">Name</label>
                        <input id="name" type="text" v-model="form.name" autocomplete="name">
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

                    <div>
                        <button type="submit" class="btn" :disabled="form.processing">Save changes</button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</template>
