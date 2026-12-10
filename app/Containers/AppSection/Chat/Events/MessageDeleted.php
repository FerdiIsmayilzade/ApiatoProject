<?php

namespace App\Containers\AppSection\Chat\Events;

use App\Ship\Parents\Events\Event as ParentEvent;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;

final class MessageDeleted extends ParentEvent implements ShouldBroadcast, ShouldDispatchAfterCommit
{
    public function __construct(
        public readonly int $messageId,
        public readonly int $conversationId,
    ) {
    }

    public function broadcastOn(): array
    {
        return [new PrivateChannel('conversations.' . $this->conversationId)];
    }

    public function broadcastAs(): string
    {
        return 'message.deleted';
    }

    public function broadcastWith(): array
    {
        return ['message' => ['id' => $this->messageId, 'conversation_id' => $this->conversationId]];
    }
}
