/* Atemraum Service Worker
 * - Statische Dateien (Build, Fonts, Icons): cache-first
 * - Seiten: network-first, offline → /offline
 * - API-/Schreib-Anfragen werden nie gecacht (persönliche Daten bleiben auf dem Server)
 */
const VERSION = 'atemraum-v1';
const STATIC_CACHE = `${VERSION}-static`;
const PRECACHE = ['/offline', '/manifest.json', '/app-icons/icon-192.png', '/fonts/atkinson-hyperlegible-next-latin-wght-normal.woff2'];

self.addEventListener('install', (event) => {
    event.waitUntil(caches.open(STATIC_CACHE).then((cache) => cache.addAll(PRECACHE)).then(() => self.skipWaiting()));
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches
            .keys()
            .then((keys) => Promise.all(keys.filter((k) => !k.startsWith(VERSION)).map((k) => caches.delete(k))))
            .then(() => self.clients.claim()),
    );
});

self.addEventListener('fetch', (event) => {
    const { request } = event;
    if (request.method !== 'GET') return;

    const url = new URL(request.url);
    if (url.origin !== self.location.origin) return;

    const isStatic = url.pathname.startsWith('/build/') || url.pathname.startsWith('/fonts/') || url.pathname.startsWith('/app-icons/');

    if (isStatic) {
        event.respondWith(
            caches.match(request).then(
                (cached) =>
                    cached ||
                    fetch(request).then((response) => {
                        if (response.ok) {
                            const copy = response.clone();
                            caches.open(STATIC_CACHE).then((cache) => cache.put(request, copy));
                        }
                        return response;
                    }),
            ),
        );
        return;
    }

    if (request.mode === 'navigate') {
        event.respondWith(fetch(request).catch(() => caches.match('/offline')));
    }
});
