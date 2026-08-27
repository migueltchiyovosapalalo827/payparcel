@component('mail::message')
# Pagamento falhado

Não foi possível cobrar **{{ $amount }}** da encomenda **{{ $reference ?? '—' }}**.

Motivo: {{ $reason }}

Verifica o método de pagamento ou tenta novamente.

Obrigado,<br>
PayParcel
@endcomponent
