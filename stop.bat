@echo off
REM ============================================================
REM  Atemraum - lokale Entwicklung beenden (PHP-Server + Vite)
REM ============================================================
setlocal
cd /d "%~dp0"

taskkill /FI "WINDOWTITLE eq Atemraum PHP*" /T /F >nul 2>&1
taskkill /FI "WINDOWTITLE eq Atemraum Vite*" /T /F >nul 2>&1

REM Falls die Fenster bereits geschlossen wurden: Prozesse ueber die Ports beenden
powershell -NoProfile -Command "Get-NetTCPConnection -LocalPort 8111,6800 -State Listen -ErrorAction SilentlyContinue | ForEach-Object { Stop-Process -Id $_.OwningProcess -Force -ErrorAction SilentlyContinue }"

REM Vite-Hot-Datei entfernen, damit Laravel wieder die gebauten Assets nutzt
if exist public\hot del /q public\hot

echo [Atemraum] Gestoppt.
endlocal
