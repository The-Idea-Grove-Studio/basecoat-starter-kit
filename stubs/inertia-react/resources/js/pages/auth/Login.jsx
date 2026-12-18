import { Head, Link, useForm } from '@inertiajs/react';

export default function Login({ status }) {
    const { data, setData, post, processing, errors, reset } = useForm({
        email: '',
        password: '',
        remember: false,
    });

    function submit(event) {
        event.preventDefault();
        post('/login', {
            onFinish: () => reset('password'),
        });
    }

    return (
        <>
            <Head title="Log in" />

            <header>
                <h2>Log in</h2>
                <p>Welcome back. Enter your credentials to continue.</p>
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
                            <input id="email" type="email" value={data.email} onChange={(event) => setData('email', event.target.value)} autoComplete="username" autoFocus aria-invalid="true" aria-describedby="email-error" />
                            <p id="email-error" role="alert">{errors.email}</p>
                        </div>
                    ) : (
                        <div role="group" className="field">
                            <label htmlFor="email">Email</label>
                            <input id="email" type="email" value={data.email} onChange={(event) => setData('email', event.target.value)} autoComplete="username" autoFocus />
                        </div>
                    )}

                    {errors.password ? (
                        <div role="group" className="field" data-invalid>
                            <label htmlFor="password">Password</label>
                            <input id="password" type="password" value={data.password} onChange={(event) => setData('password', event.target.value)} autoComplete="current-password" aria-invalid="true" aria-describedby="password-error" />
                            <p id="password-error" role="alert">{errors.password}</p>
                        </div>
                    ) : (
                        <div role="group" className="field">
                            <label htmlFor="password">Password</label>
                            <input id="password" type="password" value={data.password} onChange={(event) => setData('password', event.target.value)} autoComplete="current-password" />
                        </div>
                    )}

                    <div className="flex items-center justify-between gap-4">
                        <div role="group" className="field" data-orientation="horizontal">
                            <input id="remember" type="checkbox" checked={data.remember} onChange={(event) => setData('remember', event.target.checked)} />
                            <label htmlFor="remember" className="font-normal">Remember me</label>
                        </div>
                        <Link href="/forgot-password" className="link text-sm">Forgot password?</Link>
                    </div>

                    <button type="submit" className="btn w-full" disabled={processing}>Log in</button>
                </form>
            </section>

            <footer>
                <p className="text-sm text-muted-foreground">Don't have an account? <Link href="/register" className="link">Register</Link></p>
            </footer>
        </>
    );
}
