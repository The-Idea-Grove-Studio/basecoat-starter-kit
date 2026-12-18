import { Head, Link, useForm } from '@inertiajs/react';

export default function Register() {
    const { data, setData, post, processing, errors, reset } = useForm({
        name: '',
        email: '',
        password: '',
        password_confirmation: '',
    });

    function submit(event) {
        event.preventDefault();
        post('/register', {
            onFinish: () => reset('password', 'password_confirmation'),
        });
    }

    return (
        <>
            <Head title="Register" />

            <header>
                <h2>Create an account</h2>
                <p>Get started with your new account.</p>
            </header>

            <section>
                <form onSubmit={submit} className="grid gap-4">
                    {errors.name ? (
                        <div role="group" className="field" data-invalid>
                            <label htmlFor="name">Name</label>
                            <input id="name" type="text" value={data.name} onChange={(event) => setData('name', event.target.value)} autoComplete="name" autoFocus aria-invalid="true" aria-describedby="name-error" />
                            <p id="name-error" role="alert">{errors.name}</p>
                        </div>
                    ) : (
                        <div role="group" className="field">
                            <label htmlFor="name">Name</label>
                            <input id="name" type="text" value={data.name} onChange={(event) => setData('name', event.target.value)} autoComplete="name" autoFocus />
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

                    <button type="submit" className="btn w-full" disabled={processing}>Register</button>
                </form>
            </section>

            <footer>
                <p className="text-sm text-muted-foreground">Already have an account? <Link href="/login" className="link">Log in</Link></p>
            </footer>
        </>
    );
}
