/**
 * $fetch with Bearer token from cookie (Sanctum personal access token).
 */
export function useApiClient() {
  const token = useCookie<string | null>('auth_token', {
    default: () => null,
    maxAge: 60 * 60 * 24 * 7,
    path: '/',
    sameSite: 'lax',
  })

  return $fetch.create({
    onRequest({ options }) {
      if (!token.value) {
        return
      }
      const headers = new Headers(options.headers as HeadersInit | undefined)
      headers.set('Authorization', `Bearer ${token.value}`)
      headers.set('Accept', 'application/json')
      options.headers = headers
    },
  })
}
