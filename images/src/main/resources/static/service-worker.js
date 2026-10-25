// JusticeLink service worker.
// Caches the app shell so the site (and offline case drafting) still opens with no connection.
// API calls are never cached or intercepted.

const CACHE_VERSION = 'justicelink-v17';

// Plain paths. They are the offline fallback for versioned URLs such as /app.js?v=123.
const APP_SHELL = [
  '/index.html',
  '/theme.css', '/dashboard.css', '/forms.css', '/maps.css', '/mobile.css', '/tables.css',
  '/theme.js', '/config.js', '/utils.js', '/notifications.js', '/auth.js', '/registration.js',
  '/verification.js', '/citizen.js', '/lawyer.js', '/caseMatching.js', '/messaging.js', '/lc.js',
  '/dashboard.js', '/accountVerification.js', '/caseBrowser.js', '/districtAdmin.js',
  '/systemAdmin.js', '/analytics.js', '/reports.js', '/maps.js', '/app.js', '/machineTranslate.js',
  '/offlineDrafts.js', '/quickExit.js', '/pwa.js',
  '/images/justicelink-icon-192.png',
  '/images/justicelink-icon-512.png',
  '/favicon.ico'
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_VERSION).then((cache) =>
      Promise.all(
        APP_SHELL.map((url) =>
          cache.add(url).catch((err) => {
            console.warn('[sw] failed to precache', url, err);
          })
        )
      )
    )
  );
  self.skipWaiting();
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((names) =>
      Promise.all(
        names
          .filter((name) => name !== CACHE_VERSION)
          .map((name) => caches.delete(name))
      )
    )
  );
  self.clients.claim();
});

self.addEventListener('fetch', (event) => {
  const { request } = event;

  if (request.method !== 'GET') return;

  const url = new URL(request.url);

  // Only same-origin requests; API traffic always goes straight to the network.
  if (url.origin !== self.location.origin) return;
  if (url.pathname.startsWith('/api/')) return;

  // Page navigations: network first, cached shell when offline.
  if (request.mode === 'navigate') {
    event.respondWith(
      fetch(request).catch(() =>
        caches.match('/index.html').then(
          (cached) => cached || Response.error()
        )
      )
    );
    return;
  }

  // Static files: an exact match (same ?v= version) is always safe to reuse.
  // If there is none, go to the network; if the network fails, fall back to any cached
  // version of the same file so the app still works offline after a version bump.
  event.respondWith(
    caches.match(request).then((cached) => {
      if (cached) return cached;
      return fetch(request)
        .then((response) => {
          if (response && response.ok) {
            const clone = response.clone();
            caches.open(CACHE_VERSION).then((cache) => cache.put(request, clone));
          }
          return response;
        })
        .catch(() =>
          caches.match(request, { ignoreSearch: true }).then(
            (fallback) => fallback || Response.error()
          )
        );
    })
  );
});
