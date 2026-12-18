import { Head, Link, useForm } from '@inertiajs/react';

export default function ResetPassword({ token, email, status }) {
    const { data, setData, post, processing, errors, reset } = useForm({
        token,
        email,
        password: '',
        password_confirmation: '',
    });

    function submit(event) {
        event.preventDefault();
        post('/reset-password', {
            onFinish: () => reset('password', 'password_confirmation'),
        });
    }

    return (
        <>
            <Head title="Reset password" />

            <header>
                <h2>Reset password</h2>
                <p>Choose a new password for your account.</p>
            </header>

            <section>
                {status && (
                    <div className="alert" role="status">
                        <section>{status}</section>
                    </div>
                )}

                <form onSubmit={submit} className="grid gap-4">
                    {errors.email ? (
                        <div role="group" className="field" data-invalid>
                            <label htmlFor="email">Email</label>
                            <input id="email" type="email" value={data.email} onChange={(event) => setData('email', event.target.value)} autoComplete="email" autoFocus aria-invalid="true" aria-describedby="email-error" />
                            <p id="email-error" role="alert">{errors.email}</p>
                        </div>
                    ) : (
                        <div role="group" className="field">
                            <label htmlFor="email">Email</label>
                            <input id="email" type="email" value={data.email} onChange={(event) => setData('email', event.target.value)} autoComplete="email" autoFocus />
                        </div>
                    )}

                    {errors.password ? (
                        <div role="group" className="field" data-invalid>
                            <label htmlFor="password">Password</label>
                            <input id="password" type="password" value={data.password} onChange={(event) => setData('password', event.target.value)} autoComplete="new-password" aria-invalid="true" aria-describedby="password-error" />
                            <p id="password-error" role="alert">{errors.password}</p>
                        </div>
                    ) : (
                        <div role="group" className="field">
                            <label htmlFor="password">Password</label>
                            <input id="password" type="password" value={data.password} onChange={(event) => setData('password', event.target.value)} autoComplete="new-password" />
                        </div>
                    )}

                    <div role="group" className="field">
                        <label htmlFor="password_confirmation">Confirm password</label>
                        <input id="password_confirmation" type="password" value={data.password_confirmation} onChange={(event) => setData('password_confirmation', event.target.value)} autoComplete="new-password" />
                    </div>

                    <button type="submit" className="btn w-full" disabled={processing}>Reset password</button>
                </form>
            </section>

            <footer>
                <p className="text-sm text-muted-foreground">Back to <Link href="/login" className="link">log in</Link></p>
            </footer>
        </>
    );
}
