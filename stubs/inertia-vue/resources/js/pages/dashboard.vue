<script setup>
import { computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const user = computed(() => page.props.auth.user);
</script>

<template>
    <Head title="Dashboard" />

    <div class="space-y-6">
        <header>
            <h1 class="text-2xl font-semibold">Dashboard</h1>
            <p class="text-muted-foreground">Signed in as {{ user.name }}.</p>
        </header>

        <section class="card">
            <header>
                <h2>Account</h2>
                <p>Your account details.</p>
            </header>
            <section class="space-y-2">
                <p><span class="font-medium">Name:</span> {{ user.name }}</p>
                <p><span class="font-medium">Email:</span> {{ user.email }}</p>
                <p>
                    <span class="font-medium">Status:</span>
                    <span v-if="user.email_verified_at" class="badge">Verified</span>
                    <span v-else class="badge" data-variant="secondary">Unverified</span>
                </p>
            </section>
        </section>

        <div class="grid gap-4 md:grid-cols-3">
            <section class="card">
                <header>
                    <h2>Components</h2>
                    <p>Explore the Basecoat component showcase.</p>
                </header>
                <footer>
                    <Link href="/components" class="btn" data-variant="outline">Open showcase</Link>
                </footer>
            </section>

            <section class="card">
                <header>
                    <h2>Profile settings</h2>
                    <p>Update your name and email address.</p>
                </header>
                <footer>
                    <Link href="/settings/profile" class="btn" data-variant="outline">Edit profile</Link>
                </footer>
            </section>

            <section class="card">
                <header>
                    <h2>Password settings</h2>
                    <p>Change the password used to sign in.</p>
                </header>
                <footer>
                    <Link href="/settings/password" class="btn" data-variant="outline">Change password</Link>
                </footer>
            </section>
        </div>
    </div>
</template>
