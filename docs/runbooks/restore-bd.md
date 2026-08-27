# Restore da base de dados (RDS)

Staging usa RDS PostgreSQL com backups automáticos (retenção 7 dias) e *point-in-time recovery*. Um snapshot que nunca foi restaurado não conta como backup.

## Quando usar

- Corrupção de dados ou migração falhada em staging.
- Ensaio periódico (pelo menos após o primeiro `terraform apply`).

## Restaurar para um instante (PITR)

1. Identifica o identificador da instância (`terraform output rds_address` ou consola RDS). O identificador Terraform é `payparcel-staging-pg`.
2. Na consola RDS (ou CLI), cria uma **nova** instância a partir de um instante:

```bash
aws rds restore-db-instance-to-point-in-time \
  --source-db-instance-identifier payparcel-staging-pg \
  --target-db-instance-identifier payparcel-staging-pg-restore \
  --restore-time "2026-08-27T12:00:00Z" \
  --db-subnet-group-name payparcel-staging-db \
  --vpc-security-group-ids <sg-data> \
  --no-publicly-accessible \
  --db-instance-class db.t4g.micro
```

3. Espera `available`. Actualiza `DB_HOST` no Secrets Manager **ou** aponta o ECS para a nova instância (nova task definition) e faz `aws ecs update-service --force-new-deployment`.
4. Smoke: `./scripts/smoke.sh "$STAGING_URL"`.
5. Quando estiveres confiante, apaga a instância antiga. Não uses `publicly_accessible=true`.

## Restaurar a partir de um snapshot

```bash
aws rds restore-db-instance-from-db-snapshot \
  --db-instance-identifier payparcel-staging-pg-restore \
  --db-snapshot-identifier <snapshot> \
  --db-subnet-group-name payparcel-staging-db \
  --vpc-security-group-ids <sg-data> \
  --no-publicly-accessible
```

## Verificação

- `GET /api/v1/health` → `status=ok` e `services.database=ok`.
- Login com contas seed (`admin@payparcel.test`) se o restore incluir o dump após `migrate --seed`.
- Relatório de reconciliação: `php artisan payparcel:reconciliation-report` no scheduler/app.

## Notas

- A instância original fica intacta até a troca — não faz restore in-place.
- Staging tem `skip_final_snapshot = true` no Terraform: um `terraform destroy` **não** guarda snapshot final. Faz um snapshot manual antes de destruir.
- Dados de staging são seeders de demo; mesmo assim o RDS não tem IP público.
