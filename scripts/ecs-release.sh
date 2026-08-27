#!/usr/bin/env bash
# Actualiza as task definitions ECS com a imagem $IMAGE_TAG e força um novo deployment.
set -euo pipefail

cluster="${ECS_CLUSTER:?}"
app_service="${ECS_SERVICE_APP:?}"
app_repo="${ECR_APP_REPO:?}"
nginx_repo="${ECR_NGINX_REPO:?}"
tag="${IMAGE_TAG:?}"

render_and_update() {
  local family="$1"
  local service="$2"
  local tmp
  tmp="$(mktemp)"

  aws ecs describe-task-definition --task-definition "$family" \
    --query 'taskDefinition' >"$tmp"

  python3 - "$tmp" "$app_repo" "$nginx_repo" "$tag" <<'PY'
import json, sys
path, app_repo, nginx_repo, tag = sys.argv[1:5]
with open(path) as fh:
    td = json.load(fh)
for key in ("taskDefinitionArn", "revision", "status", "requiresAttributes",
            "compatibilities", "registeredAt", "registeredBy"):
    td.pop(key, None)
for container in td.get("containerDefinitions", []):
    image = container.get("image", "")
    name = container.get("name")
    if name in {"app", "worker", "scheduler"} or "app" in image:
        container["image"] = f"{app_repo}:{tag}"
    if name == "nginx" or "nginx" in image:
        container["image"] = f"{nginx_repo}:{tag}"
with open(path, "w") as fh:
    json.dump(td, fh)
PY

  new_arn="$(aws ecs register-task-definition --cli-input-json "file://$tmp" --query 'taskDefinition.taskDefinitionArn' --output text)"
  aws ecs update-service --cluster "$cluster" --service "$service" --task-definition "$new_arn" >/dev/null
  echo "Actualizado $service → $new_arn"
  aws ecs wait services-stable --cluster "$cluster" --services "$service"
  rm -f "$tmp"
}

render_and_update "${cluster}-app" "$app_service"
if [ -n "${ECS_SERVICE_WORKER:-}" ]; then
  render_and_update "${cluster}-worker" "$ECS_SERVICE_WORKER"
fi
if [ -n "${ECS_SERVICE_SCHEDULER:-}" ]; then
  render_and_update "${cluster}-scheduler" "$ECS_SERVICE_SCHEDULER"
fi
