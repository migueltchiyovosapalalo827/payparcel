<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Customer;

use App\Domain\Notifications\Actions\SubscribeToPush;
use App\Domain\Notifications\Models\PushSubscription;
use App\Http\Controllers\Concerns\ResolvesActors;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PushSubscriptionController extends Controller
{
    use ResolvesActors;

    public function vapidKey(): JsonResponse
    {
        return response()->json([
            'data' => [
                'public_key' => config('payparcel.vapid.public_key') ?: null,
            ],
        ]);
    }

    public function store(Request $request, SubscribeToPush $subscribeToPush): JsonResponse
    {
        $validated = $request->validate([
            'endpoint' => ['required', 'url', 'max:2048'],
            'keys.p256dh' => ['required', 'string', 'max:255'],
            'keys.auth' => ['required', 'string', 'max:255'],
        ]);

        $subscribeToPush->handle(
            $this->currentUser($request),
            $validated['endpoint'],
            $validated['keys']['p256dh'],
            $validated['keys']['auth'],
        );

        return response()->json(['data' => ['subscribed' => true]], 201);
    }

    public function destroy(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'endpoint' => ['required', 'string', 'max:2048'],
        ]);

        PushSubscription::query()
            ->where('user_id', $this->currentUser($request)->id)
            ->where('endpoint_hash', hash('sha256', $validated['endpoint']))
            ->delete();

        return response()->json(['data' => ['subscribed' => false]]);
    }
}
