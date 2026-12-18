<x-layouts.app title="Password settings">
    <div class="max-w-2xl space-y-6">
        <header>
            <h1 class="text-2xl font-semibold">Password settings</h1>
            <p class="text-muted-foreground">Change the password used to sign in.</p>
        </header>

        @if (session('status') === 'password-updated')
            <div class="alert" role="status">
                <section>Your password has been updated.</section>
            </div>
        @endif

        <div class="card">
            <header>
                <h2>Update password</h2>
                <p>Use a long, random password to keep your account secure.</p>
            </header>
            <section>
                <form method="POST" action="{{ route('settings.password.update') }}" class="grid gap-4">
                    @csrf
                    @method('PUT')

                    @error('current_password')
                        <div role="group" class="field" data-invalid>
                            <label for="current_password">Current password</label>
                            <input id="current_password" name="current_password" type="password" autocomplete="current-password" aria-invalid="true" aria-describedby="current_password-error">
                            <p id="current_password-error" role="alert">{{ $message }}</p>
                        </div>
                    @else
                        <div role="group" class="field">
                            <label for="current_password">Current password</label>
                            <input id="current_password" name="current_password" type="password" autocomplete="current-password">
                        </div>
                    @enderror

                    @error('password')
                        <div role="group" class="field" data-invalid>
                            <label for="password">New password</label>
                            <input id="password" name="password" type="password" autocomplete="new-password" aria-invalid="true" aria-describedby="password-error">
                            <p id="password-error" role="alert">{{ $message }}</p>
                        </div>
                    @else
                        <div role="group" class="field">
                            <label for="password">New password</label>
                            <input id="password" name="password" type="password" autocomplete="new-password">
                        </div>
                    @enderror

                    <div role="group" class="field">
                        <label for="password_confirmation">Confirm password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password">
                    </div>

                    <div>
                        <button type="submit" class="btn">Update password</button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</x-layouts.app>
