<x-guest-layout title="Registrieren">
    <h1 class="text-[28px] font-semibold">Dein Atemraum</h1>
    <p class="mt-1 text-ink2">Ein ruhiger Ort für kleine Schritte. Kein Alles-oder-nichts – du bestimmst das Tempo.</p>

    <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-5">
        @csrf

        <div>
            <x-input-label for="name" value="Wie dürfen wir dich nennen?" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" value="E-Mail-Adresse" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div>
            <x-input-label for="password" value="Passwort" />
            <x-text-input id="password" type="password" name="password" required autocomplete="new-password" aria-describedby="password-hint" />
            <p id="password-hint" class="mt-1.5 text-[14px] text-ink2">Mindestens 8 Zeichen.</p>
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Passwort wiederholen" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <p class="text-[14px] text-ink2">Mit der Registrierung nimmst du die <a href="{{ route('legal.privacy') }}" class="font-semibold text-pri underline-offset-4 hover:underline">Datenschutzerklärung</a> zur Kenntnis.</p>

        <x-primary-button class="w-full">Konto anlegen</x-primary-button>

        <p class="text-center"><a class="link-pri" href="{{ route('login') }}">Schon registriert? Anmelden</a></p>
    </form>
</x-guest-layout>
