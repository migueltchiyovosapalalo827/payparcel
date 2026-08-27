<?php

declare(strict_types=1);

namespace App\Domain\Ledger\Actions;

use App\Domain\Ledger\DTOs\LedgerEntryData;
use App\Domain\Ledger\Enums\EntryDirection;
use App\Domain\Ledger\Enums\LedgerTransactionType;
use App\Domain\Ledger\Exceptions\UnbalancedLedgerException;
use App\Domain\Ledger\Models\LedgerTransaction;
use Illuminate\Database\UniqueConstraintViolationException;
use InvalidArgumentException;

final readonly class PostLedgerTransaction
{
    /**
     * @param  list<LedgerEntryData>  $entries
     */
    public function handle(
        LedgerTransactionType $type,
        string $referenceType,
        int $referenceId,
        array $entries,
        ?string $description = null,
    ): LedgerTransaction {
        $existing = LedgerTransaction::query()
            ->where('type', $type)
            ->where('reference_type', $referenceType)
            ->where('reference_id', $referenceId)
            ->first();

        if ($existing !== null) {
            return $existing;
        }

        $this->assertBalanced($entries);

        try {
            $transaction = LedgerTransaction::create([
                'type' => $type,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'description' => $description,
            ]);

            foreach ($entries as $entry) {
                $transaction->entries()->create([
                    'account_id' => $entry->account->id,
                    'direction' => $entry->direction,
                    'amount' => $entry->amount,
                    'currency' => $entry->currency,
                ]);
            }
        } catch (UniqueConstraintViolationException) {
            /** @var LedgerTransaction $replayed */
            $replayed = LedgerTransaction::query()
                ->where('type', $type)
                ->where('reference_type', $referenceType)
                ->where('reference_id', $referenceId)
                ->firstOrFail();

            return $replayed;
        }

        return $transaction;
    }

    /**
     * @param  list<LedgerEntryData>  $entries
     */
    private function assertBalanced(array $entries): void
    {
        if (count($entries) < 2) {
            throw new InvalidArgumentException('Uma transação do ledger precisa de pelo menos duas entradas.');
        }

        $debits = 0;
        $credits = 0;
        $currency = $entries[0]->currency;

        foreach ($entries as $entry) {
            if ($entry->amount < 1) {
                throw new InvalidArgumentException('O montante de uma entrada do ledger tem de ser positivo.');
            }

            if ($entry->currency !== $currency) {
                throw new InvalidArgumentException('Todas as entradas de uma transação têm de partilhar a mesma moeda.');
            }

            if ($entry->direction === EntryDirection::Debit) {
                $debits += $entry->amount;
            } else {
                $credits += $entry->amount;
            }
        }

        if ($debits !== $credits) {
            throw new UnbalancedLedgerException($debits, $credits);
        }
    }
}
