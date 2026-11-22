<?php

declare(strict_types=1);

namespace App\Events;

use App\Models\Booking;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Dispatched when a customer creates a booking, and broadcast to staff and
 * (where the booking belongs to a registered user) to that customer.
 */
class BookingCreatedEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     *
     * @param Booking $booking The newly created booking
     */
    public function __construct(
        public Booking $booking
    ) {}

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, PrivateChannel>
     */
    public function broadcastOn(): array
    {
        $channels = [new PrivateChannel('admin.bookings')];

        if ($this->booking->user_id !== null) {
            $channels[] = new PrivateChannel('users.'.$this->booking->user_id.'.bookings');
        }

        return $channels;
    }

    /**
     * Get the name clients subscribe to.
     */
    public function broadcastAs(): string
    {
        return 'booking.created';
    }

    /**
     * Get the payload sent to clients.
     *
     * Deliberately a small allowlist: the booking also holds email, phone and
     * address, none of which need to cross the WebSocket.
     *
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->booking->getKey(),
            'reference' => $this->booking->displayReference(),
            'client_name' => $this->booking->client_name,
            'status' => $this->booking->status,
            'service_type' => $this->booking->service_type?->value,
            'vehicle' => $this->booking->vehicleSummary(),
            'scheduled_at' => $this->booking->scheduled_at?->toIso8601String(),
        ];
    }
}
