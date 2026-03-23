/**
 * Builds API URL for server (internal Docker) vs client (same-origin /api).
 */
export function useApiUrl(path: string): string {
  const config = useRuntimeConfig()
  const normalized = path.startsWith('/') ? path : `/${path}`
  const base = import.meta.server ? config.apiInternal : config.public.apiBase
  const b = String(base).replace(/\/$/, '')
  return `${b}${normalized}`
}
