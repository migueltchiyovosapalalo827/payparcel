# Rotação de secrets

Nenhum secret vive em Git, imagens Docker ou `terraform.tfvars` commitados. A fonte de verdade em staging é o Secrets Manager (`payparcel-staging/app`).

## Segredos geridos

| Chave JSON | Uso |
|------------|-----|
| `app_key` | `APP_KEY` Laravel |
| `db_password` | RDS + `DB_PASSWORD` nas tasks ECS |
| `rabbitmq_password` | Amazon MQ + `RABBITMQ_PASSWORD` |
| `payparcel_webhook_secret` | HMAC dos webhooks do FakePaymentProvider |
| `redis_password` | Reservado; o cluster ElastiCache de staging **não** usa `auth_token` |

O JSON é injectado nas tasks via `valueFrom` (`secrets` da task definition). O Terraform ignora alterações posteriores à task definition (`lifecycle.ignore_changes`) — o deploy actualiza imagens, não este secret.

## Rodar a password da BD

1. Gera uma password nova (sem caracteres que o RDS rejeite; alfanumérica é o mais seguro).
2. Altera a master password no RDS:

```bash
aws rds modify-db-instance \
  --db-instance-identifier payparcel-staging-pg \
  --master-user-password '<nova>' \
  --apply-immediately
```

3. Actualiza o JSON no Secrets Manager (mantém as outras chaves):

```bash
aws secretsmanager get-secret-value --secret-id payparcel-staging/app --query SecretString --output text > /tmp/app.json
# edita db_password
aws secretsmanager put-secret-value --secret-id payparcel-staging/app --secret-string file:///tmp/app.json
rm /tmp/app.json
```

4. Força novas tasks (as tasks antigas ficam com a password antiga em memória):

```bash
aws ecs update-service --cluster payparcel-staging --service payparcel-staging-app --force-new-deployment
aws ecs update-service --cluster payparcel-staging --service payparcel-staging-worker --force-new-deployment
aws ecs update-service --cluster payparcel-staging --service payparcel-staging-scheduler --force-new-deployment
```

5. Smoke: `./scripts/smoke.sh "$STAGING_URL"`.

## Rodar `APP_KEY`

Rodar a `APP_KEY` invalida cookies/sessões cifradas. Em staging (tokens Sanctum + seeders) é aceitável:

1. `php artisan key:generate --show` (local) ou `openssl rand -base64 32` prefixado com `base64:`.
2. Actualiza `app_key` no secret e força deployment como acima.
3. Os utilizadores demo voltam a fazer login.

## Rodar o secret de webhooks

1. Actualiza `payparcel_webhook_secret` no Secrets Manager.
2. Redeploy das tasks.
3. Webhooks em voo assinados com o secret antigo falham a validação (401) — reprocessa os `failed` pelo [runbook de webhooks](reprocessar-webhooks.md) ou dispara de novo no FakePaymentProvider.

## Rodar o GitHub OIDC

O role `payparcel-staging-github-actions` não tem chaves estáticas. Se o ARN mudar (recriação do role), actualiza a variável `AWS_ROLE_ARN` no environment `staging` do GitHub.

## O que nunca fazer

- Meter passwords em `docker-compose.prod.yml` de staging (o ficheiro local é só ensaio CI).
- Commitar `terraform.tfvars` ou `.env`.
- Expor RDS, Redis ou Amazon MQ com `publicly_accessible = true`.
