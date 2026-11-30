# Handoff: Atemraum – ruhige Gesundheits- & Ausschleich-App

## Overview
„Atemraum“ begleitet eine Frau ab 50 beim **sanften Reduzieren** des Rauchens (kein „Alles oder nichts“). Kernideen: rauchfreie Zeitfenster („Inseln“) schaffen, Verlangen aufschieben, Stress mit Atemübungen regulieren, Vitalwerte und Vorsorge im Blick behalten, Sparziele („Wunsch-Töpfe“) füllen.

**Haltung (verbindlich für UI und Copy):** kein erhobener Zeigefinger, **kein Alarm-Rot**, keine „Streaks“, die brechen. Überschreitungen erscheinen neutral (Grau), schwere Tage öffnen einen sanften Puffer. Jede kleine Reduktion, jede verschobene Zigarette und jede rauchfreie Spanne wird positiv gezählt.

Vier Hauptbereiche: **Heute · Radar · Vital 50+ · Ziele**. Primär Smartphone (390 px), skaliert auf Tablet (768 px) und Desktop (1280 px). Dark-Mode ist Standard, Light-Mode ist gleichwertig.

## About the Design Files
Die Dateien in `design_reference/` sind **Design-Referenzen in HTML** – Prototypen, die Aussehen und Verhalten zeigen, **kein Produktionscode zum Kopieren**. Aufgabe: die Designs in der Zielumgebung (React, Vue, SwiftUI, Flutter, native …) mit deren etablierten Mustern und Bibliotheken **neu aufbauen**. Existiert noch keine Umgebung, ein passendes Framework wählen (empfohlen: React/Next oder SvelteKit als PWA, da Smartphone-first und offlinefähig sinnvoll).

Die HTML-Dateien sind „Design Components“ (`.dc.html`) und laufen im Browser, benötigen aber die mitgelieferte `support.js`. Zum Anschauen: `Atemraum.dc.html` im Browser öffnen (Übersicht mit drei bedienbaren Geräterahmen + Design-System). `AtemraumApp.dc.html` ist die eigentliche App und passt ihr Layout an die Fensterbreite an.

## Fidelity
**High-fidelity (hifi).** Farben, Typografie, Abstände, Zustände und Interaktionen sind final gemeint. Pixelnah nachbauen; die Werte unten sind maßgeblich.

## Screenshots
Alle in `screenshots/` (2× PNG, Dark-Mode, sofern nicht anders genannt). Langseiten sind vollständig (nicht abgeschnitten) aufgenommen.

| Datei | Inhalt |
|---|---|
| `00-overview-frames.png` | Übersicht: Smartphone, Tablet, Desktop |
| `01-phone-dark-heute.png` | Heute (Smartphone, komplett) |
| `03-phone-dark-radar.png` | Radar |
| `04-phone-dark-vital.png` | Vital 50+ |
| `05-phone-dark-ziele.png` | Ziele & Einstellungen |
| `06-phone-dark-aufschieben-timer.png` | Aufschiebe-Timer (Overlay) |
| `07-phone-dark-eintragen-sheet.png` | „Zigarette eintragen“ Bottom-Sheet |
| `08-phone-dark-atem-reset.png` | Atem-Reset läuft (Einatmen-Phase) |
| `09-phone-light-heute.png`, `10-phone-light-radar.png` | Light-Mode Smartphone |
| `11-tablet-dark-heute.png` | Tablet, 2-Spalten-Karten |
| `12`–`15-desktop-dark-*.png` | Desktop: Heute, Radar, Vital, Ziele (Seitenleiste) |
| `16-desktop-light-heute.png` | Desktop Light-Mode |
| `17-design-system.png` | Farb-/Typo-/Abstands-Tafel |

## Design Tokens

