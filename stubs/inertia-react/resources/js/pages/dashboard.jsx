import { Head, Link, usePage } from '@inertiajs/react';

export default function Dashboard() {
    const { auth } = usePage().props;
    const user = auth.user;

    return (
        <>
            <Head title="Dashboard" />

            <div className="space-y-6">
                <header>
                    <h1 className="text-2xl font-semibold">Dashboard</h1>
                    <p className="text-muted-foreground">Signed in as {user.name}.</p>
                </header>

                <section className="card">
                    <header>
                        <h2>Account</h2>
                        <p>Your account details.</p>
                    </header>
                    <section className="space-y-2">
                        <p><span className="font-medium">Name:</span> {user.name}</p>
                        <p><span className="font-medium">Email:</span> {user.email}</p>
                        <p>
                            <span className="font-medium">Status:</span>{' '}
                            {user.email_verified_at ? (
                                <span className="badge">Verified</span>
                            ) : (
                                <span className="badge" data-variant="secondary">Unverified</span>
                            )}
                        </p>
                    </section>
                </section>

                <div className="grid gap-4 md:grid-cols-3">
                    <section className="card">
                        <header>
                            <h2>Components</h2>
                            <p>Explore the Basecoat component showcase.</p>
                        </header>
                        <footer>
                            <Link href="/components" className="btn" data-variant="outline">Open showcase</Link>
                        </footer>
                    </section>

                    <section className="card">
                        <header>
                            <h2>Profile settings</h2>
                            <p>Update your name and email address.</p>
                        </header>
                        <footer>
                            <Link href="/settings/profile" className="btn" data-variant="outline">Edit profile</Link>
                        </footer>
                    </section>

                    <section className="card">
                        <header>
                            <h2>Password settings</h2>
                            <p>Change the password used to sign in.</p>
                        </header>
                        <footer>
                            <Link href="/settings/password" className="btn" data-variant="outline">Change password</Link>
                        </footer>
                    </section>
                </div>
            </div>
        </>
    );
}
