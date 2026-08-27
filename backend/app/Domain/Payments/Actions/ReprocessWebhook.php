<?php

declare(strict_types=1);

namespace App\Domain\Payments\Actions;

use App\Domain\Audit\Actions\RecordAuditLog;
use App\Domain\Audit\Enums\AuditAction;
use App\Domain\Auth\Models\User;
use App\Domain\Payments\Enums\WebhookStatus;
use App\Domain\Payments\Models\Webhook;
use App\Domain\Shared\Exceptions\BusinessRuleException;
use Throwable;

final readonly class ReprocessWebhook
{
    public function __construct(
        private ProcessProviderWebhook $processProviderWebhook,
        private RecordAuditLog $recordAuditLog,
    ) {}

    public function handle(Webhook $webhook, User $actor, ?string $ip, ?string $userAgent): Webhook
    {
        if ($webhook->status !== WebhookStatus::Failed) {
            throw new BusinessRuleException('webhook_not_reprocessable', 'Só é possível reprocessar eventos failed.', 409);
        }

        try {
            $status = $this->processProviderWebhook->process($webhook);
            $webhook->status = $status;
            $webhook->processed_at = now();
            $webhook->error_message = null;
            $webhook->save();
        } catch (Throwable $e) {
            $webhook->status = WebhookStatus::Failed;
            $webhook->error_message = $e->getMessage();
            $webhook->save();
        }

        $this->recordAuditLog->handle(
            action: AuditAction::WebhookReprocessed,
            actor: $actor,
            entity: $webhook,
            newValues: ['status' => $webhook->status->value],
            ipAddress: $ip,
            userAgent: $userAgent,
        );

        return $webhook;
    }
}