### Farben
| Token | Dark (Standard) | Light | Verwendung |
|---|---|---|---|
| `bg` | `#222629` | `#F4F6F1` | App-Hintergrund |
| `surface` | `#2B3033` | `#FFFFFF` | Karten, Sheets, Navigation |
| `surface2` | `#33383B` | `#ECEFE7` | Kacheln in Karten, Segment-Hintergrund, Sidebar-Schalter |
| `line` | `#3C4145` | `#DCE0D5` | Karten-/Trennlinien |
| `track` | `#474B4F` | `#DDE1D6` | Fortschrittsschienen |
| `text` | `#ECEFEA` | `#222629` | Haupttext |
| `text2` | `#A9AEB0` | `#474B4F` | Sekundärtext, Labels |
| `pri` | `#86C232` | `#587E2B` | Rauchfrei, Atmen, Fortschritt, Hauptbutton-Fläche, aktive Navigation |
| `priDeep` | `#61892F` | `#61892F` | ältere Balken, tiefe Akzentflächen |
| `onPri` | `#1B1F22` | `#FFFFFF` | Text/Icon auf `pri`-Fläche |
| `priSoft` | `#323F2A` | `#E6EEDA` | Badges, aktive Chips, unterstützende Flächen |
| `acc` | `#8E9396` | `#6B6E70` | Neutrale Zähler/Einträge: Überschreitungs-Segment, Zigaretten-Ticks, Trigger-Spitzenbalken |
| `accText` | `#B4B9BB` | `#474B4F` | Text auf `accSoft` |
| `accSoft` | `#363A3D` | `#ECEEEC` | „Zigarette eintragen“-Button |
| `sage` | `#7F8486` | `#6B6E70` | Rahmen interaktiver Elemente (≥3:1) |
| `scrim` | `rgba(12,14,15,.7)` | `rgba(34,38,41,.45)` | Hintergrund hinter Sheets |

Vorgegebene Basis-Palette des Auftraggebers: `#61892F`, `#86C232`, `#222629`, `#474B4F`, `#6B6E70`. Abgeleitet (Kontrast): Light-`pri` `#587E2B` (weißer Text ≥ 4,5:1), hellere Grautöne für Sekundärtext/Rahmen im Dark-Mode. **Kein Rot, keine Warnfarben.**

Heatmap (Radar): Basis `rgb(196,201,203)` (Dark) / `rgb(71,75,79)` (Light), Alpha je Stufe 0–4: `.06 .16 .30 .55 .80`; Zahl steht zusätzlich in der Zelle. Textfarbe Dark: ab Stufe 3 `#14181A`, sonst `text`; Light: ab Stufe 4 `#FFFFFF`, sonst `text`.

### Typografie
Familie: `"Atkinson Hyperlegible", "Source Sans 3", "Segoe UI", system-ui, sans-serif` – **lokal/selbst gehostet** (WOFF2 einbinden, kein Google-Font-CDN). Ziffern überall `font-variant-numeric: tabular-nums`.

| Rolle | Größe / Gewicht | Zusatz |
|---|---|---|
| Seitentitel (h1) | 30 (Phone) / 34 px · 600 | line-height 1.15, letter-spacing −0.015em |
| Zähler „4 / 8“ | 54 px · 300 (Limit 28 px · 300, „heute“ 18 px) | letter-spacing −0.02em |
| Timer-Ziffern | 58 px · 300 | Atem-Rest 40 px · 300 |
| Kartentitel (h2) | 19 px · 600 | |
| Wunsch-Topf-Titel | 22 px · 600 | |
| Rauchfrei-Spanne | 22 px · 600 | |
| Button primär | 19–21 px · 600 | |
| Fließtext | 16 px · 400/600 | line-height 1.45 |
| Hinweise/Labels | 14–15 px | nie kleiner als 14 px |
| Navigations-Label | 14 px · 600 aktiv / 500 | |

### Abstände, Radien, Schatten
- Skala: 4 · 8 · 12 · 16 · 20 · 24 · 32 · 40.
- Seiten-Padding: 16 (Phone) / 28 (Tablet) / 40 (Desktop). Maximale Inhaltsbreite: 600 / 768 / 1040. Kartenabstand: 16 (Phone) / 20.
- Karten: Padding 22 (Aktionskarte 18), Radius **22**, 1 px `line`, Schatten Dark `0 1px 2px rgba(0,0,0,.35), 0 8px 24px rgba(0,0,0,.25)`, Light `0 1px 2px rgba(34,38,41,.05), 0 8px 24px rgba(34,38,41,.07)`.
- Radien: Buttons/Chips 14, Aktionskacheln 18, Karten 22, Sheets 28, Pillen 999, Fortschrittsbalken voll gerundet.
- Touch-Ziele: mindestens 44 px; Hauptaktionen 60–64 px; Check-in-Zahlen 48 px hoch; Nav-Items ≥ 60 px.
- Fokus: `outline: 3px solid var(--pri)`, `outline-offset: 2px` (auf `pri`-Flächen `var(--text)`).

