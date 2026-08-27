<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Auth;

use App\Domain\Auth\Actions\CompleteTwoFactorChallenge;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TwoFactorController extends Controller
{
    public function __invoke(Request $request, CompleteTwoFactorChallenge $completeTwoFactorChallenge): JsonResponse
    {
        $request->validate([
            'challenge_id' => ['required', 'uuid'],
            'code' => ['required', 'string', 'size:6'],
        ]);

        $result = $completeTwoFactorChallenge->handle(
            $request->string('challenge_id')->toString(),
            $request->string('code')->toString(),
            $request->ip(),
            $request->userAgent(),
        );

        return response()->json([
            'data' => [
                'token' => $result->token,
                'user' => new UserResource($result->user->load('merchantUsers.merchant')),
            ],
        ]);
    }
}
