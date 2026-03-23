<template>
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card shadow-sm border-0">
        <div class="card-body p-4 p-md-5">
          <h1 class="h2 mb-3">Balance user</h1>
          <p class="lead text-secondary mb-4">
            Личный кабинет: баланс и история операций. Интерфейс на Bootstrap&nbsp;5 и Nuxt&nbsp;3.
          </p>
          <div class="d-flex flex-wrap gap-2">
            <NuxtLink v-if="auth.isLoggedIn" to="/dashboard" class="btn btn-primary btn-lg">Dashboard</NuxtLink>
            <NuxtLink v-if="auth.isLoggedIn" to="/operations" class="btn btn-outline-primary btn-lg">Операции</NuxtLink>
            <NuxtLink v-else to="/login" class="btn btn-primary btn-lg">Войти</NuxtLink>
          </div>
          <hr class="my-4">
          <p class="text-secondary small mb-0">
            API:
            <code>{{ apiBase }}</code>
            · Убедитесь, что в <code>/etc/hosts</code> указано
            <code>127.0.0.1 balance.io</code>, если работаете через Docker gateway.
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
const config = useRuntimeConfig()
const auth = useAuth()
const apiBase = computed(() => config.public.apiBase as string)
</script>
