<x-layouts.app title="Dashboard">
    <div class="space-y-6">
        <header>
            <h1 class="text-2xl font-semibold">Dashboard</h1>
            <p class="text-muted-foreground">Welcome back, {{ auth()->user()->name }}.</p>
        </header>

        <div class="card">
            <header>
                <h2>Your account</h2>
                <p>Signed in with {{ auth()->user()->email }}.</p>
            </header>
            <section class="space-y-3">
                <div class="flex items-center gap-3">
                    <span class="font-medium">{{ auth()->user()->name }}</span>
                    @if (auth()->user()->hasVerifiedEmail())
                        <span class="badge">Verified</span>
                    @else
                        <span class="badge" data-variant="destructive">Unverified</span>
                    @endif
                </div>
                <p class="text-muted-foreground">{{ auth()->user()->email }}</p>
            </section>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
            <div class="card">
                <header>
                    <h2>Components</h2>
                    <p>Browse every Basecoat component included in the starter kit.</p>
                </header>
                <footer>
                    <a href="{{ route('showcase') }}" class="btn" data-variant="outline">Open showcase</a>
                </footer>
            </div>

            <div class="card">
                <header>
                    <h2>Profile settings</h2>
                    <p>Update your name and email address.</p>
                </header>
                <footer>
                    <a href="{{ route('settings.profile') }}" class="btn" data-variant="outline">Edit profile</a>
                </footer>
            </div>

            <div class="card">
                <header>
                    <h2>Password settings</h2>
                    <p>Change the password used to sign in.</p>
                </header>
                <footer>
                    <a href="{{ route('settings.password') }}" class="btn" data-variant="outline">Change password</a>
                </footer>
            </div>
        </div>
    </div>
</x-layouts.app>
