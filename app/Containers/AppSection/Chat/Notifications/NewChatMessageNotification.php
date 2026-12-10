<?php

namespace App\Containers\AppSection\Chat\Notifications;

use App\Containers\AppSection\Chat\Models\Message;
use App\Containers\AppSection\User\Models\User;
use App\Ship\Parents\Notifications\Notification as ParentNotification;
use Illuminate\Support\Str;

final class NewChatMessageNotification extends ParentNotification
{
    public function __construct(private readonly Message $message)
    {
    }

    public function via(User $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(User $notifiable): array
    {
        return [
            'message_id' => $this->message->getKey(),
            'conversation_id' => $this->message->conversation_id,
            'sender_id' => $this->message->sender_id,
            'sender_name' => $this->message->sender?->name,
            'body_preview' => Str::limit($this->message->body, 140),
            'url' => route('chat.index', ['conversation' => $this->message->conversation_id]),
        ];
    }
}
