export default defineNuxtRouteMiddleware(() => {
  const token = useCookie<string | null>('auth_token', { default: () => null })
  if (token.value) {
    return navigateTo('/dashboard')
  }
})
