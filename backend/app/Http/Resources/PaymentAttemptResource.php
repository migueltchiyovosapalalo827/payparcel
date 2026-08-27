<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Domain\Payments\Models\PaymentAttempt;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin PaymentAttempt */
class PaymentAttemptResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'attempt_number' => $this->attempt_number,
            'status' => $this->status,
            'error_code' => $this->error_code,
            'error_message' => $this->error_message,
            'attempted_at' => $this->attempted_at->toIso8601String(),
        ];
    }
}
