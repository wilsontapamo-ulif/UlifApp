/* sw.js — ulif.app Service Worker
   - Precaches a minimal set (resilient: one failure does not break install)
   - Network-first fetch handler (same-origin only)
   - Handles update notifications
*/

const PRECACHE = 'ulif-precache-v3';
const RUNTIME = 'ulif-runtime-v3';

// Resolve assets relative to the SW location (works in / and /UlifApp/ subfolders)
const SW_BASE = self.location.href.replace(/[^/]+$/, '');

const PRECACHE_PATHS = [
  './',
  'applogo.jpg',
  'importations/css/style.css',
  'importations/js/ulif.js'
];

function precacheUrl(path) {
  return new URL(path, SW_BASE).href;
}

async function precacheAssets(cache) {
  await Promise.all(
    PRECACHE_PATHS.map(async (path) => {
      const url = precacheUrl(path);
      try {
        const response = await fetch(url, { cache: 'reload', credentials: 'same-origin' });
        if (response && response.ok) {
          await cache.put(url, response);
        }
      } catch (err) {
        // Skip missing / unreachable assets — do not reject install
      }
    })
  );
}

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(PRECACHE).then(precacheAssets).then(() => self.skipWaiting())
  );
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((keys) =>
      Promise.all(
        keys
          .filter((k) => k !== PRECACHE && k !== RUNTIME)
          .map((k) => caches.delete(k))
      )
    ).then(() => self.clients.claim())
  );
});

self.addEventListener('fetch', (event) => {
  if (event.request.method !== 'GET') return;

  let requestUrl;
  try {
    requestUrl = new URL(event.request.url);
  } catch (err) {
    return;
  }

  // Only handle same-origin requests
  if (requestUrl.origin !== self.location.origin) return;

  event.respondWith(
    fetch(event.request)
      .then((response) => {
        if (response && response.ok && response.type === 'basic') {
          const resClone = response.clone();
          caches.open(RUNTIME).then((cache) => cache.put(event.request, resClone)).catch(() => {});
        }
        return response;
      })
      .catch(() =>
        caches.match(event.request).then((cached) => cached || caches.match(precacheUrl('./')))
      )
  );
});

self.addEventListener('message', (event) => {
  if (event.data && event.data.action === 'skipWaiting') {
    self.skipWaiting();
  }
});
