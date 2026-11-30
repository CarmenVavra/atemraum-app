<x-guest-layout title="Passwort vergessen">
    <h1 class="text-[28px] font-semibold">Passwort vergessen?</h1>
    <p class="mt-1 text-ink2">Kein Problem. Gib deine E-Mail-Adresse ein – wir schicken dir einen Link, mit dem du ein neues Passwort festlegen kannst.</p>

    <x-auth-session-status class="mt-5" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-5">
        @csrf

        <div>
            <x-input-label for="email" value="E-Mail-Adresse" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <x-primary-button class="w-full">Link zum Zurücksetzen senden</x-primary-button>

        <p class="text-center"><a class="link-pri" href="{{ route('login') }}">Zurück zur Anmeldung</a></p>
    </form>
</x-guest-layout>
