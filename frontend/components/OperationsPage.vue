<template>
  <div>
    <h1 class="h3 mb-4">Операции</h1>

    <div class="card border-0 shadow-sm mb-4">
      <div class="card-body">
        <form class="row g-3 align-items-end" @submit.prevent="applyFilters">
          <div class="col-md-6 col-lg-5">
            <label for="searchDescription" class="form-label">Поиск по описанию</label>
            <input
              id="searchDescription"
              v-model="descriptionInput"
              type="search"
              class="form-control"
              placeholder="Введите текст…"
              autocomplete="off"
            >
          </div>
          <div class="col-md-4 col-lg-3">
            <label for="sortDate" class="form-label">Сортировка по дате</label>
            <select id="sortDate" v-model="sort" class="form-select">
              <option value="desc">Сначала новые</option>
              <option value="asc">Сначала старые</option>
            </select>
          </div>
          <div class="col-md-2 col-lg-auto d-flex gap-2">
            <button type="submit" class="btn btn-primary" :disabled="pending">Найти</button>
            <button type="button" class="btn btn-outline-secondary" :disabled="pending" @click="resetFilters">
              Сброс
            </button>
          </div>
        </form>
      </div>
    </div>

    <div v-if="fetchError" class="alert alert-danger" role="alert">
      Не удалось загрузить операции. Убедитесь, что API <code>GET /api/operations</code> доступен.
      <div class="small mt-2 text-break">{{ fetchError.message }}</div>
    </div>

    <div class="card border-0 shadow-sm">
      <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th scope="col">#</th>
              <th scope="col">Тип</th>
              <th scope="col">Сумма</th>
              <th scope="col">Описание</th>
              <th scope="col" class="text-end">Дата</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="op in rows" :key="op.id">
              <td class="text-secondary">{{ op.id }}</td>
              <td>
                <span
                  class="badge"
                  :class="op.type === 'credit' ? 'text-bg-success' : 'text-bg-danger'"
                >
                  {{ op.type === 'credit' ? 'Зачисление' : 'Списание' }}
                </span>
              </td>
              <td class="font-monospace">{{ money.format(op.amount) }}</td>
              <td>{{ op.description || '—' }}</td>
              <td class="text-end text-secondary small">{{ dates.format(op.created_at) }}</td>
            </tr>
            <tr v-if="!pending && rows.length === 0">
              <td colspan="5" class="text-center text-secondary py-5">Нет данных</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div v-if="pending" class="card-body border-top text-center text-secondary small">
        <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true" />
        Загрузка…
      </div>
      <div
        v-else-if="meta && meta.total > 0"
        class="card-footer bg-white border-top d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 py-3"
      >
        <div class="text-secondary small">
          Всего записей: <strong>{{ meta.total }}</strong>
          <span v-if="meta.last_page > 1" class="ms-2">
            (страница {{ meta.current_page }} из {{ meta.last_page }})
          </span>
        </div>
        <nav v-if="meta.last_page > 1" aria-label="Навигация по страницам">
          <ul class="pagination pagination-sm mb-0">
            <li class="page-item" :class="{ disabled: meta.current_page <= 1 || pending }">
              <button
                type="button"
                class="page-link"
                :disabled="meta.current_page <= 1 || pending"
                @click="goToPage(meta.current_page - 1)"
              >
                Назад
              </button>
            </li>
            <li
              v-for="p in pageButtonNumbers"
              :key="p"
              class="page-item"
              :class="{ active: p === meta.current_page }"
            >
              <button type="button" class="page-link" :disabled="pending" @click="goToPage(p)">
                {{ p }}
              </button>
            </li>
            <li class="page-item" :class="{ disabled: meta.current_page >= meta.last_page || pending }">
              <button
                type="button"
                class="page-link"
                :disabled="meta.current_page >= meta.last_page || pending"
                @click="goToPage(meta.current_page + 1)"
              >
                Вперёд
              </button>
            </li>
          </ul>
        </nav>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { normalizePaginatedOperations } from '~/utils/normalizeApi'

const money = useMoney()
const dates = useFormatDate()

const descriptionInput = ref('')
const appliedDescription = ref('')
const sort = ref<'asc' | 'desc'>('desc')
const page = ref(1)
const perPage = 15

const api = useApiClient()

const {
  data: raw,
  error: fetchError,
  pending,
  refresh,
} = await useAsyncData(
  'operations-list',
  () =>
    api<unknown>(useApiUrl('/operations'), {
      query: {
        ...(appliedDescription.value ? { description: appliedDescription.value } : {}),
        sort: sort.value,
        page: page.value,
        per_page: perPage,
      },
    }),
  { watch: [appliedDescription, sort, page] },
)

const parsed = computed(() => normalizePaginatedOperations(raw.value))
const rows = computed(() => parsed.value?.data ?? [])
const meta = computed(() => parsed.value?.meta ?? null)

const pageButtonNumbers = computed(() => {
  const m = meta.value
  if (!m || m.last_page <= 1) {
    return [] as number[]
  }
  const { current_page: c, last_page: l } = m
  if (l <= 9) {
    return Array.from({ length: l }, (_, i) => i + 1)
  }
  const set = new Set<number>([1, l, c, c - 1, c + 1, c - 2, c + 2])
  return [...set].filter((p) => p >= 1 && p <= l).sort((a, b) => a - b)
})

function goToPage(p: number) {
  const m = meta.value
  if (!m || p < 1 || p > m.last_page || p === m.current_page) {
    return
  }
  page.value = p
}

function applyFilters() {
  page.value = 1
  appliedDescription.value = descriptionInput.value.trim()
  void refresh()
}

function resetFilters() {
  descriptionInput.value = ''
  appliedDescription.value = ''
  sort.value = 'desc'
  page.value = 1
  void refresh()
}

watch(sort, () => {
  page.value = 1
})
</script>
