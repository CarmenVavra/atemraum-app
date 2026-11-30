<x-guest-layout title="Impressum">
    {{-- LEGAL: Alle Angaben stammen aus config/legal.php (.env LEGAL_*). Vor Go-Live befüllen und prüfen. --}}
    <article class="space-y-5">
        <h1 class="text-[28px] font-semibold">Impressum</h1>

        <section>
            <h2 class="card-title">Angaben zur Betreiberin / zum Betreiber</h2>
            <p class="mt-2">
                {{ $legal['name'] }}<br>
                @if(filled($legal['address']))
                    {{ $legal['address'] }}<br>
                @endif
                {{ $legal['zip_city'] }}<br>
                {{ $legal['country'] }}
            </p>
            <p class="mt-2 text-ink2">Atemraum ist ein privates, nicht kommerzielles Projekt.</p>
        </section>

        <section>
            <h2 class="card-title">Kontakt</h2>
            <p class="mt-2">E-Mail: <a href="mailto:{{ $legal['email'] }}" class="link-pri">{{ $legal['email'] }}</a></p>
        </section>

        <section>
            <h2 class="card-title">Verantwortlich für den Inhalt</h2>
            <p class="mt-2">{{ $legal['name'] }}, Anschrift wie oben</p>
        </section>

        <section>
            <h2 class="card-title">Hinweis zu Gesundheitsinhalten</h2>
            <p class="mt-2 text-ink2">Atemraum ist ein persönliches Hilfsmittel zur Selbstbeobachtung. Die Inhalte ersetzen keine ärztliche Beratung, Diagnose oder Behandlung. Bei gesundheitlichen Beschwerden wende dich bitte an dein Ärzteteam.</p>
        </section>

        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : url('/') }}" class="link-pri"><x-app-icon name="back" size="20"/> Zurück</a>
    </article>
</x-guest-layout>
