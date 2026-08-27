<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Auth;

use App\Domain\Auth\Actions\VerifyEmail;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\VerifyEmailRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;

class VerifyEmailController extends Controller
{
    public function __invoke(VerifyEmailRequest $request, VerifyEmail $verifyEmail): JsonResponse
    {
        $user = $verifyEmail->handle(
            email: $request->string('email')->lower()->toString(),
            code: $request->string('code')->toString(),
            ipAddress: $request->ip(),
            userAgent: $request->userAgent(),
        );

        return (new UserResource($user))->response();
    }
}
