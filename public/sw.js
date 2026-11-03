/**
 * CIBER DC Service Worker
 *
 * Strategy:
 *  - precache the app shell (offline page + icons) on install
 *  - network-first for HTML navigations, falling back to cache then /offline
 *  - stale-while-revalidate for static assets (css/js/fonts/images)
 *  - never cache authenticated POST traffic or API responses
 *  - background sync scaffold: queued form submissions are retried when
 *    connectivity returns (sync event "sync-pending-requests")
 */

const VERSION = 'ciber-dc-v1';
const SHELL_CACHE = `${VERSION}-shell`;
const RUNTIME_CACHE = `${VERSION}-runtime`;

const SHELL_ASSETS = [
    '/offline',
    '/manifest.webmanifest',
    '/icons/icon-192.png',
    '/icons/icon-512.png',
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches
            .open(SHELL_CACHE)
            .then((cache) => cache.addAll(SHELL_ASSETS))
            .then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches
            .keys()
            .then((keys) =>
                Promise.all(
                    keys
                        .filter((key) => !key.startsWith(VERSION))
                        .map((key) => caches.delete(key))
                )
            )
            .then(() => self.clients.claim())
    );
});

function isStaticAsset(url) {
    return (
        url.pathname.startsWith('/build/') ||
        url.pathname.startsWith('/icons/') ||
        /\.(css|js|woff2?|ttf|png|jpe?g|webp|svg|ico)$/.test(url.pathname)
    );
}

self.addEventListener('fetch', (event) => {
    const request = event.request;
    const url = new URL(request.url);

    if (request.method !== 'GET' || url.origin !== self.location.origin) {
        return;
    }

    // API responses always come from the network.
    if (url.pathname.startsWith('/api/')) {
        return;
    }

    // Static assets: stale-while-revalidate.
    if (isStaticAsset(url)) {
        event.respondWith(
            caches.open(RUNTIME_CACHE).then(async (cache) => {
                const cached = await cache.match(request);
                const networkFetch = fetch(request)
                    .then((response) => {
                        if (response.ok) {
                            cache.put(request, response.clone());
                        }
                        return response;
                    })
                    .catch(() => cached);

                return cached || networkFetch;
            })
        );

        return;
    }

    // Page navigations: network-first with offline fallback.
    if (request.mode === 'navigate') {
        event.respondWith(
            fetch(request)
                .then((response) => {
                    const copy = response.clone();
                    caches.open(RUNTIME_CACHE).then((cache) => cache.put(request, copy));
                    return response;
                })
                .catch(async () => {
                    const cached = await caches.match(request);
                    return cached || caches.match('/offline');
                })
        );
    }
});

/**
 * Background sync scaffold: clients can postMessage requests to be queued in
 * IndexedDB, then register 'sync-pending-requests'. When connectivity is
 * restored the queue is flushed.
 */
const DB_NAME = 'ciber-dc-sync';
const STORE = 'pending-requests';

function openQueue() {
    return new Promise((resolve, reject) => {
        const open = indexedDB.open(DB_NAME, 1);
        open.onupgradeneeded = () => {
            open.result.createObjectStore(STORE, { keyPath: 'id', autoIncrement: true });
        };
        open.onsuccess = () => resolve(open.result);
        open.onerror = () => reject(open.error);
    });
}

self.addEventListener('message', (event) => {
    if (event.data && event.data.type === 'QUEUE_REQUEST') {
        event.waitUntil(
            openQueue().then(
                (db) =>
                    new Promise((resolve, reject) => {
                        const tx = db.transaction(STORE, 'readwrite');
                        tx.objectStore(STORE).add(event.data.payload);
                        tx.oncomplete = resolve;
                        tx.onerror = () => reject(tx.error);
                    })
            )
        );
    }
});

self.addEventListener('sync', (event) => {
    if (event.tag === 'sync-pending-requests') {
        event.waitUntil(flushQueue());
    }
});

async function flushQueue() {
    const db = await openQueue();
    const entries = await new Promise((resolve, reject) => {
        const tx = db.transaction(STORE, 'readonly');
        const request = tx.objectStore(STORE).getAll();
        request.onsuccess = () => resolve(request.result);
        request.onerror = () => reject(request.error);
    });

    for (const entry of entries) {
        try {
            await fetch(entry.url, {
                method: entry.method || 'POST',
                headers: entry.headers || {},
                body: entry.body || null,
            });

            await new Promise((resolve, reject) => {
                const tx = db.transaction(STORE, 'readwrite');
                tx.objectStore(STORE).delete(entry.id);
                tx.oncomplete = resolve;
                tx.onerror = () => reject(tx.error);
            });
        } catch (error) {
            // Still offline — retry on the next sync event.
            break;
        }
    }
}

/**
 * Push notification scaffold: the payload format matches the database
 * notification structure (title/message/url).
 */
self.addEventListener('push', (event) => {
    if (!event.data) {
        return;
    }

    let payload = {};

    try {
        payload = event.data.json();
    } catch (error) {
        payload = { title: 'CIBER DC', message: event.data.text() };
    }

    event.waitUntil(
        self.registration.showNotification(payload.title || 'CIBER DC', {
            body: payload.message || '',
            icon: '/icons/icon-192.png',
            badge: '/icons/icon-192.png',
            data: { url: payload.url || '/' },
        })
    );
});

self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    event.waitUntil(self.clients.openWindow(event.notification.data?.url || '/'));
});
