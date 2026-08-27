resource "aws_cloudwatch_metric_alarm" "alb_5xx" {
  alarm_name          = "${local.name}-alb-5xx"
  comparison_operator = "GreaterThanThreshold"
  evaluation_periods  = 1
  metric_name         = "HTTPCode_Target_5XX_Count"
  namespace           = "AWS/ApplicationELB"
  period              = 300
  statistic           = "Sum"
  threshold           = 5
  treat_missing_data  = "notBreaching"
  alarm_description   = "ALB a devolver 5xx no target group da API."

  dimensions = {
    LoadBalancer = aws_lb.this.arn_suffix
  }
}

resource "aws_cloudwatch_metric_alarm" "mq_ready" {
  alarm_name          = "${local.name}-mq-queue-depth"
  comparison_operator = "GreaterThanThreshold"
  evaluation_periods  = 1
  metric_name         = "MessageReadyCount"
  namespace           = "AWS/AmazonMQ"
  period              = 300
  statistic           = "Average"
  threshold           = 100
  treat_missing_data  = "notBreaching"
  alarm_description   = "Fila RabbitMQ (Amazon MQ) acumulada."

  dimensions = {
    Broker = aws_mq_broker.this.broker_name
  }
}

resource "aws_cloudwatch_log_metric_filter" "reconciliation" {
  name           = "${local.name}-reconciliation-failed"
  log_group_name = aws_cloudwatch_log_group.scheduler.name
  pattern        = "reconciliation_failed"

  metric_transformation {
    name      = "ReconciliationFailures"
    namespace = "PayParcel/${var.environment}"
    value     = "1"
  }
}

resource "aws_cloudwatch_metric_alarm" "reconciliation" {
  alarm_name          = "${local.name}-reconciliation-failed"
  comparison_operator = "GreaterThanOrEqualToThreshold"
  evaluation_periods  = 1
  metric_name         = "ReconciliationFailures"
  namespace           = "PayParcel/${var.environment}"
  period              = 300
  statistic           = "Sum"
  threshold           = 1
  treat_missing_data  = "notBreaching"
  alarm_description   = "Job diário de reconciliação do ledger reportou divergências."
}

resource "aws_cloudwatch_dashboard" "this" {
  dashboard_name = local.name
  dashboard_body = jsonencode({
    widgets = [
      {
        type   = "metric"
        x      = 0
        y      = 0
        width  = 12
        height = 6
        properties = {
          title   = "ALB 5xx"
          region  = var.aws_region
          metrics = [["AWS/ApplicationELB", "HTTPCode_Target_5XX_Count", "LoadBalancer", aws_lb.this.arn_suffix]]
          stat    = "Sum"
          period  = 60
        }
      },
      {
        type   = "metric"
        x      = 12
        y      = 0
        width  = 12
        height = 6
        properties = {
          title   = "Amazon MQ ready messages"
          region  = var.aws_region
          metrics = [["AWS/AmazonMQ", "MessageReadyCount", "Broker", aws_mq_broker.this.broker_name]]
          stat    = "Average"
          period  = 60
        }
      }
    ]
  })
}
