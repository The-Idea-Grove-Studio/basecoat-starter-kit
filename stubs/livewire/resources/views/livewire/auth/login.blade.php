<div class="space-y-6">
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

    <form wire:submit="login" class="grid gap-4">
        @error('email')
            <div role="group" class="field" data-invalid>
                <label for="email">Email</label>
                <input id="email" type="email" wire:model="email" autocomplete="username" autofocus aria-invalid="true" aria-describedby="email-error">
                <p id="email-error" role="alert">{{ $message }}</p>
            </div>
        @else
            <div role="group" class="field">
                <label for="email">Email</label>
                <input id="email" type="email" wire:model="email" autocomplete="username" autofocus>
            </div>
        @enderror

        @error('password')
            <div role="group" class="field" data-invalid>
                <label for="password">Password</label>
                <input id="password" type="password" wire:model="password" autocomplete="current-password" aria-invalid="true" aria-describedby="password-error">
                <p id="password-error" role="alert">{{ $message }}</p>
            </div>
        @else
            <div role="group" class="field">
                <label for="password">Password</label>
                <input id="password" type="password" wire:model="password" autocomplete="current-password">
            </div>
        @enderror

        <div class="flex items-center justify-between gap-4">
            <div role="group" class="field" data-orientation="horizontal">
                <input id="remember" type="checkbox" wire:model="remember">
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
</div>
