export interface AuthUser {
  id: number
  login: string
}

export function useAuth() {
  const token = useCookie<string | null>('auth_token', {
    default: () => null,
    maxAge: 60 * 60 * 24 * 7,
    path: '/',
    sameSite: 'lax',
  })

  const user = useState<AuthUser | null>('auth_user', () => null)

  const isLoggedIn = computed(() => Boolean(token.value))

  async function login(loginValue: string, password: string): Promise<void> {
    const res = await $fetch<{ token: string; user: AuthUser }>(useApiUrl('/auth/login'), {
      method: 'POST',
      body: { login: loginValue, password },
      headers: { Accept: 'application/json' },
    })
    token.value = res.token
    user.value = res.user
  }

  async function logout(): Promise<void> {
    const api = useApiClient()
    try {
      await api(useApiUrl('/auth/logout'), { method: 'POST' })
    } catch {
      // token may already be invalid
    } finally {
      token.value = null
      user.value = null
    }
    await navigateTo('/login')
  }

  async function hydrateUser(): Promise<void> {
    if (!token.value) {
      user.value = null
      return
    }
    const api = useApiClient()
    try {
      user.value = await api<AuthUser>(useApiUrl('/user'))
    } catch {
      token.value = null
      user.value = null
    }
  }

  return {
    token,
    user,
    isLoggedIn,
    login,
    logout,
    hydrateUser,
  }
}
