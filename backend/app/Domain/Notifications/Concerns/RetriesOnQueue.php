<?php

declare(strict_types=1);

namespace App\Domain\Notifications\Concerns;

trait RetriesOnQueue
{
    public int $tries = 5;

    /** @return list<int> */
    public function backoff(): array
    {
        return [30, 60, 300, 900];
    }
}
