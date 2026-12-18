<x-layouts.guest title="Forgot password">
    <header>
        <h2>Forgot your password?</h2>
        <p>Enter your email address and we will send you a password reset link.</p>
    </header>

    <section>
        @if (session('status'))
            <div class="alert" role="status">
                <section>{{ session('status') }}</section>
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="grid gap-4">
            @csrf

            @error('email')
                <div role="group" class="field" data-invalid>
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" autofocus aria-invalid="true" aria-describedby="email-error">
                    <p id="email-error" role="alert">{{ $message }}</p>
                </div>
            @else
                <div role="group" class="field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" autofocus>
                </div>
            @enderror

            <button type="submit" class="btn w-full">Email password reset link</button>
        </form>
    </section>

    <footer>
        <p class="text-sm text-muted-foreground">Remembered your password? <a href="{{ route('login') }}" class="link">Log in</a></p>
    </footer>
</x-layouts.guest>
