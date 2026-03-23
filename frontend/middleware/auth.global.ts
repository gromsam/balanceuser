const PUBLIC_PATHS = new Set(['/', '/login'])

export default defineNuxtRouteMiddleware((to) => {
  if (PUBLIC_PATHS.has(to.path)) {
    return
  }

  const token = useCookie<string | null>('auth_token', { default: () => null })
  if (!token.value) {
    return navigateTo({
      path: '/login',
      query: { redirect: to.fullPath },
    })
  }
})
