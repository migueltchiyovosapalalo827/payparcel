resource "random_password" "db" {
  length  = 24
  special = false
}

resource "random_password" "redis" {
  length  = 24
  special = false
}

resource "random_password" "mq" {
  length  = 24
  special = false
}

resource "random_bytes" "app_key" {
  length = 32
}

resource "random_password" "webhook" {
  length  = 32
  special = false
}

resource "aws_secretsmanager_secret" "app" {
  name                    = "${local.name}/app"
  recovery_window_in_days = 0
}

resource "aws_secretsmanager_secret_version" "app" {
  secret_id = aws_secretsmanager_secret.app.id
  secret_string = jsonencode({
    app_key                  = "base64:${random_bytes.app_key.base64}"
    db_password              = random_password.db.result
    redis_password           = random_password.redis.result
    rabbitmq_password        = random_password.mq.result
    payparcel_webhook_secret = random_password.webhook.result
    db_database              = "payparcel"
    db_username              = "payparcel"
    rabbitmq_user            = "payparcel"
  })
}
