# ADR-003 — PWA antes de app nativa Flutter

- Estado: Aceite
- Data: 2026-08-27

## Contexto

O plano inicial considerava uma app mobile Flutter para os clientes. O autor domina Vue; uma app financeira exige presença em mobile e desktop; manter duas bases de código (web + Flutter) duplica esforço no MVP.

## Decisão

A primeira versão do frontend é uma única **PWA** (Vue 3 + TypeScript) responsiva e instalável, servindo clientes, merchants e admins. Uma app nativa (Flutter) só será considerada depois, se o projecto o justificar.

## Alternativas consideradas

- **Flutter desde o início**: nova linguagem (Dart) + nova base de código antes de existir backend; atrasa o MVP e não aproveita a experiência Vue.
- **Web simples sem PWA**: perde instalação no telemóvel, offline e push — funcionalidades relevantes para uma app de prestações (lembretes de vencimento).

## Consequências

- (+) Uma base de código, stack já dominada, deploy simples (estáticos em S3/CloudFront).
- (+) Push notifications e instalação cobrem os casos de uso mobile do MVP.
- (−) Sem acesso a APIs nativas profundas (aceitável: não são necessárias).
- (−) Push no iOS tem limitações de Web Push (aceite no MVP).
