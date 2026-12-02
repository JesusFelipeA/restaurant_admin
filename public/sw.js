/*
 * Service worker de Barbacoa 039.
 *
 * - Las páginas (órdenes, mesas, cobros) SIEMPRE se piden al servidor: nunca se
 *   muestran datos viejos de una cuenta. Si no hay conexión, se muestra /offline.html.
 * - Los archivos estáticos (íconos, fuentes, estilos de Tailwind) se guardan en caché
 *   para que la app abra rápido.
 * - Los envíos de formularios (POST, PATCH, DELETE) nunca pasan por la caché.
 */
const VERSION = 'b039-v2';
const CACHE_ESTATICOS = `estaticos-${VERSION}`;

const ARCHIVOS_BASE = [
    '/offline.html',
    '/manifest.webmanifest',
    '/icons/icon-192.png',
    '/icons/icon-512.png',
    '/icons/favicon-32.png',
    '/images/logo-barbacoa-039.png',
];

const ORIGENES_CACHEABLES = [
    'https://cdn.tailwindcss.com',
    'https://fonts.googleapis.com',
    'https://fonts.gstatic.com',
    'https://cdn.jsdelivr.net',
];

self.addEventListener('install', (evento) => {
    evento.waitUntil(
        caches.open(CACHE_ESTATICOS).then((cache) => cache.addAll(ARCHIVOS_BASE)).then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', (evento) => {
    evento.waitUntil(
        caches.keys()
            .then((claves) => Promise.all(claves.filter((clave) => clave !== CACHE_ESTATICOS).map((clave) => caches.delete(clave))))
            .then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (evento) => {
    const peticion = evento.request;

    if (peticion.method !== 'GET') {
        return;
    }

    const url = new URL(peticion.url);

    // Páginas: siempre de la red; sin conexión, página de aviso.
    if (peticion.mode === 'navigate') {
        evento.respondWith(fetch(peticion).catch(() => caches.match('/offline.html')));
        return;
    }

    const esEstaticoPropio = url.origin === self.location.origin && url.pathname.startsWith('/icons/');
    const esEstaticoExterno = ORIGENES_CACHEABLES.some((origen) => peticion.url.startsWith(origen));

    if (!esEstaticoPropio && !esEstaticoExterno) {
        return;
    }

    // Estáticos: responde con la caché y la actualiza en segundo plano.
    evento.respondWith(
        caches.open(CACHE_ESTATICOS).then(async (cache) => {
            const enCache = await cache.match(peticion);
            const deRed = fetch(peticion)
                .then((respuesta) => {
                    if (respuesta && (respuesta.ok || respuesta.type === 'opaque')) {
                        cache.put(peticion, respuesta.clone());
                    }
                    return respuesta;
                })
                .catch(() => enCache);

            return enCache || deRed;
        })
    );
});
