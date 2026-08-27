<?php

declare(strict_types=1);

namespace App\Http\Controllers\Concerns;

use App\Domain\Shared\Exceptions\BusinessRuleException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

trait RequiresIdempotencyKey
{
    protected function idempotencyKey(Request $request): string
    {
        $key = $request->header('Idempotency-Key');

        if (! is_string($key) || ! Str::isUuid($key)) {
            throw new BusinessRuleException(
                'idempotency_key_required',
                'O header Idempotency-Key (UUID) é obrigatório nesta operação.',
            );
        }

        return $key;
    }
}
