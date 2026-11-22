<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Loaded by withBroadcasting() in bootstrap/app.php. Laravel strips the
| "private-" / "presence-" prefix before matching, so the names below are
| written WITHOUT those prefixes. All checks mirror the can: middleware used
| by the equivalent admin routes so WebSocket access grants nothing extra.
|
*/

Broadcast::channel('App.Models.User.{id}', function (User $user, mixed $id): bool {
    return (string) $user->getKey() === (string) $id;
});

// Staff with "view bookings" (the same gate as the admin bookings/quotes pages).
Broadcast::channel('admin.bookings', function (User $user): bool {
    return $user->can('view bookings');
});

// A customer may only listen to their own booking updates.
Broadcast::channel('users.{userId}.bookings', function (User $user, mixed $userId): bool {
    return $user->can('view bookings') || (string) $user->getKey() === (string) $userId;
});

// Staff with "view contact messages" (matches admin contact-messages routes).
Broadcast::channel('admin.contacts', function (User $user): bool {
    return $user->can('view contact messages');
});

// Quotes are managed behind "view bookings" in routes/admin.php.
Broadcast::channel('admin.quotes', function (User $user): bool {
    return $user->can('view bookings');
});

// Presence channel for the public gallery. Laravel normalises "presence-gallery"
// to "gallery" before matching this callback.
Broadcast::channel('gallery', function (User $user): array {
    return [
        'id' => $user->getKey(),
        'name' => $user->name,
    ];
});
