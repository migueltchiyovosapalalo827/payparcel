export interface LaravelMeta {
  current_page: number
  last_page: number
  per_page: number
  total: number
}

export interface LaravelData<T> {
  data: T
}

export interface LaravelPaginated<T> {
  data: T[]
  meta?: LaravelMeta
}

export function unwrapData<T>(payload: LaravelData<T>): T {
  return payload.data
}
