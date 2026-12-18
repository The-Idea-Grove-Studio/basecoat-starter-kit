import { Head, Link, useForm } from '@inertiajs/react';

export default function ForgotPassword({ status }) {
    const { data, setData, post, processing, errors } = useForm({
        email: '',
    });

    function submit(event) {
        event.preventDefault();
        post('/forgot-password');
    }

    return (
        <>
            <Head title="Forgot password" />

            <header>
                <h2>Forgot your password?</h2>
                <p>Enter your email address and we will send you a password reset link.</p>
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

                    <button type="submit" className="btn w-full" disabled={processing}>Email password reset link</button>
                </form>
            </section>

            <footer>
                <p className="text-sm text-muted-foreground">Remembered your password? <Link href="/login" className="link">Log in</Link></p>
            </footer>
        </>
    );
}
