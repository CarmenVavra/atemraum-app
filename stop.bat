@echo off
REM ============================================================
REM  Atemraum - lokale Entwicklung beenden (PHP-Server + Vite)
REM ============================================================
setlocal
cd /d "%~dp0"

taskkill /FI "WINDOWTITLE eq Atemraum PHP*" /T /F >nul 2>&1
taskkill /FI "WINDOWTITLE eq Atemraum Vite*" /T /F >nul 2>&1

REM Falls die Fenster bereits geschlossen wurden: Prozesse ueber die Ports beenden
for /f "tokens=5" %%a in ('netstat -ano ^| findstr ":8111 " ^| findstr LISTENING') do taskkill /PID %%a /T /F >nul 2>&1
for /f "tokens=5" %%a in ('netstat -ano ^| findstr ":5173 " ^| findstr LISTENING') do taskkill /PID %%a /T /F >nul 2>&1

REM Vite-Hot-Datei entfernen, damit Laravel wieder die gebauten Assets nutzt
if exist public\hot del /q public\hot

echo [Atemraum] Gestoppt.
endlocal
