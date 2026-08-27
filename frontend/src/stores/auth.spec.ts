import { createPinia, setActivePinia } from 'pinia'
import { beforeEach, describe, expect, it } from 'vitest'
import { useAuthStore } from './auth'
import type { User } from '@/types/api'

const user: User = {
  uuid: '11111111-1111-4111-8111-111111111111',
  name: 'Miguel',
  email: 'miguel@demo.test',
  role: 'customer',
  status: 'active',
  email_verified: true,
  two_factor_enabled: false,
}

describe('useAuthStore', () => {
  beforeEach(() => {
    localStorage.clear()
    setActivePinia(createPinia())
  })

  it('persists the token in localStorage', () => {
    const auth = useAuthStore()
    auth.setSession('test-token', user)
    expect(localStorage.getItem('payparcel.token')).toBe('test-token')
    expect(auth.isAuthenticated).toBe(true)
    expect(auth.role).toBe('customer')
  })

  it('clears the session on logout of local state', () => {
    const auth = useAuthStore()
    auth.setSession('test-token', user)
    auth.clearSession()
    expect(localStorage.getItem('payparcel.token')).toBeNull()
    expect(auth.isAuthenticated).toBe(false)
  })
})