## Responsive Verhalten
Gerät aus Fensterbreite: **< 700 Phone, < 1024 Tablet, sonst Desktop** (in der App-Logik; in Produktion per Breakpoints/Container-Queries).

- **Phone (390):** einspaltig, **Tab-Leiste unten** (4 Items, Icon in 60×32-Pille + Label darunter, ≥ 60 px hoch, 8 px Padding, Safe-Area unten). Statusleiste im Mockup nur Rahmen-Deko.
- **Tablet (768):** Inhalt zentriert (max 768), **2-Spalten-Karten**, Tab-Leiste bleibt unten (max 560 breit zentriert).
- **Desktop (1280):** **Seitenleiste 248 px** (Logo „Atemraum“, 4 Nav-Items à 52 px, unten „Darstellung“-Umschalter Dunkel/Hell), Inhalt max 1040, 2-Spalten-Raster; die beiden Schalter („Schwerer Tag“, „Rauchfreier Tag“) stehen rechts neben der Begrüßung (max 460 breit).
- Kartenraster überall: `display:grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 330px), 1fr)); gap: 16–20px; align-items:start`. Breite Karten (Vital „Verlauf“, Ziele „Wunsch-Töpfe“) spannen `grid-column: 1 / -1`.
- Overlays: Phone = Bottom-Sheet (Radius 28 oben, Griff 44×5), Tablet/Desktop = zentrierter Dialog (`min(92%, 520px)`, Radius 28). Vollbild-Overlays (Timer, Atem-Reset) mit Inhalt max 520 zentriert.
- **Keine nativen `alert()`/`confirm()`** – nur Sheets, Overlays, Inline-Bestätigungen und Toast.

## Screens / Views

### 1. Heute (Startbildschirm)
**Zweck:** Alltag mit 1-Tap-Aktionen.
**Aufbau (Phone, von oben):**
1. **Kopfzeile:** Datum (`de-DE`, „Montag, 30. November“, 16 px `text2`) + **Modus-Badge** (Pille 32 px hoch, Punkt 8 px, 15 px/600) und darunter Begrüßung h1 („Guten Morgen“ < 11 Uhr, „Guten Tag“ < 17 Uhr, sonst „Guten Abend“).
   - Badge-Zustände: „Sanfte Reduktion“ (`priSoft`/`pri`), „Schwerer Tag · Puffer“ (`surface2`/`text`), „Rauchfreier Tag“ bzw. „Rauchfreier Tag · Puffer“ (`pri`/`onPri`).
