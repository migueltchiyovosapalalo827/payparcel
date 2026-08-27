<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'pgsql') {
            DB::unprepared(<<<'SQL'
                CREATE OR REPLACE FUNCTION payparcel_forbid_ledger_mutation()
                RETURNS trigger AS $$
                BEGIN
                    RAISE EXCEPTION '% is immutable', TG_TABLE_NAME;
                END;
                $$ LANGUAGE plpgsql;

                CREATE TRIGGER ledger_transactions_immutable
                    BEFORE UPDATE OR DELETE ON ledger_transactions
                    FOR EACH ROW EXECUTE PROCEDURE payparcel_forbid_ledger_mutation();

                CREATE TRIGGER ledger_entries_immutable
                    BEFORE UPDATE OR DELETE ON ledger_entries
                    FOR EACH ROW EXECUTE PROCEDURE payparcel_forbid_ledger_mutation();
            SQL);

            return;
        }

        if ($driver === 'sqlite') {
            DB::unprepared(<<<'SQL'
                CREATE TRIGGER ledger_transactions_no_update BEFORE UPDATE ON ledger_transactions
                BEGIN
                    SELECT RAISE(ABORT, 'ledger_transactions is immutable');
                END;

                CREATE TRIGGER ledger_transactions_no_delete BEFORE DELETE ON ledger_transactions
                BEGIN
                    SELECT RAISE(ABORT, 'ledger_transactions is immutable');
                END;

                CREATE TRIGGER ledger_entries_no_update BEFORE UPDATE ON ledger_entries
                BEGIN
                    SELECT RAISE(ABORT, 'ledger_entries is immutable');
                END;

                CREATE TRIGGER ledger_entries_no_delete BEFORE DELETE ON ledger_entries
                BEGIN
                    SELECT RAISE(ABORT, 'ledger_entries is immutable');
                END;
            SQL);
        }
    }

    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'pgsql') {
            DB::unprepared(<<<'SQL'
                DROP TRIGGER IF EXISTS ledger_entries_immutable ON ledger_entries;
                DROP TRIGGER IF EXISTS ledger_transactions_immutable ON ledger_transactions;
                DROP FUNCTION IF EXISTS payparcel_forbid_ledger_mutation();
            SQL);

            return;
        }

        if ($driver === 'sqlite') {
            DB::unprepared(<<<'SQL'
                DROP TRIGGER IF EXISTS ledger_entries_no_delete;
                DROP TRIGGER IF EXISTS ledger_entries_no_update;
                DROP TRIGGER IF EXISTS ledger_transactions_no_delete;
                DROP TRIGGER IF EXISTS ledger_transactions_no_update;
            SQL);
        }
    }
};
