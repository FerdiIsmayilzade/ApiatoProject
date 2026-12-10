<?php

namespace App\Containers\AppSection\Chat\Jobs;

use App\Containers\AppSection\Chat\Models\Message;
use App\Containers\AppSection\Chat\Notifications\NewChatMessageNotification;
use App\Containers\AppSection\User\Models\User;
use App\Ship\Parents\Jobs\Job as ParentJob;

final class SendMessageNotificationJob extends ParentJob
{
    public function __construct(
        public readonly int $messageId,
        public readonly int $recipientId,
    ) {
    }

    public function handle(): void
    {
        $message = Message::query()->with(['conversation', 'sender'])->find($this->messageId);
        $recipient = User::query()->find($this->recipientId);

        if (!$message || !$recipient || !$message->conversation->includesParticipant($this->recipientId)) {
            return;
        }

        $recipient->notify(new NewChatMessageNotification($message));
    }
}
