@component('mail::message')
# Reembolso concluído

O reembolso de **{{ $amount }}** da encomenda **{{ $reference ?? '—' }}** foi concluído.

O valor será creditado no método de pagamento original.

Obrigado,<br>
PayParcel
@endcomponent
