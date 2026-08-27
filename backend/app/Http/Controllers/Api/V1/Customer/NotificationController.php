<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Customer;

use App\Domain\Notifications\Actions\MarkNotificationRead;
use App\Domain\Notifications\Enums\NotificationChannel;
use App\Domain\Notifications\Models\Notification;
use App\Http\Controllers\Concerns\ResolvesActors;
use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class NotificationController extends Controller
{
    use ResolvesActors;

    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $this->currentUser($request);

        $notifications = Notification::query()
            ->where('user_id', $user->id)
            ->where('channel', NotificationChannel::InApp)
            ->when(
                $request->boolean('unread'),
                fn ($query) => $query->whereNull('read_at'),
            )
            ->latest('id')
            ->paginate(min((int) $request->integer('per_page', 25), 100));

        return NotificationResource::collection($notifications);
    }

    public function markRead(Request $request, string $uuid, MarkNotificationRead $markNotificationRead): NotificationResource
    {
        $notification = Notification::query()
            ->where('user_id', $this->currentUser($request)->id)
            ->where('uuid', $uuid)
            ->firstOrFail();

        return new NotificationResource($markNotificationRead->handle($notification));
    }
}
