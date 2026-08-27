/// <reference lib="webworker" />
import { clientsClaim } from 'workbox-core'
import { cleanupOutdatedCaches, precacheAndRoute } from 'workbox-precaching'
import { registerRoute } from 'workbox-routing'
import { NetworkFirst, NetworkOnly, StaleWhileRevalidate } from 'workbox-strategies'

declare const self: ServiceWorkerGlobalScope & { __WB_MANIFEST: Array<unknown> }

self.skipWaiting()
clientsClaim()
cleanupOutdatedCaches()
precacheAndRoute(self.__WB_MANIFEST)

registerRoute(
  ({ request, url }) =>
    request.method === 'GET' &&
    url.pathname.startsWith('/api/v1/customer/') &&
    !url.pathname.includes('/pay') &&
    !url.pathname.includes('/payment-methods') &&
    !url.pathname.includes('/push'),
  new StaleWhileRevalidate({ cacheName: 'payparcel-api-customer' }),
)

registerRoute(({ url }) => url.pathname.startsWith('/api/'), new NetworkOnly())

registerRoute(
  ({ request }) => request.mode === 'navigate',
  new NetworkFirst({
    cacheName: 'payparcel-pages',
    plugins: [
      {
        handlerDidError: async () => (await caches.match('/offline.html')) ?? undefined,
      },
    ],
  }),
)

self.addEventListener('push', (event) => {
  const payload = event.data
    ? (event.data.json() as { title?: string; body?: string; url?: string })
    : {}
  event.waitUntil(
    self.registration.showNotification(payload.title ?? 'PayParcel', {
      body: payload.body ?? '',
      data: { url: payload.url ?? '/' },
    }),
  )
})

self.addEventListener('notificationclick', (event) => {
  event.notification.close()
  const url = (event.notification.data as { url?: string } | undefined)?.url ?? '/'
  event.waitUntil(self.clients.openWindow(url))
})