2. **Zwei Schalter-Kacheln** (Grid 2 Spalten, gap 12, min-Höhe 72, Radius 18, Padding 13/14): **„Schwerer Tag“** (Sub: „Weniger Druck heute“) und **„Rauchfreier Tag“** (Sub: „Mein Ziel für heute“). Rechts oben ein 28-px-Kreis (leer = aus; gefüllt `pri` mit Haken = an). An: Hintergrund `priSoft`, Rahmen `pri`. `role="switch"`, `aria-checked`. Beim Umschalten erscheint ein Toast („Sanfter Puffer aktiv – heute zählt jeder kleine Schritt.“ / „Rauchfreier Tag gestartet. Du schaffst das in deinem Tempo.“).
3. **Status-Karte „Tages-Korridor & Rauchfreie Insel“:**
   - Overline „Tages-Korridor“ (links) und „Ziel 8“ (rechts; bei Puffer „Ziel 8 · Puffer bis 10“).
   - Großer Zähler `4 / 8 heute`.
   - **Fortschrittsbalken** 14 px, Radius 7: `pri` bis `min(count, limit)`, Rest-Track `track`; Puffer-Zone (nur bei „Schwerer Tag“, +2) als diagonal gestreifter Bereich (`sage`, 55 % Deckkraft); Zählung über das Limit hinaus in `acc` (neutrales Grau) – **nie Rot**. Balkenskala = `limit + puffer`.
   - Meldung (16 px, `text2`): `< limit`: „Noch N im Korridor – du bestimmst das Tempo.“; `= limit`: „Korridor erreicht. Ein kurzer Aufschub kann jetzt gut tun.“; `> limit`: „Heute etwas mehr – das ist okay. Morgen ist ein neuer Tag.“; mit Puffer: „Sanfter Puffer aktiv: bis zu N sind heute in Ordnung.“ bzw. „Schwerer Tag – du machst das gut. Der Puffer ist für dich da.“
   - **Rauchfreier Tag aktiv:** ersetzt den Zähler durch „Rauchfreier Tag aktiv“ (30 px/600, `pri`), Balken = Tagesfortschritt `(Stunde − 6) / 16` (min 3 %), Text „Schon X % des Tages geschafft – Schritt für Schritt.“
   - **Positiv-Zähler** (Pillen `priSoft`/`pri`, 34 px hoch): „N aufgeschoben“, „N Atem-Reset“.
   - Trennlinie, dann **Rauchfreie Insel:** 68-px-Ring (`conic-gradient`, Fortschritt zum nächsten Etappenziel, Innenpunkt 14 px `pri`), Label „Rauchfreie Insel“, **„Seit 2 Std. 15 Min. rauchfrei“** (22 px/600, live berechnet), darunter „Vormittags-Insel aktiv bis 12:00“. Inselname nach Uhrzeit: Morgen-Insel (<9), Vormittags- (<12), Nachmittags- (<17), Abend- (<22), Nacht-Insel; Ende = nächste volle Stunde, ≥ 30 Min. entfernt.
   - Kachel „Nächstes Etappenziel: 3 Std. 00 Min.“ (Ziele: 20 Min., 1, 2, 3, 4, 6, 8, 12, 24 Std.).
4. **Aktions-Karte:**
   - Titel „**Aufschieben (5 / 10 Min.)**“, Sub „Erst kurz durchatmen – danach entscheidest du neu.“
   - Zwei **Hauptbuttons** nebeneinander „5 Min.“ / „10 Min.“ (64 px hoch, Radius 18, `pri`/`onPri`, 21 px/600) – **1 Tap startet den Timer**.
   - **„Atem-Reset“** (64 px, `priSoft`, Text `pri`, Sub „60–180 Sek. · sanfte Atemübung“, Pfeil rechts) → öffnet Atem-Overlay.
   - **„Zigarette eintragen“** (64 px, `accSoft`, Rahmen `acc`, Text `accText`, Plus-Icon, Sub „Sofort – ohne Urteil, nur Überblick“) → loggt **sofort** und öffnet das Sheet.
5. **Mini-Check-in heute:** Titel + „1 = schwach · 5 = sehr gut“. Drei Zeilen **Schlaf / Energie / Atemgefühl**, je 5 Zahlen-Buttons (flex, min 44 breit, 48 hoch, Radius 14, 1.5 px `sage`; gewählt = `pri` gefüllt). Rechts neben dem Label ein Kurzhinweis zum gewählten Wert (z. B. „gut geschlafen“, vorher „Tippe zum Wählen“). Link „Verlauf in Vital 50+ ansehen →“ (48 px hoch, `pri`).
6. **Belohnung:** Overline „Wunsch-Topf“, Name des obersten Topfs (22 px/600), Balken 12 px, „126,40 € von 180,00 €“ + Prozent in `pri`; zwei Kacheln (`surface2`, Radius 16) „Heute gespart 4,51 €“ und „Zeit für dich (geschätzt) 6 Std. 40 Min.“; Link „Alle Wunsch-Töpfe →“.

