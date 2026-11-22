<?php

declare(strict_types=1);

namespace App\Events;

use App\Models\Quote;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Dispatched when a visitor submits a quote request, and broadcast to staff
 * listening on the admin quotes channel.
 */
class QuoteRequested implements ShouldBroadcast
{
    use Dispatchable, SerializesModels;

    /**
     * Create a new event instance.
     *
     * @param Quote $quote The newly created quote
     */
    public function __construct(
        public Quote $quote
    ) {}

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, PrivateChannel>
     */
    public function broadcastOn(): array
    {
        return [new PrivateChannel('admin.quotes')];
    }

    /**
     * Get the name clients subscribe to.
     */
    public function broadcastAs(): string
    {
        return 'quote.requested';
    }

    /**
     * Get the payload sent to clients.
     *
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->quote->getKey(),
            'name' => $this->quote->name,
            'vehicle' => $this->quote->make_model,
            'reg_number' => $this->quote->reg_number,
            'status' => $this->quote->status,
            'created_at' => $this->quote->created_at?->toIso8601String(),
        ];
    }
}
