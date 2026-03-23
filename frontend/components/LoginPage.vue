<template>
  <div class="row justify-content-center py-5">
    <div class="col-md-8 col-lg-5 col-xl-4">
      <div class="card shadow border-0">
        <div class="card-body p-4 p-md-5">
          <h1 class="h4 text-center mb-4">Вход</h1>

          <div v-if="formError" class="alert alert-danger" role="alert">
            {{ formError }}
          </div>

          <form @submit.prevent="onSubmit">
            <div class="mb-3">
              <label for="login" class="form-label">Логин</label>
              <input
                id="login"
                v-model="loginField"
                type="text"
                class="form-control"
                autocomplete="username"
                required
                :disabled="submitting"
              >
            </div>
            <div class="mb-4">
              <label for="password" class="form-label">Пароль</label>
              <input
                id="password"
                v-model="passwordField"
                type="password"
                class="form-control"
                autocomplete="current-password"
                required
                :disabled="submitting"
              >
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2" :disabled="submitting">
              <span
                v-if="submitting"
                class="spinner-border spinner-border-sm me-2"
                role="status"
                aria-hidden="true"
              />
              Войти
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
const route = useRoute()
const auth = useAuth()

const loginField = ref('')
const passwordField = ref('')
const submitting = ref(false)
const formError = ref<string | null>(null)

async function onSubmit() {
  formError.value = null
  submitting.value = true
  try {
    await auth.login(loginField.value.trim(), passwordField.value)
    const redirect = typeof route.query.redirect === 'string' ? route.query.redirect : '/dashboard'
    await navigateTo(redirect || '/dashboard')
  } catch (e: unknown) {
    formError.value = extractErrorMessage(e)
  } finally {
    submitting.value = false
  }
}

function extractErrorMessage(e: unknown): string {
  if (e && typeof e === 'object' && 'data' in e) {
    const data = (e as { data?: Record<string, unknown> }).data
    if (data && typeof data === 'object') {
      if ('message' in data && typeof data.message === 'string') {
        return data.message
      }
      const errors = data.errors as Record<string, string[]> | undefined
      if (errors?.login?.[0]) {
        return errors.login[0]
      }
      const firstKey = errors ? Object.keys(errors)[0] : undefined
      if (firstKey && errors?.[firstKey]?.[0]) {
        return errors[firstKey][0]
      }
    }
  }
  if (e instanceof Error) {
    return e.message
  }
  return 'Не удалось выполнить вход. Проверьте логин и пароль.'
}
</script>
