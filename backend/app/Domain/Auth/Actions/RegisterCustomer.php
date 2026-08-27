<?php

declare(strict_types=1);

namespace App\Domain\Auth\Actions;

use App\Domain\Audit\Actions\RecordAuditLog;
use App\Domain\Audit\Enums\AuditAction;
use App\Domain\Auth\DTOs\RegisterCustomerData;
use App\Domain\Auth\Enums\UserRole;
use App\Domain\Auth\Enums\UserStatus;
use App\Domain\Auth\Models\User;
use App\Domain\Customers\Enums\CustomerStatus;
use App\Domain\Customers\Models\Customer;
use Illuminate\Support\Facades\DB;

final readonly class RegisterCustomer
{
    public function __construct(
        private SendEmailVerificationCode $sendEmailVerificationCode,
        private RecordAuditLog $recordAuditLog,
    ) {}

    public function handle(RegisterCustomerData $data): User
    {
        $user = DB::transaction(function () use ($data): User {
            $user = User::create([
                'name' => $data->name,
                'email' => $data->email,
                'password' => $data->password,
                'role' => UserRole::Customer,
                'status' => UserStatus::Active,
            ]);

            Customer::create([
                'user_id' => $user->id,
                'full_name' => $data->name,
                'status' => CustomerStatus::PendingVerification,
            ]);

            $this->recordAuditLog->handle(
                action: AuditAction::UserRegistered,
                actor: $user,
                entity: $user,
                ipAddress: $data->ipAddress,
                userAgent: $data->userAgent,
            );

            return $user;
        });

        $this->sendEmailVerificationCode->handle($user);

        return $user;
    }
}
