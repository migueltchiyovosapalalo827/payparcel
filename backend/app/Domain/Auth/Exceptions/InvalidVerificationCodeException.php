<?php

declare(strict_types=1);

namespace App\Domain\Auth\Exceptions;

use App\Domain\Shared\Exceptions\ApiException;

final class InvalidVerificationCodeException extends ApiException
{
    public function __construct()
    {
        parent::__construct('invalid_verification_code', 'Código de verificação inválido ou expirado.', 422);
    }
}
