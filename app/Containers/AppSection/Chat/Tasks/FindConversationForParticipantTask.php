<?php

namespace App\Containers\AppSection\Chat\Tasks;

use App\Containers\AppSection\Chat\Data\Repositories\ConversationRepository;
use App\Containers\AppSection\Chat\Models\Conversation;
use App\Ship\Parents\Tasks\Task as ParentTask;

final class FindConversationForParticipantTask extends ParentTask
{
    public function __construct(private readonly ConversationRepository $conversations)
    {
    }

    public function run(int $conversationId, int $userId): Conversation
    {
        return $this->conversations->findForParticipant($conversationId, $userId) ?? abort(404);
    }
}
