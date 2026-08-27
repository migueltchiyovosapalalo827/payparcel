<?php

declare(strict_types=1);

namespace App\Domain\Auth\Exceptions;

use App\Domain\Shared\Exceptions\ApiException;

final class AccountNotActiveException extends ApiException
{
    public function __construct()
    {
        parent::__construct('account_not_active', 'A conta não está activa.', 403);
    }
}
