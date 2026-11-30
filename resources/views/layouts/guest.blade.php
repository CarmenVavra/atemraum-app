<!DOCTYPE html>
<html lang="de" data-theme="dark">
<head>
    @include('partials.head', ['title' => $title ?? null])
</head>
<body class="min-h-screen">
<main id="main" class="mx-auto flex min-h-screen w-full max-w-[480px] flex-col px-4 py-10">
    <a href="{{ url('/') }}" class="mb-8 self-start rounded-chip" aria-label="Atemraum – Startseite">
        <x-logo/>
    </a>

    <div class="card">
        {{ $slot }}
    </div>

    <footer class="mt-auto pt-10 flex flex-wrap justify-center gap-x-5 text-[14px] text-ink2">
        <a href="{{ route('legal.imprint') }}" class="min-h-[44px] inline-flex items-center hover:text-ink">Impressum</a>
        <a href="{{ route('legal.privacy') }}" class="min-h-[44px] inline-flex items-center hover:text-ink">Datenschutz</a>
    </footer>
</main>
<x-toast/>
</body>
</html>
