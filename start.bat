@echo off
REM ============================================================
REM  Atemraum - lokale Entwicklung starten (PHP-Server + Vite)
REM  App: http://localhost:8111  (Vite: Port 6800)
REM ============================================================
setlocal
cd /d "%~dp0"

set APP_PORT=8111

if not exist vendor (
    echo [Atemraum] Installiere PHP-Abhaengigkeiten ...
    call composer install
)
if not exist node_modules (
    echo [Atemraum] Installiere Node-Abhaengigkeiten ...
    call npm install
)
if not exist .env (
    copy .env.example .env >nul
    php artisan key:generate
)
if not exist database\database.sqlite (
    type nul > database\database.sqlite
)

php artisan migrate --force

netstat -ano | findstr /R /C:":%APP_PORT%  *0\.0\.0\.0:0 " /C:":%APP_PORT%  *\[::\]:0 " >nul
if %errorlevel%==0 (
    echo [Atemraum] Port %APP_PORT% ist bereits belegt. Bitte zuerst stop.bat ausfuehren.
    pause
    exit /b 1
)

start "Atemraum Vite" cmd /k npm run dev
start "Atemraum PHP" cmd /k php artisan serve --host=127.0.0.1 --port=%APP_PORT%

timeout /t 3 /nobreak >nul
start "" http://localhost:%APP_PORT%

echo [Atemraum] Laeuft auf http://localhost:%APP_PORT%  (Beenden mit stop.bat)
endlocal
