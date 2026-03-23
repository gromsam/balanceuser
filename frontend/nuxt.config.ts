// https://nuxt.com/docs/api/configuration/nuxt-config
const devHost = process.env.NUXT_DEV_HOST ?? 'balance.io'

export default defineNuxtConfig({
  css: ['bootstrap/dist/css/bootstrap.min.css'],
  telemetry: false,
  compatibilityDate: '2024-11-01',
  devtools: { enabled: true },
  typescript: {
    strict: true,
    typeCheck: false,
  },
  runtimeConfig: {
    /** Server-side calls from the Nuxt container to Laravel (Docker service name `gateway`). */
    apiInternal: process.env.NUXT_API_INTERNAL ?? 'http://gateway/api',
    public: {
      /** Browser calls: same origin when using reverse proxy on balance.io */
      apiBase: process.env.NUXT_PUBLIC_API_BASE ?? '/api',
    },
  },
  vite: {
    server: {
      allowedHosts: [devHost, `www.${devHost}`],
      hmr: {
        protocol: 'ws',
        host: devHost,
        port: 80,
        clientPort: 80,
      },
    },
  },
})
