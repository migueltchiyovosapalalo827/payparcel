<?php

declare(strict_types=1);

namespace App\Domain\Shared\Exceptions;

final class InvalidStateTransitionException extends ApiException
{
    public function __construct(string $from, string $to)
    {
        parent::__construct(
            'invalid_state_transition',
            "Transição de estado inválida: {$from} → {$to}.",
            409,
        );
    }
}
