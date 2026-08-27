<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Auth;

use App\Domain\Auth\Actions\LoginUser;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;

class LoginController extends Controller
{
    public function __invoke(LoginRequest $request, LoginUser $loginUser): JsonResponse
    {
        $result = $loginUser->handle(
            email: $request->string('email')->lower()->toString(),
            password: $request->string('password')->toString(),
            ipAddress: $request->ip(),
            userAgent: $request->userAgent(),
        );

        if ($result->token !== null) {
            return response()->json([
                'data' => [
                    'token' => $result->token,
                    'user' => new UserResource($result->user->load('merchantUsers.merchant')),
                ],
            ]);
        }

        return response()->json([
            'data' => [
                'two_factor_required' => $result->twoFactorRequired,
                'two_factor_setup_required' => $result->twoFactorSetupRequired,
                'challenge_id' => $result->challengeId,
                'otpauth_uri' => $result->otpauthUri,
                'user' => [
                    'email' => $result->user->email,
                    'name' => $result->user->name,
                ],
            ],
        ]);
    }
}
