// Mikoposoft service worker. Paths are relative to this file, so the app
// works at any base URL (localhost:8024/, /evamo/, loan-pocket.com/).
// Only static files (assets/) are cached: pages hold private customer data
// and are always loaded from the network.
const CACHE_NAME = 'mikoposoft-v2';
const STATIC_ASSETS = [
    'assets/css/modern-theme.css',
    'assets/img/pwa/icon-192.png',
    'assets/img/pwa/icon-512.png'
].map(function (p) { return new URL(p, self.registration.scope).toString(); });

self.addEventListener('install', function (event) {
    event.waitUntil(
        caches.open(CACHE_NAME).then(function (cache) {
            // One missing file must not stop the app from installing.
            return Promise.all(STATIC_ASSETS.map(function (u) { return cache.add(u).catch(function () {}); }));
        })
    );
    self.skipWaiting();
});

self.addEventListener('activate', function (event) {
    event.waitUntil(
        caches.keys().then(function (keys) {
            return Promise.all(keys.filter(function (k) { return k !== CACHE_NAME; }).map(function (k) { return caches.delete(k); }));
        })
    );
    self.clients.claim();
});

var OFFLINE_HTML = '<!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
    + '<title>Mikoposoft</title><body style="font-family:sans-serif;display:flex;align-items:center;justify-content:center;height:100vh;margin:0;text-align:center;color:#0f172a">'
    + '<div><h2 style="color:#0891b2">Mikoposoft</h2><p>Hakuna mtandao. Unganisha intaneti kisha jaribu tena.</p>'
    + '<button onclick="location.reload()" style="background:#0891b2;color:#fff;border:0;border-radius:8px;padding:10px 22px;font-size:15px">Jaribu tena</button></div>';

self.addEventListener('fetch', function (event) {
    var req = event.request;
    if (req.method !== 'GET') return;
    var url = new URL(req.url);
    if (url.origin !== self.location.origin) return;

    // Pages: network only, with a friendly offline message.
    if (req.mode === 'navigate') {
        event.respondWith(fetch(req).catch(function () {
            return new Response(OFFLINE_HTML, { headers: { 'Content-Type': 'text/html; charset=utf-8' } });
        }));
        return;
    }

    // Static files: network first, cache as fallback.
    if (url.pathname.indexOf('/assets/') === -1) return;
    event.respondWith(
        fetch(req).then(function (res) {
            if (res && res.status === 200 && res.type === 'basic') {
                var copy = res.clone();
                caches.open(CACHE_NAME).then(function (c) { c.put(req, copy); });
            }
            return res;
        }).catch(function () { return caches.match(req); })
    );
});
