<?php

declare(strict_types=1);

namespace App\Domain\Auth\Exceptions;

use App\Domain\Shared\Exceptions\ApiException;

final class EmailNotVerifiedException extends ApiException
{
    public function __construct()
    {
        parent::__construct('email_not_verified', 'O email ainda não foi verificado.', 403);
    }
}
