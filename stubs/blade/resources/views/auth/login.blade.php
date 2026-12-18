<x-layouts.guest title="Log in">
    <header>
        <h2>Log in</h2>
        <p>Welcome back. Enter your credentials to continue.</p>
    </header>

    <section>
        @if (session('status'))
            <div class="alert" role="status">
                <section>{{ session('status') }}</section>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="grid gap-4">
            @csrf

            @error('email')
                <div role="group" class="field" data-invalid>
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" autofocus aria-invalid="true" aria-describedby="email-error">
                    <p id="email-error" role="alert">{{ $message }}</p>
                </div>
            @else
                <div role="group" class="field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" autofocus>
                </div>
            @enderror

            @error('password')
                <div role="group" class="field" data-invalid>
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" aria-invalid="true" aria-describedby="password-error">
                    <p id="password-error" role="alert">{{ $message }}</p>
                </div>
            @else
                <div role="group" class="field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password">
                </div>
            @enderror

            <div class="flex items-center justify-between gap-4">
                <div role="group" class="field" data-orientation="horizontal">
                    <input id="remember" name="remember" type="checkbox" {{ old('remember') ? 'checked' : '' }}>
                    <label for="remember" class="font-normal">Remember me</label>
                </div>
                <a href="{{ route('password.request') }}" class="link text-sm">Forgot password?</a>
            </div>

            <button type="submit" class="btn w-full">Log in</button>
        </form>
    </section>

    <footer>
        <p class="text-sm text-muted-foreground">Don't have an account? <a href="{{ route('register') }}" class="link">Register</a></p>
    </footer>
</x-layouts.guest>
