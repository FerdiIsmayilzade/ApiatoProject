<?php

namespace App\Containers\AppSection\Chat\Listeners;

use App\Containers\AppSection\Chat\Events\MessageSent;
use App\Containers\AppSection\Chat\Jobs\SendMessageNotificationJob;
use App\Ship\Parents\Listeners\Listener as ParentListener;

final class DispatchMessageNotification extends ParentListener
{
    public function __invoke(MessageSent $event): void
    {
        $conversation = $event->message->conversation;
        $senderId = (int) $event->message->sender_id;
        $recipientId = (int) $conversation->participant_one_id === $senderId
            ? (int) $conversation->participant_two_id
            : (int) $conversation->participant_one_id;

        dispatch(new SendMessageNotificationJob((int) $event->message->getKey(), $recipientId))->afterCommit();
    }
}
