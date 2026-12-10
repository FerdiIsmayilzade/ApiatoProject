<?php

namespace App\Containers\AppSection\Chat\Events;

use App\Containers\AppSection\Chat\Models\Message;
use App\Ship\Parents\Events\Event as ParentEvent;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;

final class MessageUpdated extends ParentEvent implements ShouldBroadcast, ShouldDispatchAfterCommit
{
    public function __construct(public readonly Message $message)
    {
    }

    public function broadcastOn(): array
    {
        return [new PrivateChannel('conversations.' . $this->message->conversation_id)];
    }

    public function broadcastAs(): string
    {
        return 'message.updated';
    }

    public function broadcastWith(): array
    {
        return [
            'message' => [
                'id' => $this->message->getKey(),
                'conversation_id' => $this->message->conversation_id,
                'sender' => ['id' => $this->message->sender?->getKey(), 'name' => $this->message->sender?->name],
                'body' => $this->message->body,
                'created_at' => $this->message->created_at?->toIso8601String(),
                'updated_at' => $this->message->updated_at?->toIso8601String(),
            ],
        ];
    }
}
