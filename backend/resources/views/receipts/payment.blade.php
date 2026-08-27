<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <title>Recibo {{ $payment->uuid }}</title>
    <style>
        body { font-family: sans-serif; color: #111; max-width: 640px; margin: 2rem auto; }
        h1 { font-size: 1.25rem; }
        dl { display: grid; grid-template-columns: 10rem 1fr; gap: .4rem 1rem; }
        dt { color: #555; }
        .muted { color: #666; font-size: .85rem; margin-top: 2rem; }
    </style>
</head>
<body>
    <h1>Recibo PayParcel</h1>
    <dl>
        <dt>Referência</dt>
        <dd>{{ $payment->order?->reference ?? '—' }}</dd>
        <dt>Pagamento</dt>
        <dd>{{ $payment->uuid }}</dd>
        <dt>Valor</dt>
        <dd>{{ $amount }}</dd>
        <dt>Estado</dt>
        <dd>{{ $payment->status->value }}</dd>
        <dt>Data</dt>
        <dd>{{ $payment->paid_at?->toIso8601String() ?? $payment->created_at?->toIso8601String() }}</dd>
        @if($payment->installment)
            <dt>Prestação</dt>
            <dd>{{ $payment->installment->number }} — vencimento {{ $payment->installment->due_date->toDateString() }}</dd>
        @endif
    </dl>
    <p class="muted">Documento gerado automaticamente. PayParcel é um projecto sandbox e não processa dinheiro real.</p>
</body>
</html>
