import axios, { type AxiosError } from 'axios'
import type { ApiErrorBody } from '@/types/api'

export class ApiError extends Error {
  readonly code: string
  readonly status: number
  readonly details?: Record<string, string[]>

  constructor(code: string, message: string, status: number, details?: Record<string, string[]>) {
    super(message)
    this.name = 'ApiError'
    this.code = code
    this.status = status
    this.details = details
  }
}

type UnauthorizedHandler = () => void

let unauthorizedHandler: UnauthorizedHandler | null = null

export function setUnauthorizedHandler(handler: UnauthorizedHandler): void {
  unauthorizedHandler = handler
}

const TOKEN_KEY = 'payparcel.token'

export function getStoredToken(): string | null {
  return localStorage.getItem(TOKEN_KEY)
}

export function setStoredToken(token: string | null): void {
  if (token === null) {
    localStorage.removeItem(TOKEN_KEY)
    return
  }

  localStorage.setItem(TOKEN_KEY, token)
}

function isFinancialWrite(method: string, url: string): boolean {
  if (method === 'GET' || method === 'HEAD') {
    return false
  }

  return /\/(pay|payment-methods|confirm|refunds|checkout\/orders)/.test(url)
}

export const api = axios.create({
  baseURL: '/api/v1',
  headers: {
    Accept: 'application/json',
  },
})

api.interceptors.request.use((config) => {
  const token = getStoredToken()
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }

  const correlation = crypto.randomUUID()
  config.headers['X-Correlation-Id'] = correlation

  const url = config.url ?? ''
  const method = (config.method ?? 'get').toUpperCase()

  if (typeof navigator !== 'undefined' && !navigator.onLine && isFinancialWrite(method, url)) {
    return Promise.reject(
      new ApiError('offline', 'Sem ligação — operações financeiras não são possíveis offline.', 0),
    )
  }

  return config
})

api.interceptors.response.use(
  (response) => response,
  (error: AxiosError<ApiErrorBody>) => {
    const status = error.response?.status ?? 0
    const body = error.response?.data
    const code = body?.error?.code ?? (status === 401 ? 'unauthenticated' : 'request_failed')
    const message = body?.error?.message ?? error.message ?? 'Pedido falhou.'

    if (error instanceof ApiError) {
      return Promise.reject(error)
    }

    const requestUrl = error.config?.url ?? ''
    const isAuthAttempt = /\/auth\/(login|register|two-factor)/.test(requestUrl)

    if (status === 401 && !isAuthAttempt) {
      unauthorizedHandler?.()
    }

    return Promise.reject(new ApiError(code, message, status, body?.error?.details))
  },
)
