<?php

declare(strict_types=1);

namespace App\Domain\Ledger\Exceptions;

use RuntimeException;

final class LedgerImmutableException extends RuntimeException
{
    public static function forTable(string $table): self
    {
        return new self("{$table} is immutable");
    }
}
