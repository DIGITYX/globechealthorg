/* Service worker for the installable panels. Served by PwaController::worker() (version line added there).
 * - Pages (HTML) always come from the network and are never stored: they hold private data.
 *   With no internet the "You are offline" page is shown.
 * - /lib/ files (versioned, never change) are kept and served from the cache.
 * - Images and fonts: from the cache at once, refreshed in the background.
 * - Everything else (CSS/JS under /assets, /api, /storage, uploads, POST...) goes straight to the network.
 */
const STATIC = 'gahsc-static-' + VERSION;
const OFFLINE = '/offline';

self.addEventListener('install', (event) => {
  event.waitUntil(caches.open(STATIC).then((c) => c.add(new Request(OFFLINE, { cache: 'reload' }))).then(() => self.skipWaiting()));
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys()
      .then((keys) => Promise.all(keys.filter((k) => k.startsWith('gahsc-') && k !== STATIC).map((k) => caches.delete(k))))
      .then(() => self.clients.claim())
  );
});

function trim(cache, max) {
  cache.keys().then((keys) => { if (keys.length > max) cache.delete(keys[0]).then(() => trim(cache, max)); });
}

self.addEventListener('fetch', (event) => {
  const req = event.request;
  if (req.method !== 'GET') return;
  const url = new URL(req.url);
  if (url.origin !== self.location.origin) return;

  if (req.mode === 'navigate') {
    event.respondWith(fetch(req).catch(() => caches.match(OFFLINE)));
    return;
  }

  if (url.pathname.startsWith('/lib/')) {
    event.respondWith(caches.open(STATIC).then((cache) => cache.match(req).then((hit) => hit || fetch(req).then((res) => {
      if (res.ok) { cache.put(req, res.clone()); trim(cache, 250); }
      return res;
    }))));
    return;
  }

  if (/^\/(assets|storage\/t\/[^/]+\/logos?|pwa)\//.test(url.pathname) && /\.(png|jpe?g|webp|gif|svg|ico|woff2?|ttf)$/i.test(url.pathname)
      || url.pathname.startsWith('/pwa/icon/')) {
    event.respondWith(caches.open(STATIC).then((cache) => cache.match(req).then((hit) => {
      const net = fetch(req).then((res) => { if (res.ok) { cache.put(req, res.clone()); trim(cache, 250); } return res; }).catch(() => hit);
      return hit || net;
    })));
  }
});
