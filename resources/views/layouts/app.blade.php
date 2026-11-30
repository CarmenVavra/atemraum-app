@php
    $user = auth()->user();
    $theme = $user?->setting()->theme ?? 'dark';
    $nav = [
        ['route' => 'today', 'label' => 'Heute', 'icon' => 'sun'],
        ['route' => 'radar', 'label' => 'Radar', 'icon' => 'radar'],
        ['route' => 'vital', 'label' => 'Vital 50+', 'icon' => 'pulse'],
        ['route' => 'goals', 'label' => 'Ziele', 'icon' => 'flag'],
    ];
@endphp
<!DOCTYPE html>
<html lang="de" data-theme="{{ $theme }}">
<head>
    @include('partials.head', ['title' => $title ?? null])
</head>
<body class="min-h-screen">
<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[80] btn-pri">Zum Inhalt springen</a>

<div class="desk:flex">
    {{-- Seitenleiste (Desktop) --}}
    <aside class="hidden desk:flex desk:flex-col fixed inset-y-0 left-0 w-[248px] border-r border-line bg-surface px-4 py-7" aria-label="Hauptnavigation">
        <a href="{{ route('today') }}" class="px-2 mb-8 rounded-chip" aria-label="Atemraum – zur Startseite">
            <x-logo/>
        </a>
        <nav aria-label="Bereiche">
            <ul class="space-y-1.5">
                @foreach($nav as $item)
                    @php($active = request()->routeIs($item['route']))
                    <li>
                        <a href="{{ route($item['route']) }}" @if($active) aria-current="page" @endif
                           class="flex items-center gap-4 h-[52px] px-4 rounded-chip text-[18px] {{ $active ? 'bg-pri-soft text-pri font-semibold' : 'text-ink2 hover:bg-surface2 font-medium' }}">
                            <x-app-icon :name="$item['icon']"/>
                            {{ $item['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="mt-auto space-y-4">
            <div x-data="themeSwitch('{{ $theme }}')">
                <p id="theme-label" class="text-[14px] text-ink2 mb-2 px-1">Darstellung</p>
                <div class="segmented" role="radiogroup" aria-labelledby="theme-label">
                    <button type="button" role="radio" x-bind:aria-checked="theme === 'dark'" x-on:click="set('dark')">Dunkel</button>
                    <button type="button" role="radio" x-bind:aria-checked="theme === 'light'" x-on:click="set('light')">Hell</button>
                </div>
            </div>
            <div class="flex flex-wrap gap-x-4 gap-y-1 px-1 text-[14px] text-ink2">
                <a href="{{ route('profile.edit') }}" class="hover:text-ink underline-offset-4 hover:underline">Konto</a>
                <a href="{{ route('legal.imprint') }}" class="hover:text-ink underline-offset-4 hover:underline">Impressum</a>
                <a href="{{ route('legal.privacy') }}" class="hover:text-ink underline-offset-4 hover:underline">Datenschutz</a>
            </div>
        </div>
    </aside>

    {{-- Inhalt --}}
    <div class="flex-1 desk:ml-[248px] min-w-0">
        <main id="main" class="mx-auto w-full max-w-phone tablet:max-w-tablet desk:max-w-desk px-4 tablet:px-7 desk:px-10 pt-6 desk:pt-10 pb-[120px] desk:pb-12">
            {{ $slot }}

            <footer class="mt-10 flex flex-wrap items-center justify-center gap-x-5 gap-y-2 text-[14px] text-ink2 desk:hidden">
                <a href="{{ route('profile.edit') }}" class="min-h-[44px] inline-flex items-center hover:text-ink">Konto</a>
                <a href="{{ route('legal.imprint') }}" class="min-h-[44px] inline-flex items-center hover:text-ink">Impressum</a>
                <a href="{{ route('legal.privacy') }}" class="min-h-[44px] inline-flex items-center hover:text-ink">Datenschutz</a>
            </footer>
        </main>
    </div>
</div>

{{-- Tab-Leiste (Smartphone & Tablet) --}}
<nav class="desk:hidden fixed inset-x-0 bottom-0 z-40 border-t border-line bg-surface pb-safe" aria-label="Bereiche">
    <ul class="mx-auto grid max-w-[560px] grid-cols-4 px-2 pt-2">
        @foreach($nav as $item)
            @php($active = request()->routeIs($item['route']))
            <li>
                <a href="{{ route($item['route']) }}" @if($active) aria-current="page" @endif
                   class="flex min-h-[60px] flex-col items-center justify-center gap-1 rounded-chip text-[14px] {{ $active ? 'text-pri font-semibold' : 'text-ink2 font-medium' }}">
                    <span class="flex h-8 w-[60px] items-center justify-center rounded-full {{ $active ? 'bg-pri-soft' : '' }}">
                        <x-app-icon :name="$item['icon']" size="22"/>
                    </span>
                    {{ $item['label'] }}
                </a>
            </li>
        @endforeach
    </ul>
</nav>

<x-toast/>
<x-confirm-dialog/>
</body>
</html>
