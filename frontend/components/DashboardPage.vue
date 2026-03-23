<template>
  <div>
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
      <h1 class="h3 mb-0">Dashboard</h1>
      <div class="d-flex align-items-center gap-2 text-secondary small">
        <span
          v-if="pending"
          class="spinner-border spinner-border-sm text-primary"
          role="status"
          aria-hidden="true"
        />
        <span>Обновление каждые 10&nbsp;с</span>
        <button type="button" class="btn btn-sm btn-outline-secondary" :disabled="pending" @click="refresh()">
          Сейчас
        </button>
      </div>
    </div>

    <div v-if="fetchError" class="alert alert-danger" role="alert">
      Не удалось загрузить данные. Проверьте, что API <code>GET /api/dashboard</code> доступен.
      <div class="small mt-2 text-break">{{ fetchError.message }}</div>
    </div>

    <div v-else class="row g-4">
      <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body">
            <h2 class="h6 text-uppercase text-secondary mb-2">Баланс</h2>
            <p class="display-6 fw-semibold text-primary mb-0">{{ money.format(view?.balance.amount) }}</p>
          </div>
        </div>
      </div>
      <div class="col-md-8">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
            <span class="fw-semibold">Последние операции</span>
            <span class="badge text-bg-secondary">{{ recentOps.length }} из 5</span>
          </div>
          <div class="table-responsive mb-0">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th scope="col">Тип</th>
                  <th scope="col">Сумма</th>
                  <th scope="col">Описание</th>
                  <th scope="col" class="text-end">Дата</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="op in recentOps" :key="op.id">
                  <td>
                    <span
                      class="badge"
                      :class="op.type === 'credit' ? 'text-bg-success' : 'text-bg-danger'"
                    >
                      {{ op.type === 'credit' ? 'Зачисление' : 'Списание' }}
                    </span>
                  </td>
                  <td class="font-monospace">{{ money.format(op.amount) }}</td>
                  <td class="text-secondary">{{ op.description || '—' }}</td>
                  <td class="text-end text-secondary small">{{ dates.format(op.created_at) }}</td>
                </tr>
                <tr v-if="!pending && recentOps.length === 0">
                  <td colspan="4" class="text-center text-secondary py-4">Нет операций</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { DashboardResponse } from '~/types/api'
import { normalizeDashboard } from '~/utils/normalizeApi'

const money = useMoney()
const dates = useFormatDate()

const api = useApiClient()

const {
  data: raw,
  error: fetchError,
  pending,
  refresh,
} = await useAsyncData(
  'dashboard',
  () => api<unknown>(useApiUrl('/dashboard')),
)

const view = computed(() => {
  const n = normalizeDashboard(raw.value)
  return n ?? ({ balance: { amount: '0' }, operations: [] } satisfies DashboardResponse)
})

const recentOps = computed(() => view.value.operations.slice(0, 5))

let ticker: ReturnType<typeof setInterval> | undefined

onMounted(() => {
  ticker = setInterval(() => {
    void refresh()
  }, 10_000)
})

onUnmounted(() => {
  if (ticker) {
    clearInterval(ticker)
  }
})
</script>
