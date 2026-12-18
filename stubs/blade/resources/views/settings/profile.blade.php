<x-layouts.app title="Profile settings">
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
                <form method="POST" action="{{ route('settings.profile.update') }}" class="grid gap-4">
                    @csrf
                    @method('PATCH')

                    @error('name')
                        <div role="group" class="field" data-invalid>
                            <label for="name">Name</label>
                            <input id="name" name="name" type="text" value="{{ old('name', auth()->user()->name) }}" autocomplete="name" aria-invalid="true" aria-describedby="name-error">
                            <p id="name-error" role="alert">{{ $message }}</p>
                        </div>
                    @else
                        <div role="group" class="field">
                            <label for="name">Name</label>
                            <input id="name" name="name" type="text" value="{{ old('name', auth()->user()->name) }}" autocomplete="name">
                        </div>
                    @enderror

                    @error('email')
                        <div role="group" class="field" data-invalid>
                            <label for="email">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email', auth()->user()->email) }}" autocomplete="email" aria-invalid="true" aria-describedby="email-error">
                            <p id="email-error" role="alert">{{ $message }}</p>
                        </div>
                    @else
                        <div role="group" class="field">
                            <label for="email">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email', auth()->user()->email) }}" autocomplete="email">
                        </div>
                    @enderror

                    <div>
                        <button type="submit" class="btn">Save changes</button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</x-layouts.app>
