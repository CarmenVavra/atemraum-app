<x-guest-layout title="Passwort bestätigen">
    <h1 class="text-[28px] font-semibold">Kurz bestätigen</h1>
    <p class="mt-1 text-ink2">Dieser Bereich ist geschützt. Bitte bestätige dein Passwort, um fortzufahren.</p>

    <form method="POST" action="{{ route('password.confirm') }}" class="mt-6 space-y-5">
        @csrf

        <div>
            <x-input-label for="password" value="Passwort" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <x-primary-button class="w-full">Bestätigen</x-primary-button>
    </form>
</x-guest-layout>
