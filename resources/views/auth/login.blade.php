<x-guest-layout title="Anmelden">
    <h1 class="text-[28px] font-semibold">Willkommen zurück</h1>
    <p class="mt-1 text-ink2">Schön, dass du da bist. Melde dich an, um weiterzumachen – in deinem Tempo.</p>

    <x-auth-session-status class="mt-5" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5">
        @csrf

        <div>
            <x-input-label for="email" value="E-Mail-Adresse" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div>
            <x-input-label for="password" value="Passwort" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <label for="remember_me" class="flex min-h-[44px] items-center gap-3">
            <input id="remember_me" type="checkbox" name="remember" class="h-6 w-6 rounded-[6px] border-sage bg-surface text-pri focus:ring-pri">
            <span>Angemeldet bleiben</span>
        </label>

        <x-primary-button class="w-full">Anmelden</x-primary-button>

        <div class="flex flex-col items-center gap-1 text-center">
            @if (Route::has('password.request'))
                <a class="link-pri" href="{{ route('password.request') }}">Passwort vergessen?</a>
            @endif
            <a class="link-pri" href="{{ route('register') }}">Noch kein Konto? Jetzt registrieren</a>
        </div>
    </form>
</x-guest-layout>
