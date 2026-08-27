<?php

declare(strict_types=1);

namespace App\Domain\Orders\Services;

use Illuminate\Support\Facades\DB;

/**
 * Gera referências únicas ORD-YYYY-NNNNN com contador anual,
 * seguro sob concorrência (lock na linha do ano).
 * Deve ser chamado dentro de uma transação de base de dados.
 */
final readonly class OrderReferenceGenerator
{
    public function next(): string
    {
        $year = (int) now()->format('Y');

        $updated = DB::table('order_sequences')
            ->where('year', $year)
            ->lockForUpdate()
            ->first();

        if ($updated === null) {
            DB::table('order_sequences')->insert(['year' => $year, 'last_number' => 0]);
        }

        DB::table('order_sequences')->where('year', $year)->increment('last_number');

        /** @var object{last_number: int} $row */
        $row = DB::table('order_sequences')->where('year', $year)->first();

        return sprintf('ORD-%d-%05d', $year, $row->last_number);
    }
}
