<?php

declare(strict_types=1);

namespace App\Domain\Ledger\Concerns;

use App\Domain\Ledger\Exceptions\LedgerImmutableException;
use Illuminate\Database\Eloquent\Model;

trait Immutable
{
    public static function bootImmutable(): void
    {
        static::updating(function (Model $model): void {
            throw LedgerImmutableException::forTable($model->getTable());
        });

        static::deleting(function (Model $model): void {
            throw LedgerImmutableException::forTable($model->getTable());
        });
    }
}
