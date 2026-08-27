<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Domain\Installments\Actions\MarkOverdueInstallments;
use Illuminate\Console\Command;

class MarkOverdueInstallmentsCommand extends Command
{
    protected $signature = 'payparcel:mark-overdue-installments';

    protected $description = 'Marca como overdue as prestações pending com vencimento no passado';

    public function handle(MarkOverdueInstallments $markOverdueInstallments): int
    {
        $count = $markOverdueInstallments->handle();

        $this->info("{$count} prestação(ões) marcada(s) como overdue.");

        return self::SUCCESS;
    }
}
