<x-layouts.store title="Log in">
    <div class="container-store mt-12 max-w-md">
        <h1 class="text-3xl font-bold">Log in</h1>
        <p class="mt-1 text-muted">No account yet? <a href="{{ route('register') }}" class="font-semibold text-brand underline">Create one</a></p>

        <form action="{{ route('login') }}" method="post" class="mt-6 space-y-4 rounded-3xl bg-cream p-6">
            @csrf
            <div>
                <label class="label" for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="field">
                @error('email') <p class="error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="password">Password</label>
                <input id="password" name="password" type="password" required autocomplete="current-password" class="field">
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember" value="1"> Remember me
            </label>
            <button class="btn-primary w-full py-3">Log in</button>
        </form>
        <p class="mt-4 text-sm text-muted">You don’t need an account to order: you can check out as a guest.</p>
    </div>
</x-layouts.store>
