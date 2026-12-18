<x-layouts.guest title="Reset password">
    <header>
        <h2>Reset password</h2>
        <p>Choose a new password for your account.</p>
    </header>

    <section>
        <form method="POST" action="{{ route('password.store') }}" class="grid gap-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            @error('email')
                <div role="group" class="field" data-invalid>
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $email) }}" autocomplete="email" autofocus aria-invalid="true" aria-describedby="email-error">
                    <p id="email-error" role="alert">{{ $message }}</p>
                </div>
            @else
                <div role="group" class="field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $email) }}" autocomplete="email" autofocus>
                </div>
            @enderror

            @error('password')
                <div role="group" class="field" data-invalid>
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" aria-invalid="true" aria-describedby="password-error">
                    <p id="password-error" role="alert">{{ $message }}</p>
                </div>
            @else
                <div role="group" class="field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" autocomplete="new-password">
                </div>
            @enderror

            <div role="group" class="field">
                <label for="password_confirmation">Confirm password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password">
            </div>

            <button type="submit" class="btn w-full">Reset password</button>
        </form>
    </section>

    <footer>
        <p class="text-sm text-muted-foreground">Back to <a href="{{ route('login') }}" class="link">log in</a></p>
    </footer>
</x-layouts.guest>
