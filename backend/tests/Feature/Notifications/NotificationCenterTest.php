<?php

declare(strict_types=1);

use App\Domain\Customers\Models\Customer;
use App\Domain\Notifications\Enums\NotificationChannel;
use App\Domain\Notifications\Models\Notification;

it('lists only the authenticated customer in-app notifications', function () {
    $customer = Customer::factory()->create();
    $other = Customer::factory()->create();

    Notification::factory()->for($customer->user, 'user')->create(['title' => 'A tua']);
    Notification::factory()->for($other->user, 'user')->create(['title' => 'Outra']);
    Notification::factory()->for($customer->user, 'user')->create([
        'channel' => NotificationChannel::Email,
        'title' => 'Email',
    ]);

    $this->withToken(tokenFor($customer->user))
        ->getJson('/api/v1/customer/notifications')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.title', 'A tua');
});

it('marks a notification as read', function () {
    $customer = Customer::factory()->create();
    $notification = Notification::factory()->for($customer->user, 'user')->unread()->create();

    $response = $this->withToken(tokenFor($customer->user))
        ->putJson("/api/v1/customer/notifications/{$notification->uuid}/read");

    $response->assertOk();

    expect($response->json('data.read_at'))->not->toBeNull()
        ->and($notification->fresh()?->read_at)->not->toBeNull();
});

it('returns 404 when marking another customer notification as read', function () {
    $customer = Customer::factory()->create();
    $other = Notification::factory()->create();

    $this->withToken(tokenFor($customer->user))
        ->putJson("/api/v1/customer/notifications/{$other->uuid}/read")
        ->assertNotFound();
});
