<?php

declare(strict_types=1);

namespace App\Domain\Shared\Exceptions;

final class BusinessRuleException extends ApiException
{
    public function __construct(string $errorCode, string $message, int $status = 422)
    {
        parent::__construct($errorCode, $message, $status);
    }
}