**Overlay Aufschieben-Timer:** Vollbild (`bg`), „‹ Zurück“, Titel „Erst kurz durchatmen“ (28/600), „Danach entscheidest du neu.“, **250-px-Ring** (SVG r=90, Strich 10, `pri` auf `track`, Fortschritt per `stroke-dashoffset`, 1 s linear) mit `m:ss` (58/300) und „von 5:00“. Text: laufend „Du musst gerade nichts tun. Atme ruhig weiter – das Verlangen zieht vorbei.“ / abgelaufen „Zeit ist um – du hast dir Raum geschaffen. Wie entscheidest du jetzt?“ Zwei Buttons (immer sichtbar): **„Geschafft – Verlangen abgewehrt“** (primär, 64 px) und **„Trotzdem rauchen“** (Outline, 60 px). Kleiner Link „Demo: Timer vorspulen“ (nur Prototyp). „Geschafft“ → `aufgeschoben +1`, Toast „Geschafft – das Verlangen ist vorbei. Das zählt.“; „Trotzdem rauchen“ → Eintrag + Sheet mit Text „Kein Problem. Du hast dir Zeit genommen – und bleibst im Gespräch mit dir selbst.“ (kein Vorwurf).

**Overlay Atem-Reset:** Drei Schritte.
1. *Intro:* Titel, Beschreibung („4 Sek. einatmen, 6 Sek. ausatmen – mit einem kurzen Impuls für Nacken und Schultern.“), 3 konzentrische Kreise (Deko), Segment **60 / 120 / 180 Sek.** (52 px hoch), Button „Starten“.
2. *Läuft:* „Noch m:ss“ (40/300), **Atem-Kreis 280 px**: drei überlagerte Kreise `pri` (Deckkraft .13/.22/.40), Skalierung 0.56 → 1 beim **Einatmen (4 s)** und zurück beim **Ausatmen (6 s)**, `ease-in-out`, innere Ringe leicht verzögert (0/.12/.24 s) für Wellen-Eindruck; Label „Einatmen“/„Ausatmen“ (26/600). Karte „**Körper-Impuls**“ wechselt alle 20 s (Nacken: Schultern heben/fallen lassen · Kiefer lockern · Hände ausschütteln). „Beenden“ unten.
3. *Fertig:* großer Haken-Kreis `priSoft`, „Gut gemacht.“ / „Wie fühlt sich dein Atem jetzt an?“, drei Buttons „Ruhiger“ / „Unverändert“ / „Noch unruhig“. Danach Toast „Danke – dein Körper hat kurz Pause gemacht.“ Atem-Reset-Zähler +1 bei regulärem Ende.

**Sheet „Zigarette eintragen“:** Titel „Eingetragen“ mit Haken-Kreis (`accSoft`), Text je Kontext (Standard: „Du behältst den Überblick – mehr braucht es nicht.“; während „Rauchfreier Tag“: „Ein Ausrutscher beendet deinen rauchfreien Tag nicht. Du kannst jederzeit neu ansetzen.“). **Optional:** Auslöser-Chips (Stress · Kaffee / Routine · Pause · Langeweile · Geselligkeit; 48 px hoch, Mehrfachwahl nein, erneut tippen = abwählen) und Intensität (Leicht · Mittel · Stark). Buttons: **Fertig** (primär 60 px), „Überspringen“, „Rückgängig“ (nimmt den Eintrag zurück). Auslöser fließt in die Radar-Verteilung. Der Zähler/„seit rauchfrei“ wird sofort aktualisiert (nicht erst bei „Fertig“).

