import { Link, router, usePage } from '@inertiajs/react';
import ThemeSwitcher from '../components/ThemeSwitcher';

export default function AppLayout({ children }) {
    const page = usePage();
    const appName = import.meta.env.VITE_APP_NAME || 'Laravel';
    const user = page.props.auth?.user;
    const flash = page.props.flash?.status;
    const currentPath = page.url.split('?')[0];

    const statusMessage = {
        'profile-updated': 'Your profile has been updated.',
        'password-updated': 'Your password has been updated.',
    }[flash] ?? flash;

    const isActive = (path) => currentPath === path;

    function logout() {
        router.post('/logout');
    }

    return (
        <div>
            <aside className="sidebar" data-side="left" aria-hidden="false" id="sidebar">
                <nav aria-label="Main navigation">
                    <header>
                        <Link href="/dashboard" className="flex items-center gap-2 px-2 py-1.5 font-semibold">
                            {appName}
                        </Link>
                    </header>

                    <section className="scrollbar">
                        <div role="group">
                            <h3>Platform</h3>
                            <ul>
                                <li>
                                    <Link href="/dashboard" aria-current={isActive('/dashboard') ? 'page' : undefined}>
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><rect width="7" height="9" x="3" y="3" rx="1" /><rect width="7" height="5" x="14" y="3" rx="1" /><rect width="7" height="9" x="14" y="12" rx="1" /><rect width="7" height="5" x="3" y="16" rx="1" /></svg>
                                        <span>Dashboard</span>
                                    </Link>
                                </li>
                                <li>
                                    <Link href="/components" aria-current={isActive('/components') ? 'page' : undefined}>
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z" /></svg>
                                        <span>Components</span>
                                    </Link>
                                </li>
                            </ul>
                        </div>

                        <div role="group">
                            <h3>Settings</h3>
                            <ul>
                                <li>
                                    <Link href="/settings/profile" aria-current={isActive('/settings/profile') ? 'page' : undefined}>
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" /><circle cx="12" cy="7" r="4" /></svg>
                                        <span>Profile</span>
                                    </Link>
                                </li>
                                <li>
                                    <Link href="/settings/password" aria-current={isActive('/settings/password') ? 'page' : undefined}>
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><path d="m21 2-9.6 9.6" /><path d="m15.5 7.5 3 3L22 7l-3-3" /><circle cx="7.5" cy="15.5" r="5.5" /></svg>
                                        <span>Password</span>
                                    </Link>
                                </li>
                            </ul>
                        </div>
                    </section>
                </nav>
            </aside>

            <main>
                <header className="bg-background sticky top-0 z-10 flex h-12 items-center gap-2 border-b px-4">
                    <button type="button" className="btn" data-variant="ghost" data-size="icon-sm" aria-label="Toggle sidebar" aria-controls="sidebar" aria-expanded="true" onClick={() => document.getElementById('sidebar')?.toggle()}>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><rect width="18" height="18" x="3" y="3" rx="2" /><path d="M9 3v18" /></svg>
                    </button>

                    <div className="ml-auto flex items-center gap-1">
                        <ThemeSwitcher />

                        <div className="dropdown-menu" id="user-menu">
                            <button type="button" id="user-menu-trigger" aria-haspopup="menu" aria-controls="user-menu-menu" aria-expanded="false" className="btn" data-variant="outline" data-size="sm">
                                {user?.name}
                            </button>
                            <div id="user-menu-popover" data-popover aria-hidden="true" className="w-48">
                                <div role="menu" id="user-menu-menu" aria-labelledby="user-menu-trigger">
                                    <div role="group">
                                        <div data-group-label aria-hidden="true">Account</div>
                                        <Link role="menuitem" href="/settings/profile">Profile</Link>
                                        <Link role="menuitem" href="/settings/password">Password</Link>
                                    </div>
                                    <hr role="separator" />
                                    <div role="group">
                                        <button type="button" role="menuitem" onClick={logout}>Log out</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </header>

                <div className="space-y-4 p-4 md:p-6">
                    {statusMessage && (
                        <div className="alert" role="status">
                            <section>{statusMessage}</section>
                        </div>
                    )}

                    {children}
                </div>
            </main>
        </div>
    );
}
