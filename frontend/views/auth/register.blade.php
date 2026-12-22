<x-layouts.store title="Create account">
    <div class="container-store mt-12 max-w-md">
        <h1 class="text-3xl font-bold">Create account</h1>
        <p class="mt-1 text-muted">Already have an account? <a href="{{ route('login') }}" class="font-semibold text-brand underline">Log in</a></p>

        <form action="{{ route('register') }}" method="post" class="mt-6 space-y-4 rounded-3xl bg-cream p-6">
            @csrf
            <div>
                <label class="label" for="name">Name</label>
                <input id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="field">
                @error('name') <p class="error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="field">
                @error('email') <p class="error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="phone">Mobile number (optional)</label>
                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" class="field">
                @error('phone') <p class="error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="password">Password</label>
                <input id="password" name="password" type="password" required autocomplete="new-password" class="field">
                <p class="mt-1 text-xs text-muted">At least 8 characters, with letters and numbers.</p>
                @error('password') <p class="error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="password_confirmation">Confirm password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="field">
            </div>
            <button class="btn-primary w-full py-3">Create account</button>
        </form>
    </div>
</x-layouts.store>
