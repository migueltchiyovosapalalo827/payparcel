const labels: Record<string, string> = {
  draft: 'Rascunho',
  pending_approval: 'A aguardar aprovação',
  approved: 'Aprovada',
  declined: 'Recusada',
  confirmed: 'Confirmada',
  cancelled: 'Cancelada',
  pending: 'Pendente',
  processing: 'A processar',
  paid: 'Paga',
  overdue: 'Em atraso',
  captured: 'Capturado',
  failed: 'Falhado',
  refunded: 'Reembolsado',
  active: 'Activo',
  blocked: 'Bloqueado',
  suspended: 'Suspenso',
  inactive: 'Inactivo',
  pending_verification: 'A aguardar verificação',
  received: 'Recebido',
  ignored: 'Ignorado',
  processed: 'Processado',
  succeeded: 'Com sucesso',
  low: 'Baixo',
  medium: 'Médio',
  high: 'Alto',
  manual_review: 'Revisão manual',
  operator: 'Operador',
  manager: 'Gestor',
  admin: 'Admin',
  visa: 'Visa',
  mastercard: 'Mastercard',
  amex: 'Amex',
}

export function statusLabel(status: string): string {
  return labels[status] ?? status
}

export function statusTone(status: string): 'ok' | 'warn' | 'danger' | 'muted' {
  if (['paid', 'captured', 'approved', 'confirmed', 'active', 'processed', 'succeeded', 'low'].includes(status)) {
    return 'ok'
  }
  if (['pending', 'processing', 'pending_approval', 'draft', 'received', 'medium', 'manual_review'].includes(status)) {
    return 'warn'
  }
  if (['failed', 'overdue', 'declined', 'cancelled', 'blocked', 'suspended', 'high'].includes(status)) {
    return 'danger'
  }
  return 'muted'
}
