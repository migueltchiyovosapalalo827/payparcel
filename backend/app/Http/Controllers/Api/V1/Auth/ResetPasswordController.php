<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Auth;

use App\Domain\Audit\Actions\RecordAuditLog;
use App\Domain\Audit\Enums\AuditAction;
use App\Domain\Auth\Models\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ResetPasswordRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;

class ResetPasswordController extends Controller
{
    public function __invoke(ResetPasswordRequest $request, RecordAuditLog $recordAuditLog): JsonResponse
    {
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) use ($request, $recordAuditLog): void {
                $user->forceFill(['password' => $password])->save();

                // Revoga todas as sessões existentes após alteração de password.
                $user->tokens()->delete();

                $recordAuditLog->handle(
                    action: AuditAction::PasswordReset,
                    actor: $user,
                    entity: $user,
                    ipAddress: $request->ip(),
                    userAgent: $request->userAgent(),
                );
            },
        );

        if ($status !== Password::PasswordReset) {
            throw ValidationException::withMessages([
                'token' => ['Token de recuperação inválido ou expirado.'],
            ]);
        }

        return response()->json(['data' => ['message' => 'Password alterada com sucesso.']]);
    }
}
