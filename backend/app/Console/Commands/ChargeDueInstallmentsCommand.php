<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Domain\Payments\Actions\ChargeDueInstallments;
use Illuminate\Console\Command;

class ChargeDueInstallmentsCommand extends Command
{
    protected $signature = 'payparcel:charge-due-installments';

    protected $description = 'Cobra as prestações que vencem hoje com o cartão por omissão do cliente';

    public function handle(ChargeDueInstallments $chargeDueInstallments): int
    {
        $result = $chargeDueInstallments->handle();

        $this->info("{$result['charged']} cobrada(s), {$result['skipped']} ignorada(s).");

        return self::SUCCESS;
    }
}
