output "cloudfront_domain" {
  value       = aws_cloudfront_distribution.this.domain_name
  description = "Hostname público do staging (PWA + /api)."
}

output "alb_dns" {
  value = aws_lb.this.dns_name
}

output "ecr_app" {
  value = aws_ecr_repository.app.repository_url
}

output "ecr_nginx" {
  value = aws_ecr_repository.nginx.repository_url
}

output "frontend_bucket" {
  value = aws_s3_bucket.frontend.id
}

output "ecs_cluster" {
  value = aws_ecs_cluster.this.name
}

output "ecs_service_app" {
  value = aws_ecs_service.app.name
}

output "ecs_service_worker" {
  value = aws_ecs_service.worker.name
}

output "ecs_service_scheduler" {
  value = aws_ecs_service.scheduler.name
}

output "cloudfront_distribution_id" {
  value = aws_cloudfront_distribution.this.id
}

output "secret_arn" {
  value     = aws_secretsmanager_secret.app.arn
  sensitive = true
}

output "rds_address" {
  value     = aws_db_instance.this.address
  sensitive = true
}

output "github_actions_role_arn" {
  value = try(aws_iam_role.github_actions[0].arn, null)
}

output "staging_url" {
  value = local.has_domain ? "https://${var.domain_name}" : "https://${aws_cloudfront_distribution.this.domain_name}"
}
