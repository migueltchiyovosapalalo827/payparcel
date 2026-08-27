variable "aws_region" {
  type        = string
  description = "Região AWS do staging (dados + ECS)."
  default     = "eu-west-1"
}

variable "environment" {
  type    = string
  default = "staging"
}

variable "vpc_cidr" {
  type    = string
  default = "10.42.0.0/16"
}

variable "domain_name" {
  type        = string
  description = "Domínio público (vazio = usar o hostname do CloudFront)."
  default     = ""
}

variable "hosted_zone_id" {
  type        = string
  description = "Hosted zone Route 53. Obrigatório se domain_name estiver definido."
  default     = ""
}

variable "desired_count" {
  type        = number
  description = "Réplicas Fargate do serviço app (nginx + php-fpm)."
  default     = 1
}

variable "app_image" {
  type        = string
  description = "URI da imagem PHP no ECR (preenchida pelo deploy)."
  default     = ""
}

variable "nginx_image" {
  type        = string
  description = "URI da imagem Nginx no ECR."
  default     = ""
}

variable "github_org_repo" {
  type        = string
  description = "owner/repo para o OIDC do GitHub Actions. Vazio desactiva o role."
  default     = ""
}
