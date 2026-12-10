<?php

namespace App\Containers\AppSection\Chat\Tasks;

use App\Containers\AppSection\Chat\Data\Repositories\MessageRepository;
use Illuminate\Database\Eloquent\Collection;
use App\Ship\Parents\Tasks\Task as ParentTask;

final class ListConversationMessagesTask extends ParentTask
{
    public function __construct(private readonly MessageRepository $messages)
    {
    }

    public function run(int $conversationId): Collection
    {
        return $this->messages->recentForConversation($conversationId);
    }
}