### 2. Radar
Titel „Radar“, Sub „Deine Muster – ohne Bewertung.“ Karten:
1. **Rauchfreie Inseln:** Kachel „Zeit bis zur ersten Zigarette am Morgen“ – **47 Min.** (38/300) mit Trend „↗ 29 Min. mehr als vor 8 Wochen“ und 8 Wochen-Mini-Balken (Werte 18, 22, 25, 31, 35, 38, 44, 47; aktueller Balken `pri`, ältere `priDeep`, Radius 6, max 56 px hoch). Zwei Kacheln (`priSoft`): „Rauchfreie Tage – 9 bisher geschafft“, „Längste Insel – 4 Std. 40 Min. gestern“.
2. **Gestern im Tagesband:** 64-px-Band (06–22 Uhr, `surface2`), grüne Inseln für Lücken ≥ 1,5 Std. (längste Insel `pri` gefüllt, andere `priSoft` mit Rahmen), Zigaretten als 4-px-Ticks in `acc`; Achse 6/10/14/18/22 Uhr; Legende; Satz „Längste Insel: 4 Std. 40 Min. am Nachmittag – stark.“ (Beispieldaten: 07:50, 09:40, 11:35, 13:10, 15:20, 20:00, 21:15).
3. **Wann das Verlangen kommt (Heatmap):** 7 Tage (Mo–So) × 6 Zeitfenster (6–9, 9–12, 12–15, 15–18, 18–21, 21–24), Zellen 40 px hoch, Radius 10, Zahl in der Zelle; Legende „seltener → häufiger“; Hinweisbox (`accSoft`): „Am häufigsten meldet sich das Verlangen nachmittags (15–18 Uhr). Gut zu wissen – dort lohnt sich ein Plan.“
4. **Auslöser:** Verteilung (Stress 34, Kaffee/Routine 27, Pause 18, Langeweile 12, Geselligkeit 9 % – Startwerte, werden durch Einträge verschoben); häufigster Balken in `acc`, andere `sage`; darunter Satz mit Tipp je Top-Auslöser und Button „Atem-Reset ausprobieren“.

### 3. Vital 50+
Titel „Vital 50+“, Sub „Wie dein Körper sich erholt – und was ansteht.“
1. **Verlauf** (volle Breite): Segment „14 Tage / 30 Tage“; Serien-Chips **Schlaf** (`pri`, durchgezogen), **Energie** (`acc`, durchgezogen), **Atemgefühl** (`text2`, gestrichelt) – je Chip mit „Ø 3,9“; an/aus per Tippen (`aria-pressed`). Liniendiagramm Skala 1–5 (Gitter bei 1/3/5), 190 px hoch, Linie 2.5 px, Endpunkt-Marker; Achse „vor N Tagen … heute“; Hinweis „Alle drei Linien zeigen leicht nach oben. Kleine Schwankungen sind normal – der Trend zählt.“ Unterscheidung nie nur über Farbe (Linienstil + Chip).
2. **Regeneration:** „Aktuelle Insel: …“, drei Meilensteine mit Haken-Kreis, Fortschrittsbalken und „erreicht“ / „noch X“: **20 Min.** Puls und Blutdruck beruhigen sich · **12 Std.** Kohlenmonoxid im Blut normalisiert sich · **24 Std.** Herz und Kreislauf werden entlastet. Fußnote „Allgemeine Orientierung für rauchfreie Spannen – kein medizinischer Rat.“ (**Texte fachlich prüfen lassen.**)
3. **Blutdruck & Ruhepuls (optional):** Schalter (60×48 Ziel, Knopf 52×32) blendet Kacheln ein/aus: „128 / 82 mmHg“ (Sparkline sys durchgezogen `acc`, dia gestrichelt `text2`), „68 Schläge pro Minute“ (`pri`). Hinweis „Diese Werte dienen deinem Überblick, nicht der Diagnose. Besprich sie mit deinem Ärzteteam.“ *(Eingabe der Werte ist noch nicht gestaltet.)*
4. **Vorsorge:** Zeilen (`surface2`, min 68 hoch): Lunge (Lungenfunktionstest · Hausarzt – „Termin 12. Jan.“), Herz-Kreislauf (Blutdruck-Check & EKG – „Termin 3. Feb.“), Blutbild (Letzte Kontrolle am 14. Okt. – „Erledigt“), Zahnarzt (Kontrolle inkl. Mundschleimhaut – „Erinnerung setzen“ → wird zu „Erinnerung gesetzt“, Toast). Status-Button 44 px hoch.
5. **Fragen an das Ärzteteam:** Checkliste (44-px-Checkbox, erledigt = Haken + durchgestrichen), Eingabefeld „Neue Frage notieren …“ (48 px) + „Hinzufügen“ (Enter funktioniert auch).

