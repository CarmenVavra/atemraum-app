<x-guest-layout title="E-Mail bestätigen">
    <h1 class="text-[28px] font-semibold">E-Mail bestätigen</h1>
    <p class="mt-1 text-ink2">Danke für deine Registrierung! Bitte bestätige deine E-Mail-Adresse über den Link, den wir dir geschickt haben. Keine Mail bekommen? Wir senden dir gern eine neue.</p>

    @if (session('status') == 'verification-link-sent')
        <x-auth-session-status class="mt-5" status="Ein neuer Bestätigungslink ist unterwegs." />
    @endif

    <div class="mt-6 space-y-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button class="w-full">Bestätigungslink erneut senden</x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-outline w-full min-h-[48px]">Abmelden</button>
        </form>
    </div>
</x-guest-layout>
