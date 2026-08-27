import 'vue-router'
import type { MerchantUserRole, UserRole } from '@/types/api'

declare module 'vue-router' {
  interface RouteMeta {
    requiresAuth?: boolean
    requiresRole?: UserRole | UserRole[]
    requiresMerchantRole?: MerchantUserRole
    guest?: boolean
    title?: string
    area?: 'customer' | 'merchant' | 'admin'
  }
}
