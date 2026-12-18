<x-layouts.guest title="Verify email">
    <header>
        <h2>Verify your email address</h2>
        <p>Before getting started, please verify your email address by clicking the link we just emailed to you.</p>
    </header>

    <section class="space-y-4">
        @if (session('status') === 'verification-link-sent')
            <div class="alert" role="status">
                <section>A new verification link has been sent to your email address.</section>
            </div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn w-full">Resend verification email</button>
        </form>
    </section>

    <footer>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn w-full" data-variant="outline">Log out</button>
        </form>
    </footer>
</x-layouts.guest>
