import { Head, useForm } from '@inertiajs/react';

export default function Password() {
    const { data, setData, put, processing, errors, reset } = useForm({
        current_password: '',
        password: '',
        password_confirmation: '',
    });

    function submit(event) {
        event.preventDefault();
        put('/settings/password', {
            preserveScroll: true,
            onFinish: () => reset('current_password', 'password', 'password_confirmation'),
        });
    }

    return (
        <>
            <Head title="Password settings" />

            <div className="max-w-2xl space-y-6">
                <header>
                    <h1 className="text-2xl font-semibold">Password settings</h1>
                    <p className="text-muted-foreground">Change the password used to sign in.</p>
                </header>

                <div className="card">
                    <header>
                        <h2>Update password</h2>
                        <p>Use a long, random password to keep your account secure.</p>
                    </header>
                    <section>
                        <form onSubmit={submit} className="grid gap-4">
                            {errors.current_password ? (
                                <div role="group" className="field" data-invalid>
                                    <label htmlFor="current_password">Current password</label>
                                    <input id="current_password" type="password" value={data.current_password} onChange={(event) => setData('current_password', event.target.value)} autoComplete="current-password" aria-invalid="true" aria-describedby="current_password-error" />
                                    <p id="current_password-error" role="alert">{errors.current_password}</p>
                                </div>
                            ) : (
                                <div role="group" className="field">
                                    <label htmlFor="current_password">Current password</label>
                                    <input id="current_password" type="password" value={data.current_password} onChange={(event) => setData('current_password', event.target.value)} autoComplete="current-password" />
                                </div>
                            )}

                            {errors.password ? (
                                <div role="group" className="field" data-invalid>
                                    <label htmlFor="password">New password</label>
                                    <input id="password" type="password" value={data.password} onChange={(event) => setData('password', event.target.value)} autoComplete="new-password" aria-invalid="true" aria-describedby="password-error" />
                                    <p id="password-error" role="alert">{errors.password}</p>
                                </div>
                            ) : (
                                <div role="group" className="field">
                                    <label htmlFor="password">New password</label>
                                    <input id="password" type="password" value={data.password} onChange={(event) => setData('password', event.target.value)} autoComplete="new-password" />
                                </div>
                            )}

                            <div role="group" className="field">
                                <label htmlFor="password_confirmation">Confirm password</label>
                                <input id="password_confirmation" type="password" value={data.password_confirmation} onChange={(event) => setData('password_confirmation', event.target.value)} autoComplete="new-password" />
                            </div>

                            <div>
                                <button type="submit" className="btn" disabled={processing}>Update password</button>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </>
    );
}
