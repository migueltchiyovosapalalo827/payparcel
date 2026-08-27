<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Webhooks;

use App\Domain\Payments\Actions\ProcessProviderWebhook;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentProviderWebhookController extends Controller
{
    public function __invoke(Request $request, ProcessProviderWebhook $processWebhook): JsonResponse
    {
        $result = $processWebhook->handle(
            $request->getContent(),
            $request->header('X-Provider-Signature'),
        );

        return response()->json([
            'data' => [
                'received' => true,
                'duplicate' => $result['duplicate'],
            ],
        ]);
    }
}
