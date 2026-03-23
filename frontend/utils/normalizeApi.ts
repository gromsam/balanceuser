import type { DashboardResponse, OperationDto, OperationsListMeta, PaginatedOperationsResponse } from '~/types/api'

export function normalizeDashboard(raw: unknown): DashboardResponse | null {
  if (!raw || typeof raw !== 'object') {
    return null
  }
  const r = raw as Record<string, unknown>
  let amount: string | number = '0'
  const bal = r.balance
  if (typeof bal === 'number' || typeof bal === 'string') {
    amount = bal
  } else if (bal && typeof bal === 'object' && 'amount' in bal) {
    const a = (bal as { amount: unknown }).amount
    if (typeof a === 'number' || typeof a === 'string') {
      amount = a
    }
  }
  const operations = Array.isArray(r.operations)
    ? (r.operations as OperationDto[])
    : []
  return {
    balance: { amount },
    operations,
  }
}

export function normalizeOperationsList(raw: unknown): OperationDto[] {
  const parsed = normalizePaginatedOperations(raw)
  if (parsed) {
    return parsed.data
  }
  if (Array.isArray(raw)) {
    return raw as OperationDto[]
  }
  return []
}

function isOperationsMeta(v: unknown): v is OperationsListMeta {
  if (!v || typeof v !== 'object') {
    return false
  }
  const m = v as Record<string, unknown>
  return (
    typeof m.current_page === 'number'
    && typeof m.per_page === 'number'
    && typeof m.total === 'number'
    && typeof m.last_page === 'number'
  )
}

export function normalizePaginatedOperations(raw: unknown): PaginatedOperationsResponse | null {
  if (!raw || typeof raw !== 'object') {
    return null
  }
  const r = raw as Record<string, unknown>
  if (!Array.isArray(r.data) || !isOperationsMeta(r.meta)) {
    return null
  }
  return {
    data: r.data as OperationDto[],
    meta: r.meta,
  }
}
