<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Schedule;

Schedule::command('payparcel:mark-overdue-installments')->dailyAt('07:00');
Schedule::command('payparcel:charge-due-installments')->dailyAt('06:00');
Schedule::command('payparcel:retry-failed-payments')->dailyAt('08:00');
Schedule::command('payparcel:send-due-reminders')->dailyAt('09:00');
Schedule::command('payparcel:reconciliation-report')->dailyAt('23:00');
