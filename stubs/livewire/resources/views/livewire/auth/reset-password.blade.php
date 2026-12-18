<div class="space-y-6">
<header>
    <h2>Reset password</h2>
    <p>Choose a new password for your account.</p>
</header>

<section>
    <form wire:submit="resetPassword" class="grid gap-4">
        @error('email')
            <div role="group" class="field" data-invalid>
                <label for="email">Email</label>
                <input id="email" type="email" wire:model="email" autocomplete="email" autofocus aria-invalid="true" aria-describedby="email-error">
                <p id="email-error" role="alert">{{ $message }}</p>
            </div>
        @else
            <div role="group" class="field">
                <label for="email">Email</label>
                <input id="email" type="email" wire:model="email" autocomplete="email" autofocus>
            </div>
        @enderror

        @error('password')
            <div role="group" class="field" data-invalid>
                <label for="password">Password</label>
                <input id="password" type="password" wire:model="password" autocomplete="new-password" aria-invalid="true" aria-describedby="password-error">
                <p id="password-error" role="alert">{{ $message }}</p>
            </div>
        @else
            <div role="group" class="field">
                <label for="password">Password</label>
                <input id="password" type="password" wire:model="password" autocomplete="new-password">
            </div>
        @enderror

        <div role="group" class="field">
            <label for="password_confirmation">Confirm password</label>
            <input id="password_confirmation" type="password" wire:model="password_confirmation" autocomplete="new-password">
        </div>

        <button type="submit" class="btn w-full">Reset password</button>
    </form>
</section>

<footer>
    <p class="text-sm text-muted-foreground">Back to <a href="{{ route('login') }}" class="link">log in</a></p>
</footer>
</div>
