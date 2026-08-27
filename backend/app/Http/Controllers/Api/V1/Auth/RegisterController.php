<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Auth;

use App\Domain\Auth\Actions\RegisterCustomer;
use App\Domain\Auth\DTOs\RegisterCustomerData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;

class RegisterController extends Controller
{
    public function __invoke(RegisterRequest $request, RegisterCustomer $registerCustomer): JsonResponse
    {
        $user = $registerCustomer->handle(new RegisterCustomerData(
            name: $request->string('name')->toString(),
            email: $request->string('email')->lower()->toString(),
            password: $request->string('password')->toString(),
            ipAddress: $request->ip(),
            userAgent: $request->userAgent(),
        ));

        return (new UserResource($user))->response()->setStatusCode(201);
    }
}
