const CACHE_NAME = 'hotel-admin-v1';
const urlsToCache = [
    'admin.php',
    'style.css',
    'image/icon.hotel.jpg'
];

self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then(cache => cache.addAll(urlsToCache))
    );
});

self.addEventListener('fetch', event => {
    event.respondWith(
        caches.match(event.request)
            .then(response => response || fetch(event.request))
    );
});
