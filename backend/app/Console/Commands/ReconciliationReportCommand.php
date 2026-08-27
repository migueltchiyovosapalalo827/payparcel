<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Domain\Ledger\Actions\ReconcileLedger;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ReconciliationReportCommand extends Command
{
    protected $signature = 'payparcel:reconciliation-report';

    protected $description = 'Cruza payments captured com o ledger e regista divergências';

    public function handle(ReconcileLedger $reconcileLedger): int
    {
        $report = $reconcileLedger->handle();

        if ($report['balanced']) {
            $this->info('Reconciliação OK: ledger e pagamentos estão alinhados.');

            return self::SUCCESS;
        }

        $missing = count($report['captured_payments_missing_ledger']);
        $unbalanced = count($report['unbalanced_transactions']);
        $mismatches = count($report['installment_payment_mismatches']);

        $this->error("Reconciliação com divergências: {$missing} pagamentos sem ledger, {$unbalanced} transações desbalanceadas, {$mismatches} planos desalinhados.");

        Log::error('reconciliation_failed', [
            'event' => 'reconciliation_failed',
            'captured_payments_missing_ledger' => $missing,
            'unbalanced_transactions' => $unbalanced,
            'installment_payment_mismatches' => $mismatches,
            'report' => $report,
        ]);

        return self::FAILURE;
    }
}
