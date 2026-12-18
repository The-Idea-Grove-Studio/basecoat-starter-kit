<div class="max-w-2xl space-y-6">
    <header>
        <h1 class="text-2xl font-semibold">Profile settings</h1>
        <p class="text-muted-foreground">Update your name and email address.</p>
    </header>

    @if (session('status') === 'profile-updated')
        <div class="alert" role="status">
            <section>Your profile has been updated.</section>
        </div>
    @endif

    <div class="card">
        <header>
            <h2>Profile information</h2>
            <p>Changing your email address will require you to verify it again.</p>
        </header>
        <section>
            <form wire:submit="update" class="grid gap-4">
                @error('name')
                    <div role="group" class="field" data-invalid>
                        <label for="name">Name</label>
                        <input id="name" type="text" wire:model="name" autocomplete="name" aria-invalid="true" aria-describedby="name-error">
                        <p id="name-error" role="alert">{{ $message }}</p>
                    </div>
                @else
                    <div role="group" class="field">
                        <label for="name">Name</label>
                        <input id="name" type="text" wire:model="name" autocomplete="name">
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

                <div>
                    <button type="submit" class="btn">Save changes</button>
                </div>
            </form>
        </section>
    </div>
</div>
