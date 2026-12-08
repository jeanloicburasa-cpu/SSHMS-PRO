const CACHE_NAME = 'sshms-pro-static-v3';

const STATIC_ASSETS = [
    './public/css/style.css',
    './manifest.json',
    './public/icons/icon-32.png',
    './public/icons/icon-180.png',
    './public/icons/icon-192.png',
    './public/icons/icon-512.png'
];

self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then(cache => cache.addAll(STATIC_ASSETS))
            .then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys()
            .then(keys =>
                Promise.all(
                    keys
                        .filter(key => key !== CACHE_NAME)
                        .map(key => caches.delete(key))
                )
            )
            .then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', event => {

    if (event.request.method !== 'GET') {
        return;
    }

    const url = new URL(event.request.url);

    if (url.origin !== self.location.origin) {
        return;
    }

    /*
     * PHP pages and application requests:
     * ALWAYS use the live server.
     *
     * We do NOT replace server errors with a fake
     * "offline" page. This lets the real server error
     * be displayed and prevents the PWA from hiding
     * hosting/PHP problems.
     */
    if (
        event.request.mode === 'navigate' ||
        url.pathname.endsWith('.php')
    ) {
        event.respondWith(
            fetch(event.request)
        );

        return;
    }

    /*
     * Static files:
     * Try the cache first, then the network.
     */
    event.respondWith(
        caches.match(event.request)
            .then(cached => {

                if (cached) {
                    return cached;
                }

                return fetch(event.request)
                    .then(response => {

                        if (
                            !response ||
                            !response.ok ||
                            response.type !== 'basic'
                        ) {
                            return response;
                        }

                        const copy = response.clone();

                        caches.open(CACHE_NAME)
                            .then(cache => {
                                cache.put(event.request, copy);
                            });

                        return response;
                    });
            })
    );
});