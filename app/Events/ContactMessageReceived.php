<?php

declare(strict_types=1);

namespace App\Events;

use App\Models\ContactMessage;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Event dispatched when a contact form message is submitted.
 *
 * Also broadcast to staff on the admin contacts channel so the inbox badge can
 * refresh without a page reload. The existing mail listener is unaffected.
 */
class ContactMessageReceived implements ShouldBroadcast
{
    use Dispatchable, SerializesModels;

    /**
     * Create a new event instance.
     *
     * @param ContactMessage $contactMessage The saved contact message
     */
    public function __construct(
        public ContactMessage $contactMessage
    ) {}

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, PrivateChannel>
     */
    public function broadcastOn(): array
    {
        return [new PrivateChannel('admin.contacts')];
    }

    /**
     * Get the name clients subscribe to.
     */
    public function broadcastAs(): string
    {
        return 'contact.received';
    }

    /**
     * Get the payload sent to clients.
     *
     * The message body is intentionally omitted from the wire payload; staff
     * open the message in the admin panel to read it.
     *
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->contactMessage->getKey(),
            'name' => $this->contactMessage->name,
            'subject' => $this->contactMessage->subject,
            'is_read' => false,
            'created_at' => $this->contactMessage->created_at?->toIso8601String(),
        ];
    }
}
