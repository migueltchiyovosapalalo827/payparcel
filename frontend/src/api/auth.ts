import type { TwoFactorChallenge, User } from '@/types/api'
import { api } from './client'
import { unwrapData } from './unwrap'

interface AuthenticatedLogin {
  token: string
  user: User
}

export type LoginResponse = AuthenticatedLogin | TwoFactorChallenge

export function isTwoFactorChallenge(result: LoginResponse): result is TwoFactorChallenge {
  return 'challenge_id' in result
}

export async function login(email: string, password: string): Promise<LoginResponse> {
  const { data } = await api.post<{ data: LoginResponse }>('/auth/login', { email, password })
  return unwrapData(data)
}

export async function completeTwoFactor(challengeId: string, code: string): Promise<AuthenticatedLogin> {
  const { data } = await api.post<{ data: AuthenticatedLogin }>('/auth/two-factor', {
    challenge_id: challengeId,
    code,
  })
  return unwrapData(data)
}

export async function register(payload: {
  name: string
  email: string
  password: string
  password_confirmation: string
}): Promise<User> {
  const { data } = await api.post<{ data: User }>('/auth/register', payload)
  return unwrapData(data)
}

export async function fetchMe(): Promise<User> {
  const { data } = await api.get<{ data: User }>('/auth/me')
  return unwrapData(data)
}

export async function logout(): Promise<void> {
  await api.post('/auth/logout')
}

export async function verifyEmail(email: string, code: string): Promise<User> {
  const { data } = await api.post<{ data: User }>('/auth/verify-email', { email, code })
  return unwrapData(data)
}

export async function forgotPassword(email: string): Promise<string> {
  const { data } = await api.post<{ data: { message: string } }>('/auth/forgot-password', { email })
  return unwrapData(data).message
}

export async function resetPassword(payload: {
  token: string
  email: string
  password: string
  password_confirmation: string
}): Promise<void> {
  await api.post('/auth/reset-password', payload)
}
