<div class="space-y-6">
<header>
    <h2>Create an account</h2>
    <p>Get started with your new account.</p>
</header>

<section>
    <form wire:submit="register" class="grid gap-4">
        @error('name')
            <div role="group" class="field" data-invalid>
                <label for="name">Name</label>
                <input id="name" type="text" wire:model="name" autocomplete="name" autofocus aria-invalid="true" aria-describedby="name-error">
                <p id="name-error" role="alert">{{ $message }}</p>
            </div>
        @else
            <div role="group" class="field">
                <label for="name">Name</label>
                <input id="name" type="text" wire:model="name" autocomplete="name" autofocus>
            </div>
        @enderror

        @error('email')
            <div role="group" class="field" data-invalid>
                <label for="email">Email</label>
                <input id="email" type="email" wire:model="email" autocomplete="email" aria-invalid="true" aria-describedby="email-error">
                <p id="email-error" role="alert">{{ $message }}</p>
            </div>
        @else
            <div role="group" class="field">
                <label for="email">Email</label>
                <input id="email" type="email" wire:model="email" autocomplete="email">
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

        <button type="submit" class="btn w-full">Register</button>
    </form>
</section>

<footer>
    <p class="text-sm text-muted-foreground">Already have an account? <a href="{{ route('login') }}" class="link">Log in</a></p>
</footer>
</div>
