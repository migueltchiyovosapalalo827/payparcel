<?php

declare(strict_types=1);

namespace App\Domain\Auth\Exceptions;

use App\Domain\Shared\Exceptions\ApiException;

final class InvalidTotpException extends ApiException
{
    public function __construct()
    {
        parent::__construct('invalid_totp', 'Código 2FA inválido ou expirado.', 401);
    }
}
