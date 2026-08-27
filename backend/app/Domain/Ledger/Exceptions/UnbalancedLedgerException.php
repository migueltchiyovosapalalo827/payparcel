<?php

declare(strict_types=1);

namespace App\Domain\Ledger\Exceptions;

use App\Domain\Shared\Exceptions\ApiException;

final class UnbalancedLedgerException extends ApiException
{
    public function __construct(int $debits, int $credits)
    {
        parent::__construct(
            'unbalanced_ledger',
            "A transação do ledger não balanceia: débitos {$debits} ≠ créditos {$credits}.",
            500,
        );
    }
}
