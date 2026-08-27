<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Domain\Notifications\Actions\SendDueReminders;
use Illuminate\Console\Command;

class SendDueRemindersCommand extends Command
{
    protected $signature = 'payparcel:send-due-reminders';

    protected $description = 'Despacha notificações D-3 e D-1 para prestações a vencer';

    public function handle(SendDueReminders $sendDueReminders): int
    {
        $result = $sendDueReminders->handle();

        $this->info("{$result['dispatched']} lembrete(s) despachado(s).");

        return self::SUCCESS;
    }
}
