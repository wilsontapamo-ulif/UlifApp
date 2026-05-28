/* sw.js — ULiF simple Service Worker
   - Precaches a minimal set
   - Network-first fetch handler
*/

const PRECACHE = 'ulif-precache-v1';
const RUNTIME = 'ulif-runtime-v1';

const PRECACHE_URLS = [
  '/',
  '/index.php',
  '/importations/assets/img/logo.png',
  '/importations/assets/img/logo2.png',
  '/importations/css/style.css',
  '/importations/js/ulif.js'
];

self.addEventListener('install', event => {
  self.skipWaiting();
  event.waitUntil(
    caches.open(PRECACHE).then(cache => cache.addAll(PRECACHE_URLS))
  );
});

self.addEventListener('activate', event => {
  event.waitUntil(
    caches.keys().then(keys => Promise.all(
      keys.filter(k => k !== PRECACHE && k !== RUNTIME).map(k => caches.delete(k))
    ))
  );
  self.clients && self.clients.claim && self.clients.claim();
});

self.addEventListener('fetch', event => {
  if (event.request.method !== 'GET') return;
  const requestUrl = new URL(event.request.url);
  // Only handle same-origin requests
  if (requestUrl.origin !== self.location.origin) return;

  // Network-first strategy
  event.respondWith(
    fetch(event.request).then(response => {
      // Put a copy in the runtime cache for later
      const resClone = response.clone();
      caches.open(RUNTIME).then(cache => cache.put(event.request, resClone));
      return response;
    }).catch(() => {
      return caches.match(event.request).then(cached => cached || caches.match('/'));
    })
  );
});
