<x-guest-layout title="Impressum">
    {{-- LEGAL: Alle Angaben stammen aus config/legal.php (.env LEGAL_*). Vor Go-Live befüllen und prüfen lassen. --}}
    <article class="space-y-5">
        <h1 class="text-[28px] font-semibold">Impressum</h1>

        <section>
            <h2 class="card-title">Angaben gemäß § 5 DDG</h2>
            <p class="mt-2">
                {{ $legal['owner_name'] }}<br>
                {{ $legal['street'] }}<br>
                {{ $legal['zip_city'] }}<br>
                {{ $legal['country'] }}
            </p>
        </section>

        <section>
            <h2 class="card-title">Kontakt</h2>
            <p class="mt-2">Telefon: {{ $legal['phone'] }}<br>E-Mail: {{ $legal['email'] }}</p>
        </section>

        @if($legal['vat_id'])
            <section>
                <h2 class="card-title">Umsatzsteuer-ID</h2>
                <p class="mt-2">Umsatzsteuer-Identifikationsnummer gemäß § 27a Umsatzsteuergesetz: {{ $legal['vat_id'] }}</p>
            </section>
        @endif

        <section>
            <h2 class="card-title">Verantwortlich für den Inhalt</h2>
            <p class="mt-2">{{ $legal['responsible_content'] }}</p>
        </section>

        <section>
            <h2 class="card-title">Hinweis zu Gesundheitsinhalten</h2>
            <p class="mt-2 text-ink2">Atemraum ist ein persönliches Hilfsmittel zur Selbstbeobachtung. Die Inhalte ersetzen keine ärztliche Beratung, Diagnose oder Behandlung. Bei gesundheitlichen Beschwerden wende dich bitte an dein Ärzteteam.</p>
        </section>

        <section>
            <h2 class="card-title">Verbraucherstreitbeilegung</h2>
            <p class="mt-2 text-ink2">Wir sind nicht bereit oder verpflichtet, an Streitbeilegungsverfahren vor einer Verbraucherschlichtungsstelle teilzunehmen.</p>
        </section>

        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : url('/') }}" class="link-pri"><x-app-icon name="back" size="20"/> Zurück</a>
    </article>
</x-guest-layout>