### 4. Ziele & Einstellungen
Titel „Ziele & Einstellungen“, Sub „Du bestimmst das Tempo. Alles lässt sich jederzeit ändern.“
1. **Mein Ausgangspunkt:** Stepper (− Wert +, Buttons 44×44, Radius 14): Zigaretten pro Tag früher (15; 1–40), Packungspreis (8,20 €; Schritt 0,10), Stück pro Packung (20; 10–30); Info „Eine Zigarette kostet dich ca. 0,41 €“ (= Preis / Stück).
2. **Tageslimit:** Zahl 52/300 + Stepper (48 px, max = Ausgangswert, min 1); Vorschlagsbox (`priSoft`): „Vorschlag für nächste Woche: 7 pro Tag. Nur, wenn es sich gut anfühlt.“ [Übernehmen] [Nicht jetzt]; Hinweis „An schweren Tagen gibt es einen sanften Puffer von +2 – ohne schlechtes Gewissen.“
3. **Rauchfreie Zeitfenster:** Zeilen mit Schalter: „Morgens nach dem Aufstehen“ (Erste 30 Minuten · täglich, an), „Vormittags“ (09:00–12:00 · Mo–Fr, an), „Abends ab 20:00“ (bis zum Schlafengehen, aus). *(Neues Fenster anlegen ist noch nicht gestaltet.)*
4. **Darstellung:** Segment **Dunkel / Hell** (Dunkel Standard; Hinweis „Dunkel ist voreingestellt – schonend für die Augen am Abend.“). Auf Desktop zusätzlich in der Sidebar.
5. **Wunsch-Töpfe** (volle Breite): Karten (`surface2`, Radius 18) mit Name, „Aktiv“-Badge beim obersten, ▲▼-Buttons (44×44) zum **Priorisieren**, Balken, „126,40 € von 180,00 €“ + %. Beispiele: Wellness-Auszeit 126,40/180 · Neue Wanderschuhe 45/120 · Wochenende an der Ostsee 60/350. Der oberste Topf ist „Aktiv“ und erscheint auf Heute. Button gestrichelt „Neuen Wunsch-Topf anlegen“ → Sheet mit Namensfeld, Zielbetrag-Stepper (±10 €) und „Topf anlegen“ (inaktiv/40 % Deckkraft bis ein Name da ist).

## Interactions & Behavior
- **Navigation:** 4 Tabs, Wechsel setzt den Scroll auf 0. Aktiv: `pri` + `priSoft`-Pille (Tab-Leiste) bzw. `priSoft`-Hintergrund (Sidebar).
- **Overlays schließen** mit Zurück/Schließen, Klick auf Scrim, `Esc`.
- **Toast:** unten (Phone 92 px über Rand, Desktop 28), max 440 breit, invertiert (`text` auf `bg`), 4,2 s sichtbar, `role="status"`.
- **Transitions:** Atem-Kreis wie beschrieben; Timer-Ring 1 s linear; sonst keine Bewegung (kein Pop-in, kein Shake). `prefers-reduced-motion` respektieren (Atem-Kreis dann nur Text/Deckkraft wechseln).
- **Hover/Active:** Buttons dezent aufhellen (Light: abdunkeln), Fokus-Ring siehe Tokens.
- **Fehler-/Leerzustände:** Es gibt keine Fehlermeldungen in Rot. Validierung (z. B. leerer Topfname) = Button abgeblendet, kein Fehlertext nötig.
- **Texte:** deutschsprachig, Du-Ansprache, ruhig und sachlich („Noch 4 im Korridor“, „Das zählt.“, „Gut zu wissen“). Keine Warnungen, kein „Du hast versagt“.

