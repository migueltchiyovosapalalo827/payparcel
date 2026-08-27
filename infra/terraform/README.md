# PayParcel staging (AWS)

Terraform do ambiente de **staging** descrito em [docs/10-infraestrutura.md](../../docs/10-infraestrutura.md) §6.

## O que cria

| Recurso | Notas |
|---------|--------|
| VPC + 2 AZ | Subnets públicas (ALB/ECS) e privadas (RDS/Redis/MQ) |
| ECR | Imagens `app` (PHP-FPM) e `nginx` |
| ECS Fargate | Serviços app (nginx+php), worker, scheduler |
| RDS PostgreSQL | Sem IP público, backups 7 dias |
| ElastiCache Redis | Sem acesso público |
| Amazon MQ (RabbitMQ) | `publicly_accessible = false` |
| S3 + CloudFront | PWA; `/api/*` → ALB |
| Secrets Manager | `APP_KEY`, passwords — nunca em código |
| CloudWatch | Logs JSON, alarmes 5xx / fila / reconciliação |

Custos controlados: 1 instância por serviço, Single-AZ, `mq.t3.micro` / `db.t4g.micro` / `cache.t3.micro`. **Não há NAT Gateway** — o ECS corre em subnets públicas (com IP público) e os dados ficam privados.

## Aplicar

```bash
cd infra/terraform
cp terraform.tfvars.example terraform.tfvars
# Preenche aws_region, e opcionalmente domain_name + hosted_zone_id + github_org_repo
terraform init
terraform plan
terraform apply
```

Depois do apply:

1. Configura o secret `AWS_ROLE_ARN` (output `github_actions_role_arn`) e as variáveis de ambiente no GitHub (`AWS_REGION`, etc.).
2. O workflow `deploy.yml` publica imagens no ECR, sincroniza o frontend para o S3 e actualiza o ECS.
3. A URL pública está no output `staging_url`.

### Variáveis GitHub (environment `staging`)

| Variável | Origem Terraform |
|----------|------------------|
| `AWS_ROLE_ARN` | `github_actions_role_arn` |
| `AWS_REGION` | `aws_region` |
| `ECR_APP_REPO` | `ecr_app` |
| `ECR_NGINX_REPO` | `ecr_nginx` |
| `FRONTEND_BUCKET` | `frontend_bucket` |
| `CLOUDFRONT_DISTRIBUTION_ID` | `cloudfront_distribution_id` |
| `ECS_CLUSTER` | `ecs_cluster` |
| `ECS_SERVICE_APP` | `ecs_service_app` |
| `ECS_SERVICE_WORKER` | `ecs_service_worker` |
| `ECS_SERVICE_SCHEDULER` | `ecs_service_scheduler` |
| `STAGING_URL` | `staging_url` |

O OIDC do GitHub (`token.actions.githubusercontent.com`) tem de existir na conta. Se não existir:

```bash
aws iam create-open-id-connect-provider \
  --url https://token.actions.githubusercontent.com \
  --client-id-list sts.amazonaws.com \
  --thumbprint-list 6938fd4d98bab03faadb97b34396831e3780aea1
```

## Secrets

Nenhum secret vai para o Git, imagens ou `tfvars` commitados. A rotação está no runbook [docs/runbooks/rotacao-secrets.md](../../docs/runbooks/rotacao-secrets.md).
