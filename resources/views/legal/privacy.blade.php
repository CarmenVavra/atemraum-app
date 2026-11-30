<x-guest-layout title="Datenschutz">
    {{-- LEGAL: Vorlage – Angaben aus config/legal.php (.env LEGAL_*). Vor Go-Live rechtlich prüfen lassen. --}}
    <article class="space-y-5">
        <h1 class="text-[28px] font-semibold">Datenschutzerklärung</h1>

        <section>
            <h2 class="card-title">1. Verantwortliche Person</h2>
            <p class="mt-2">
                {{ $legal['name'] }}<br>
                @if(filled($legal['address']))
                    {{ $legal['address'] }}<br>
                @endif
                {{ $legal['zip_city'] }}, {{ $legal['country'] }}<br>
                E-Mail: <a href="mailto:{{ $legal['email'] }}" class="link-pri">{{ $legal['email'] }}</a>
            </p>
            <p class="mt-2 text-ink2">Atemraum wird als privates, nicht kommerzielles Projekt betrieben.</p>
        </section>

        <section>
            <h2 class="card-title">2. Welche Daten verarbeitet werden</h2>
            <ul class="mt-2 list-disc space-y-1 pl-5">
                <li><strong>Kontodaten:</strong> Name, E-Mail-Adresse, Passwort (nur verschlüsselt als Hash gespeichert).</li>
                <li><strong>Deine Einträge:</strong> Zeitpunkte gerauchter, abgewehrter oder aufgeschobener Zigaretten, optional Auslöser und Intensität, Atem-Reset-Sitzungen, Tagesstatus, Ziele, Zeitfenster und Wunsch-Töpfe.</li>
                <li><strong>Gesundheitsdaten (Art. 9 DSGVO):</strong> freiwillige Angaben zu Schlaf, Energie, Atemgefühl, Blutdruck, Ruhepuls, Vorsorgeterminen und Fragen an dein Ärzteteam.</li>
                <li><strong>Technische Daten:</strong> IP-Adresse und Zeitpunkt des Zugriffs in Server-Logdateien des Hosters; ein Sitzungs-Cookie und ein CSRF-Schutz-Cookie.</li>
            </ul>
        </section>

        <section>
            <h2 class="card-title">3. Zweck und Rechtsgrundlage</h2>
            <p class="mt-2">Ich verarbeite deine Daten ausschließlich, um dir die Funktionen von Atemraum bereitzustellen (Art. 6 Abs. 1 lit. b DSGVO). Gesundheitsdaten verarbeite ich nur auf Grundlage deiner ausdrücklichen Einwilligung (Art. 9 Abs. 2 lit. a DSGVO), die du durch das freiwillige Eintragen erteilst und jederzeit widerrufen kannst, indem du die Einträge bzw. dein Konto löschst. Server-Logdateien dienen der Sicherheit des Betriebs (Art. 6 Abs. 1 lit. f DSGVO).</p>
        </section>

        <section>
            <h2 class="card-title">4. Keine Weitergabe, kein Tracking</h2>
            <p class="mt-2">Atemraum verwendet keine Analyse- oder Tracking-Dienste und keine Werbung. Schriften werden lokal vom eigenen Server geladen – es werden keine Daten an Google oder andere Font-Anbieter übertragen. Deine Daten werden nicht verkauft oder an Dritte weitergegeben.</p>
        </section>

        <section>
            <h2 class="card-title">5. Hosting</h2>
            <p class="mt-2">Die App wird gehostet bei: {{ $legal['hoster'] }}. Mit dem Hoster besteht ein Vertrag zur Auftragsverarbeitung (Art. 28 DSGVO).</p>
        </section>

        <section>
            <h2 class="card-title">6. Cookies & Offline-Speicher</h2>
            <p class="mt-2">Atemraum setzt nur technisch notwendige Cookies (Sitzung, CSRF-Schutz). Für die Nutzung als App (PWA) legt dein Browser einen Zwischenspeicher für Programmdateien an; persönliche Einträge werden dort nicht dauerhaft abgelegt.</p>
        </section>

        <section>
            <h2 class="card-title">7. Speicherdauer</h2>
            <p class="mt-2">Deine Daten werden gespeichert, solange dein Konto besteht. Wenn du dein Konto unter „Konto“ löschst, werden alle zugehörigen Daten unverzüglich entfernt. Server-Logdateien werden vom Hoster nach kurzer Zeit automatisch gelöscht.</p>
        </section>

        <section>
            <h2 class="card-title">8. Deine Rechte</h2>
            <p class="mt-2">Du hast das Recht auf Auskunft, Berichtigung, Löschung, Einschränkung der Verarbeitung, Datenübertragbarkeit und Widerspruch (Art. 15–21 DSGVO) sowie das Recht, eine erteilte Einwilligung jederzeit zu widerrufen. Außerdem kannst du dich bei einer Datenschutz-Aufsichtsbehörde beschweren.</p>
        </section>

        <p class="text-[14px] text-ink2">Stand: {{ now()->locale('de')->translatedFormat('F Y') }}</p>

        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : url('/') }}" class="link-pri"><x-app-icon name="back" size="20"/> Zurück</a>
    </article>
</x-guest-layout>
