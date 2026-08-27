<?php

declare(strict_types=1);

namespace App\Domain\Payments\Models;

use App\Domain\Payments\Enums\WebhookStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $provider
 * @property string $event_id
 * @property string $event_type
 * @property array<string, mixed> $payload
 * @property string $signature
 * @property WebhookStatus $status
 * @property Carbon|null $processed_at
 * @property string|null $error_message
 */
class Webhook extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'provider',
        'event_id',
        'event_type',
        'payload',
        'signature',
        'status',
        'processed_at',
        'error_message',
    ];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'status' => WebhookStatus::class,
            'processed_at' => 'datetime',
        ];
    }
}
