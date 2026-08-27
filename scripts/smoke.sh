#!/usr/bin/env bash
set -euo pipefail

base="${1:-http://127.0.0.1:${SMOKE_PORT:-8080}}"
attempts="${2:-30}"

echo "Smoke: ${base}/api/v1/health"

for i in $(seq 1 "${attempts}"); do
  if body="$(curl -fsS --max-time 2 "${base}/api/v1/health" 2>/dev/null)"; then
    if echo "${body}" | grep -q '"status":"ok"'; then
      echo "${body}"
      echo "Smoke OK"
      exit 0
    fi
  fi
  echo "Tentativa ${i}/${attempts} — a aguardar health..."
  sleep 2
done

echo "Smoke falhou: a API não ficou saudável." >&2
exit 1
