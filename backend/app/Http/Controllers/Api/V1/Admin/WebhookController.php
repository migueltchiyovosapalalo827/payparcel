<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Domain\Payments\Actions\ReprocessWebhook;
use App\Domain\Payments\Enums\WebhookStatus;
use App\Domain\Payments\Models\Webhook;
use App\Http\Controllers\Concerns\ResolvesActors;
use App\Http\Controllers\Controller;
use App\Http\Resources\WebhookResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;

class WebhookController extends Controller
{
    use ResolvesActors;

    public function index(Request $request): AnonymousResourceCollection
    {
        $request->validate([
            'status' => ['sometimes', Rule::enum(WebhookStatus::class)],
        ]);

        $webhooks = Webhook::query()
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->latest('id')
            ->paginate(min((int) $request->integer('per_page', 25), 100));

        return WebhookResource::collection($webhooks);
    }

    public function reprocess(Request $request, int $id, ReprocessWebhook $reprocessWebhook): WebhookResource
    {
        $webhook = Webhook::query()->findOrFail($id);

        $updated = $reprocessWebhook->handle(
            $webhook,
            $this->currentUser($request),
            $request->ip(),
            $request->userAgent(),
        );

        return new WebhookResource($updated);
    }
}
