data "aws_availability_zones" "available" {
  state = "available"
}

data "aws_caller_identity" "current" {}

locals {
  azs             = slice(data.aws_availability_zones.available.names, 0, 2)
  name            = "payparcel-${var.environment}"
  has_domain      = var.domain_name != ""
  php_image       = var.app_image != "" ? var.app_image : "${aws_ecr_repository.app.repository_url}:latest"
  nginx_image     = var.nginx_image != "" ? var.nginx_image : "${aws_ecr_repository.nginx.repository_url}:latest"
  api_origin      = "api"
  frontend_origin = "frontend"
}
