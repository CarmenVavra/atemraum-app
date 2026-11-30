<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="description" content="Atemraum – ruhige Begleitung beim sanften Reduzieren: rauchfreie Inseln, Atem-Reset, Vitalwerte 50+ und Wunsch-Töpfe.">
<title>{{ isset($title) && $title ? $title.' · ' : '' }}Atemraum</title>

{{-- PWA --}}
<link rel="manifest" href="/manifest.json">
<meta name="theme-color" content="#222629">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="Atemraum">
<link rel="icon" type="image/svg+xml" href="/app-icons/favicon.svg">
<link rel="icon" type="image/png" sizes="32x32" href="/app-icons/favicon-32.png">
<link rel="apple-touch-icon" href="/app-icons/apple-touch-icon.png">

{{-- Schrift lokal (keine externen Font-Server) --}}
<link rel="preload" href="/fonts/atkinson-hyperlegible-next-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>

@vite(['resources/css/app.css', 'resources/js/app.js'])
