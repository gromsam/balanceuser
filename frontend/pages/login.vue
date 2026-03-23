<template>
  <LoginPage />
</template>

<script setup lang="ts">
definePageMeta({
  middleware: ['guest'],
  layout: 'notauth',
})
</script>
