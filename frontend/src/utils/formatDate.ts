export function formatDate(value: string | null | undefined): string {
  if (!value) {
    return '—'
  }

  const date = value.length <= 10 ? new Date(`${value}T00:00:00`) : new Date(value)

  if (Number.isNaN(date.getTime())) {
    return value
  }

  return new Intl.DateTimeFormat('pt-PT', {
    day: '2-digit',
    month: 'short',
    year: 'numeric',
  }).format(date)
}
