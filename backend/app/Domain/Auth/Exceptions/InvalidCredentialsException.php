<?php

declare(strict_types=1);

namespace App\Domain\Auth\Exceptions;

use App\Domain\Shared\Exceptions\ApiException;

final class InvalidCredentialsException extends ApiException
{
    public function __construct()
    {
        parent::__construct('invalid_credentials', 'Credenciais inválidas.', 401);
    }
}
