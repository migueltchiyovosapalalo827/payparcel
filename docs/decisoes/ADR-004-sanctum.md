# ADR-004 — Laravel Sanctum para autenticação da API

- Estado: Aceite
- Data: 2026-08-27

## Contexto

A PWA é uma SPA separada do Laravel que consome a API REST. Precisamos de autenticação por token com revogação, abilities por papel e simplicidade de implementação no MVP.

## Decisão

**Laravel Sanctum** com Bearer tokens (personal access tokens) e abilities por papel (`role:customer`, `role:merchant`, `role:admin`). 2FA TOTP por cima do login.

## Alternativas consideradas

- **Passport (OAuth2 completo)**: authorization server completo é excessivo para primeira parte (não há clients de terceiros no MVP); mais superfície para configurar mal.
- **JWT stateless (pacotes de terceiros)**: revogação imediata de tokens é requisito (logout, mudança de password) — JWTs stateless exigem blacklist, perdendo a vantagem.

## Consequências

- (+) Simples, oficial, revogável, testável.
- (+) Migração futura para OAuth2/OpenID Connect fica prevista (a API já é stateless do ponto de vista do cliente).
- (−) Tokens opacos exigem consulta à BD por request (mitigado por cache — irrelevante à escala do projecto).
