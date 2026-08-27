@component('mail::message')
# Pagamento confirmado

O pagamento de **{{ $amount }}** da encomenda **{{ $reference ?? '—' }}** foi confirmado.

@if($installmentNumber)
Prestação: {{ $installmentNumber }}
@endif

Podes consultar o recibo na área de cliente.

Obrigado,<br>
PayParcel
@endcomponent
