# ADR-009 — Staging na AWS com ECS Fargate e CloudFront

- Estado: Aceite
- Data: 2026-08-27

## Contexto

A Sprint 9 exige URL pública de staging, deploy sem intervenção, rollback testado, secrets fora do código e dados sem acesso público. O compose local não cumpre o critério de URL pública; EC2+compose duplicaria o modelo de processos (app/worker/scheduler) sem ganhos de observabilidade.

## Decisão

**Terraform** descreve o staging. **S3 + CloudFront** servem a PWA; `/api/*` no mesmo hostname vai para um **ALB + ECS Fargate** (sidecar nginx + PHP-FPM, mais serviços worker e scheduler). **RDS PostgreSQL**, **ElastiCache Redis** e **Amazon MQ (RabbitMQ)** ficam em subnets privadas. Secrets no **Secrets Manager**. Deploy pelo GitHub Actions com **OIDC** (sem access keys). Logs JSON no **CloudWatch** com alarmes de 5xx, profundidade de fila e falha de reconciliação.

O frontend continua a usar `baseURL: '/api/v1'` — um só origin (CloudFront) evita CORS em staging.

## Alternativas consideradas

- **EC2 + docker compose**: mais simples de raciocinar, pior isolamento e rollback (substituição da instância vs. task definition).
- **Elastic Beanstalk / Amplify só para o frontend**: duas pipelines e dois modelos de config; o worker/scheduler Laravel não encaixa bem.
- **SQS em vez de Amazon MQ**: quebrava a paridade com o compose (ADR-007) e o código da fila RabbitMQ.
- **NAT Gateway + ECS privado**: mais correcto em produção; no staging o custo não se justifica — ECS em subnet pública com IP público, dados privados.

## Consequências

- (+) Paridade app/worker/scheduler com o compose; imagens iguais às da CI.
- (+) Rollback = apontar o serviço ECS para a task definition anterior (ensaiado também com `docker-compose.prod.yml` na CI).
- (+) Dados sem IP público; nenhum secret na imagem.
- (−) Primeiro `terraform apply` precisa de imagens no ECR (placeholder `:latest`); o `deploy.yml` preenche-as.
- (−) Sem NAT, o ECS precisa de IP público para ECR/Secrets/CloudWatch.
- (−) URL pública real depende de uma conta AWS configurada; sem credenciais, o critério de smoke/rollback é cumprido na CI via compose de produção.
