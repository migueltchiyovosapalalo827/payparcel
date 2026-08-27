<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Domain\Payments\Actions\RetryFailedPayments;
use Illuminate\Console\Command;

class RetryFailedPaymentsCommand extends Command
{
    protected $signature = 'payparcel:retry-failed-payments';

    protected $description = 'Retenta pagamentos falhados em D+1 e D+3 após o vencimento';

    public function handle(RetryFailedPayments $retryFailedPayments): int
    {
        $result = $retryFailedPayments->handle();

        $this->info("{$result['retried']} retentada(s), {$result['skipped']} ignorada(s).");

        return self::SUCCESS;
    }
}
