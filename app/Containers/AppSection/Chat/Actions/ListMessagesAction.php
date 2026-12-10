<?php

namespace App\Containers\AppSection\Chat\Actions;

use App\Containers\AppSection\Chat\Tasks\FindConversationForParticipantTask;
use App\Containers\AppSection\Chat\Tasks\ListConversationMessagesTask;
use Illuminate\Database\Eloquent\Collection;
use App\Ship\Parents\Actions\Action as ParentAction;

final class ListMessagesAction extends ParentAction
{
    public function __construct(
        private readonly FindConversationForParticipantTask $findConversation,
        private readonly ListConversationMessagesTask $listMessages,
    ) {
    }

    public function run(int $conversationId, int $userId): Collection
    {
        $this->findConversation->run($conversationId, $userId);

        return $this->listMessages->run($conversationId);
    }
}
