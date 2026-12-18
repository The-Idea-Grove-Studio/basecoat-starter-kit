import { Head, useForm, usePage } from '@inertiajs/react';

export default function Profile() {
    const user = usePage().props.auth.user;
    const { data, setData, patch, processing, errors } = useForm({
        name: user.name,
        email: user.email,
    });

    function submit(event) {
        event.preventDefault();
        patch('/settings/profile', { preserveScroll: true });
    }

    return (
        <>
            <Head title="Profile settings" />

            <div className="max-w-2xl space-y-6">
                <header>
                    <h1 className="text-2xl font-semibold">Profile settings</h1>
                    <p className="text-muted-foreground">Update your name and email address.</p>
                </header>

                <div className="card">
                    <header>
                        <h2>Profile information</h2>
                        <p>Changing your email address will require you to verify it again.</p>
                    </header>
                    <section>
                        <form onSubmit={submit} className="grid gap-4">
                            {errors.name ? (
                                <div role="group" className="field" data-invalid>
                                    <label htmlFor="name">Name</label>
                                    <input id="name" type="text" value={data.name} onChange={(event) => setData('name', event.target.value)} autoComplete="name" aria-invalid="true" aria-describedby="name-error" />
                                    <p id="name-error" role="alert">{errors.name}</p>
                                </div>
                            ) : (
                                <div role="group" className="field">
                                    <label htmlFor="name">Name</label>
                                    <input id="name" type="text" value={data.name} onChange={(event) => setData('name', event.target.value)} autoComplete="name" />
                                </div>
                            )}

                            {errors.email ? (
                                <div role="group" className="field" data-invalid>
                                    <label htmlFor="email">Email</label>
                                    <input id="email" type="email" value={data.email} onChange={(event) => setData('email', event.target.value)} autoComplete="email" aria-invalid="true" aria-describedby="email-error" />
                                    <p id="email-error" role="alert">{errors.email}</p>
                                </div>
                            ) : (
                                <div role="group" className="field">
                                    <label htmlFor="email">Email</label>
                                    <input id="email" type="email" value={data.email} onChange={(event) => setData('email', event.target.value)} autoComplete="email" />
                                </div>
                            )}

                            <div>
                                <button type="submit" className="btn" disabled={processing}>Save changes</button>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </>
    );
}
