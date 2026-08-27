<?php

declare(strict_types=1);

namespace App\Domain\Shared\Exceptions;

use Exception;

abstract class ApiException extends Exception
{
    public function __construct(
        public readonly string $errorCode,
        string $message,
        public readonly int $status,
    ) {
        parent::__construct($message);
    }
}
