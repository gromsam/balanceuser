export type OperationType = 'credit' | 'debit'

export interface OperationDto {
  id: number
  type: OperationType
  amount: string | number
  description: string | null
  created_at: string
}

export interface DashboardResponse {
  balance: {
    amount: string | number
  }
  operations: OperationDto[]
}

export interface OperationsListMeta {
  current_page: number
  per_page: number
  total: number
  last_page: number
}

export interface PaginatedOperationsResponse {
  data: OperationDto[]
  meta: OperationsListMeta
}
