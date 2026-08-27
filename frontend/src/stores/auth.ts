import { defineStore } from 'pinia'
import { computed, ref } from 'vue'
import * as authApi from '@/api/auth'
import { isTwoFactorChallenge } from '@/api/auth'
import { setStoredToken } from '@/api/client'
import type { MerchantUserRole, TwoFactorChallenge, User, UserRole } from '@/types/api'

const TWO_FACTOR_KEY = 'payparcel.2fa'

export function homePathForRole(role: UserRole | undefined): string {
  if (role === 'merchant_user') {
    return '/merchant'
  }
  if (role === 'admin') {
    return '/admin'
  }
  return '/'
}

export type LoginOutcome = { kind: 'authenticated'; user: User } | { kind: 'two_factor'; challenge: TwoFactorChallenge }

export const useAuthStore = defineStore('auth', () => {
  const user = ref<User | null>(null)
  const token = ref<string | null>(localStorage.getItem('payparcel.token'))
  const loading = ref(false)
  const twoFactorChallenge = ref<TwoFactorChallenge | null>(readStoredChallenge())

  const isAuthenticated = computed(() => token.value !== null)
  const role = computed(() => user.value?.role)
  const merchantRole = computed((): MerchantUserRole | null => user.value?.merchant?.role ?? null)
  const canManageProducts = computed(() => merchantRole.value !== null && merchantRole.value !== 'operator')
  const canRequestRefund = computed(() => merchantRole.value !== null && merchantRole.value !== 'operator')
  const canManageUsers = computed(() => merchantRole.value === 'admin')

  function setSession(nextToken: string, nextUser: User): void {
    token.value = nextToken
    user.value = nextUser
    setStoredToken(nextToken)
    clearChallenge()
  }

  function clearSession(): void {
    token.value = null
    user.value = null
    setStoredToken(null)
  }

  function persistChallenge(challenge: TwoFactorChallenge): void {
    twoFactorChallenge.value = challenge
    sessionStorage.setItem(TWO_FACTOR_KEY, JSON.stringify(challenge))
  }

  function clearChallenge(): void {
    twoFactorChallenge.value = null
    sessionStorage.removeItem(TWO_FACTOR_KEY)
  }

  async function login(email: string, password: string): Promise<LoginOutcome> {
    loading.value = true
    try {
      const result = await authApi.login(email, password)
      if (isTwoFactorChallenge(result)) {
        persistChallenge(result)
        return { kind: 'two_factor', challenge: result }
      }
      setSession(result.token, result.user)
      return { kind: 'authenticated', user: result.user }
    } finally {
      loading.value = false
    }
  }

  async function completeTwoFactor(code: string): Promise<User> {
    const challenge = twoFactorChallenge.value
    if (challenge === null) {
      throw new Error('Desafio 2FA em falta. Entra novamente.')
    }

    loading.value = true
    try {
      const result = await authApi.completeTwoFactor(challenge.challenge_id, code)
      setSession(result.token, result.user)
      return result.user
    } finally {
      loading.value = false
    }
  }

  async function register(payload: {
    name: string
    email: string
    password: string
    password_confirmation: string
  }): Promise<void> {
    loading.value = true
    try {
      await authApi.register(payload)
    } finally {
      loading.value = false
    }
  }

  async function hydrate(): Promise<void> {
    if (!token.value || user.value) {
      return
    }

    try {
      user.value = await authApi.fetchMe()
    } catch {
      clearSession()
    }
  }

  async function logout(): Promise<void> {
    try {
      if (token.value) {
        await authApi.logout()
      }
    } catch {
      // A sessão local é limpa mesmo se o servidor já tiver invalidado o token.
    } finally {
      clearSession()
    }
  }

  return {
    user,
    token,
    loading,
    twoFactorChallenge,
    isAuthenticated,
    role,
    merchantRole,
    canManageProducts,
    canRequestRefund,
    canManageUsers,
    setSession,
    clearSession,
    login,
    completeTwoFactor,
    register,
    hydrate,
    logout,
  }
})

function readStoredChallenge(): TwoFactorChallenge | null {
  const raw = sessionStorage.getItem(TWO_FACTOR_KEY)
  if (!raw) {
    return null
  }

  try {
    return JSON.parse(raw) as TwoFactorChallenge
  } catch {
    return null
  }
}
