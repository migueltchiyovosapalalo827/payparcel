#!/usr/bin/env bash
# Ensaio de rollback: pára o app (deploy partido), confirma smoke a falhar, restaura.
set -euo pipefail

root="$(cd "$(dirname "$0")/.." && pwd)"
cd "${root}"

compose=(docker compose -f docker-compose.prod.yml)

port="${SMOKE_PORT:-8080}"
base="http://127.0.0.1:${port}"

echo "==> Baseline: API saudável"
./scripts/smoke.sh "${base}" 20

echo "==> Simular deploy partido (app parado)"
"${compose[@]}" stop app

if ./scripts/smoke.sh "${base}" 4; then
  echo "Esperava falha de smoke com o app parado." >&2
  "${compose[@]}" start app
  exit 1
fi

echo "==> Rollback: restaurar o app"
"${compose[@]}" start app
./scripts/smoke.sh "${base}" 20
echo "Rollback ensaiado com sucesso."
