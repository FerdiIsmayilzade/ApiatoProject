<?php

namespace App\Containers\AppSection\Chat\Tasks;

use App\Containers\AppSection\Chat\Data\Repositories\ConversationRepository;
use App\Containers\AppSection\Chat\Models\Conversation;
use App\Ship\Parents\Tasks\Task as ParentTask;

final class StartConversationTask extends ParentTask
{
    public function __construct(private readonly ConversationRepository $conversations)
    {
    }

    public function run(int $firstUserId, int $secondUserId): Conversation
    {
        return $this->conversations->firstOrCreateDirect($firstUserId, $secondUserId)
            ->load(['participantOne:id,name', 'participantTwo:id,name']);
    }
}
