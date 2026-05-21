// Simple PWA service worker - shell-only offline support.
const CACHE = 'animestream-v1';
const ASSETS = [
    '/',
    '/css/app.css',
    '/manifest.webmanifest',
];

self.addEventListener('install', (e) => {
    e.waitUntil(caches.open(CACHE).then((c) => c.addAll(ASSETS)).catch(()=>{}));
    self.skipWaiting();
});

self.addEventListener('activate', (e) => {
    e.waitUntil(caches.keys().then((keys) => Promise.all(keys.filter(k => k !== CACHE).map(k => caches.delete(k)))));
    self.clients.claim();
});

self.addEventListener('fetch', (event) => {
    const req = event.request;
    if (req.method !== 'GET' || !req.url.startsWith(self.location.origin)) return;
    // Don't cache video stream chunks (m3u8/ts/mp4)
    if (/\.(m3u8|ts|mp4|m4s)(\?|$)/i.test(req.url)) return;

    event.respondWith(
        caches.match(req).then((cached) => {
            const fetchPromise = fetch(req).then((res) => {
                if (res && res.status === 200 && res.type === 'basic') {
                    const clone = res.clone();
                    caches.open(CACHE).then((c) => c.put(req, clone)).catch(()=>{});
                }
                return res;
            }).catch(() => cached || new Response('Offline', {status: 503}));
            return cached || fetchPromise;
        })
    );
});
