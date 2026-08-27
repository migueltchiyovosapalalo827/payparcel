<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Customer;

use App\Domain\Assistant\Actions\AskAssistant;
use App\Http\Controllers\Concerns\ResolvesActors;
use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\AskAssistantRequest;
use Illuminate\Http\JsonResponse;

class AssistantController extends Controller
{
    use ResolvesActors;

    public function __invoke(AskAssistantRequest $request, AskAssistant $askAssistant): JsonResponse
    {
        $result = $askAssistant->handle(
            $this->currentCustomer($request),
            $this->currentUser($request),
            $request->string('question')->toString(),
            $request->ip(),
            $request->userAgent(),
        );

        return response()->json(['data' => $result]);
    }
}
