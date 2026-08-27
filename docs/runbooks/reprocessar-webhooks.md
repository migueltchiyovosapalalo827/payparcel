# Reprocessar webhooks

Eventos do provider ficam na tabela `webhooks`. A entrega é idempotente (`UNIQUE(provider, event_id)`). Só eventos em estado `failed` podem ser reprocessados — um `processed` não volta a aplicar efeitos.

## Pela PWA (preferido)

1. Entra como admin (`admin@payparcel.test`) com 2FA.
2. Abre `/admin` → Webhooks.
3. Filtra ou localiza o evento `failed`.
4. **Reprocessar**. O backend chama `ReprocessWebhook` e devolve o recurso actualizado.

Critério de sucesso: o webhook passa a `processed` e o pagamento/prestação reflecte o evento (ex.: cartão `4242` → `captured`).

## Pela API

```bash
curl -X POST "$STAGING_URL/api/v1/admin/webhooks/{id}/reprocess" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json"
```

Respostas típicas:

- `200` — reprocessado.
- `409` `webhook_not_reprocessable` — o evento não está `failed`.
- `401` / `403` — token em falta ou papel sem permissão de admin.

## Quando o alarme dispara

Não há alarme específico de webhooks. Se a fila Amazon MQ acumular (`MessageReadyCount`) ou a API devolver 5xx, trata primeiro a causa (worker parado, secret HMAC rodado, RDS). Depois reprocessa os `failed` residual.

Assinatura HMAC inválida **não** persiste o evento (401). Nesse caso o provider tem de reenviar; não há linha para reprocessar.
