# Atemraum

Ruhige, druckfreie Begleitung beim sanften Reduzieren des Rauchens – mit rauchfreien Inseln, Aufschiebe-Timer, Atem-Reset, Vital-Check-in 50+ und Wunsch-Töpfen. Laravel 12 · Blade · Alpine.js · Tailwind · PWA.

## Schnellstart (Windows)

```powershell
.\start.bat
```

Öffnet die App unter **http://localhost:8111** (PHP-Server + Vite). Beenden mit `stop.bat`.

Beim ersten Start installiert `start.bat` die Abhängigkeiten, legt `.env` und die SQLite-Datenbank an und migriert. Demo-Daten:

```powershell
php artisan migrate:fresh --seed
```

Login: `demo@atemraum.test` / `atemraum-demo` (nur für die lokale Entwicklung).

## Bereiche

| Bereich | Inhalt |
|---|---|
| **Heute** | Tages-Korridor mit Puffer an schweren Tagen, „Rauchfreier Tag“, Rauchfreie Insel live, Zeitfenster-Status, Aufschiebe-Timer (5/10 Min.), Atem-Reset (60–180 s), 1-Tap „Zigarette eintragen“ mit optionalem Auslöser/Intensität und Rückgängig, Mini-Check-in, Wunsch-Topf |
| **Radar** | Zeit bis zur ersten Zigarette (8 Wochen), rauchfreie Tage, Tagesband von gestern, Heatmap (7 Tage × Zeitfenster), Auslöser-Verteilung (30 Tage) |
| **Vital 50+** | Verlauf Schlaf/Energie/Atemgefühl (14/30 Tage), Regeneration, Blutdruck & Ruhepuls (optional), Vorsorge-Termine, Fragen an das Ärzteteam |
| **Ziele** | Ausgangspunkt (Zigaretten/Tag, Preis, Packungsgröße, Aufstehzeit), Tageslimit mit sanftem Vorschlag, rauchfreie Zeitfenster, Darstellung Hell/Dunkel, Wunsch-Töpfe mit Priorität |
| **Konto** | Name/E-Mail, Passwort ändern, Abmelden, Konto löschen; dazu Login, Registrierung, Passwort vergessen/zurücksetzen |

## Entwicklung

```powershell
php artisan test
```

```powershell
./vendor/bin/phpstan analyse --memory-limit=1G
```

```powershell
./vendor/bin/pint
```

```powershell
npm run build
```

## Deployment

`deploy.sh` (Bash, z. B. per Git Bash/WSL) prüft Tests und Code-Stil, baut die Assets, überträgt per `rsync` und führt auf dem Server `composer install`, Migrationen und Caches aus. Konfiguration über `.deploy.env`:

```
DEPLOY_HOST=ssh-user@example.netcup.net
DEPLOY_PATH=/pfad/zur/app
DEPLOY_PHP=php
```

Der Webroot der Domain muss auf `…/public` zeigen. Vor dem Go-Live die `LEGAL_*`-Werte in der `.env` (Impressum/Datenschutz) und `MAIL_*` (für „Passwort vergessen“) setzen.

Projektregeln: siehe [CLAUDE.md](CLAUDE.md).

---

## Hinweise (aus der ursprünglichen README)

### Profi-Tipp für Laravel-Entwickler: "Laravel Boost MCP"

Um Claude Code noch mächtiger im Umgang mit Ihrer Datenbank zu machen, empfiehlt sich die Installation des Open-Source-Pakets `laravel/boost` via Composer im Projekt:

```bash
composer require laravel/boost --dev
```

#### Dieses Paket registriert sich als sogenannter Model Context Protocol (MCP) Server. Dadurch kann Claude Code direkt mit den Internals Ihrer Laravel-App interagieren. Claude kann dann

- Live Ihre echte lokale Datenbank-Struktur abfragen (ohne die Dateien lesen zu müssen).
- Artisan Tinker-Befehle im Hintergrund ausführen, um Daten direkt zu prüfen.

#### Server start and stop script

- Mach im Projektordner eine start.bat, um den Server zu starten
- Mach im Projektordner eine stop.bat, um den Server zu soppen