## State Management
Zentrale Zustände (Prototyp: lokaler Komponenten-State; Produktion: persistiert, z. B. lokal + optional Sync):
- `tab`, `theme` (`dark` | `light`, Standard `dark`)
- Heute: `schwerTag`, `rauchfreierTag`, `count` (heute), `limit`, `postponed`, `resets`, `lastCigAt` (Zeitstempel; „seit rauchfrei“ = jetzt − lastCigAt, Minuten), `prevLastCigAt` (für „Rückgängig“)
- Check-in: `{ sleep, energy, breath }` 1–5 oder leer
- Triggers: Zähler je `stress | kaffee | pause | langeweile | gesellig`
- Timer: `timerEnd`, `timerTotal` (300/600 s); Atem: `breathStep` (`intro|run|done`), `breathDur` (60/120/180), `breathEnd`, Phase (`in|out`, per Timeout 4 s / 6 s getaktet)
- Log-Sheet: `logTrigger`, `logIntensity`
- Vital: `range` (14/30), aktive Serien, `showBP`, Vorsorge-Liste, Notizen
- Ziele: `base { cigsPerDay, packPrice, packSize }`, `limit`, Zeitfenster-Liste (an/aus), Töpfe (Reihenfolge = Priorität)
- Ticker: 1-s-Takt aktualisiert „jetzt“ (Timer, rauchfrei-Spanne, Atem-Restzeit).

**Berechnungen:** Preis je Zigarette = `packPrice / packSize`; „Heute gespart“ = `max(0, baseline − count) × Preis`; „Zeit für dich“ = **5 Min. je ausgelassener Zigarette** (Beispiel: 80 → 6 Std. 40 Min.); Korridor-Skala = `limit + (schwerTag ? 2 : 0)`; Etappenziel-Ring = `min(1, Minuten / 180) × 360°`.

**Datenquellen:** Im Prototyp sind Radar-/Vital-Werte Beispieldaten (Funktionen für 30 Tage Schlaf/Energie/Atem/Blutdruck/Puls). In Produktion aus Einträgen berechnen; Auswertungen „Zeit bis zur ersten Zigarette“, Heatmap, Tagesband und Trigger-Verteilung benötigen Zeitstempel je Eintrag.

## Accessibility
- Text ≥ 4,5:1 (Dark-`pri` auf Karten ≈ 6:1, Light-`pri` mit Weiß ≈ 4,7:1); Rahmen interaktiver Elemente ≥ 3:1 (`sage`).
- Zustände nie nur über Farbe (Haken, Zahl in Heatmap, Linienstil, Text).
- Schalter mit `role="switch"` + `aria-checked`; Chips `aria-pressed`; Checkboxen `role="checkbox"`; Sheets `role="dialog"`; Toast `role="status"`; Icon-Buttons mit `aria-label`.
- Touch-Ziele ≥ 44 px.

## Assets
Keine Bilder. Icons sind einfache Strichicons (24×24 viewBox, Strich 1.8–2.2, runde Enden), im Prototyp als SVG-Pfade: Heute (Sonne), Radar (konzentrische Kreise), Vital (Puls-Linie), Ziele (Flagge), Pfeil, Plus, Minus, Chevrons, Haken. In Produktion durch das Icon-Set der Codebasis ersetzen (Lucide/Phosphor-Strich-Stil passt). Logo: Ring mit gefülltem Punkt + Wortmarke „Atemraum“ (Platzhalter). Die Gerätrahmen (Telefon/Tablet/Browser) und Statusleiste im Mockup sind nur Präsentation.

## Files
`design_reference/`
- `Atemraum.dc.html` – Präsentationsseite: Übersicht (drei bedienbare Geräte) + Design-System-Tafel; Tweaks: Theme, Ein-/Ausatem-Dauer
- `AtemraumApp.dc.html` – die App (alle Screens, Overlays, Logik); Props: `device` (auto/phone/tablet/desktop), `theme`, `statusbar`, `inhale`, `exhale`
- `support.js` – Laufzeit für die `.dc.html`-Dateien (nur zum Ansehen der Referenz)

Tipp für die Umsetzung: Komponenten vorschlagen – `AppShell` (Nav: BottomTabs/Sidebar), `Card`, `ProgressBar`, `Ring`, `Chip`/`SegmentedControl`, `Switch`, `Stepper`, `Sheet`/`Dialog`, `Toast`, `BreathCircle`, `LineChart`, `Heatmap`, `DayBand`; Tokens als CSS-Variablen (`--bg`, `--surface`, …) mit `[data-theme="dark|light"]`.
