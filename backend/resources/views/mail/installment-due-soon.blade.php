@component('mail::message')
# Prestação a vencer

@if($days === 1)
A prestação **{{ $number }}** de **{{ $amount }}** da encomenda **{{ $reference ?? '—' }}** vence **amanhã** ({{ $dueDate }}).
@else
A prestação **{{ $number }}** de **{{ $amount }}** da encomenda **{{ $reference ?? '—' }}** vence dentro de **{{ $days }} dias** ({{ $dueDate }}).
@endif

Garante que o cartão está activo para a cobrança automática.

Obrigado,<br>
PayParcel
@endcomponent
