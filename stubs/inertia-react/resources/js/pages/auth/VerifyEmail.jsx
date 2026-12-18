import { Head, router } from '@inertiajs/react';

export default function VerifyEmail({ status }) {
    function resend() {
        router.post('/email/verification-notification', {}, { preserveScroll: true });
    }

    function logout() {
        router.post('/logout');
    }

    return (
        <>
            <Head title="Verify email" />

            <header>
                <h2>Verify your email address</h2>
                <p>Before getting started, please verify your email address by clicking the link we just emailed to you.</p>
            </header>

            <section className="space-y-4">
                {status === 'verification-link-sent' && (
                    <div className="alert" role="status">
                        <section>A new verification link has been sent to your email address.</section>
                    </div>
                )}

                <button type="button" className="btn w-full" onClick={resend}>Resend verification email</button>
            </section>

            <footer>
                <button type="button" className="btn w-full" data-variant="outline" onClick={logout}>Log out</button>
            </footer>
        </>
    );
}
