<template>
  <div class="min-vh-100 d-flex flex-column bg-light">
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
