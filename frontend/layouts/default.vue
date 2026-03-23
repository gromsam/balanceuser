<template>
  <div class="min-vh-100 d-flex flex-column bg-light">
    <nav
      v-if="auth.isLoggedIn"
      class="navbar navbar-expand-md navbar-dark bg-primary shadow-sm"
    >
      <div class="container">
        <NuxtLink class="navbar-brand fw-semibold" to="/">Balance</NuxtLink>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#mainNav"
          aria-controls="mainNav"
          aria-expanded="false"
          aria-label="Открыть меню"
        >
          <span class="navbar-toggler-icon" />
        </button>
        <div id="mainNav" class="collapse navbar-collapse">
          <ul class="navbar-nav ms-auto mb-2 mb-md-0 align-items-md-center gap-md-1">
            <li class="nav-item">
              <NuxtLink class="nav-link" active-class="active" to="/dashboard">Dashboard</NuxtLink>
            </li>
            <li class="nav-item">
              <NuxtLink class="nav-link" active-class="active" to="/operations">Операции</NuxtLink>
            </li>
            <li class="nav-item ms-md-2 d-flex flex-column flex-md-row align-items-md-center gap-2">
              <span
                v-if="userLogin"
                class="navbar-text small text-white-50 text-md-end"
              >
                {{ userLogin }}
              </span>
              <button type="button" class="btn btn-sm btn-outline-light" @click="onLogout">
                Выход
              </button>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    <main class="flex-grow-1 py-4">
      <div class="container">
        <slot />
      </div>
    </main>
    <footer class="py-3 border-top bg-white text-secondary small">
      <div class="container text-center">balance.io</div>
    </footer>
  </div>
</template>

<script setup lang="ts">
const auth = useAuth()

const userLogin = computed(() => auth.user.value?.login ?? '')

async function onLogout() {
  await auth.logout()
}
</script>
