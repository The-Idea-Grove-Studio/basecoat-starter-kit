import 'basecoat-css/all';
import { createInertiaApp } from '@inertiajs/react';
import AppLayout from './layouts/AppLayout';
import GuestLayout from './layouts/GuestLayout';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

void createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    layout: (name) => (name.startsWith('auth/') ? GuestLayout : AppLayout),
    progress: { color: '#4B5563' },
});
