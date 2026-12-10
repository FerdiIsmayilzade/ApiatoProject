<?php

namespace App\Containers\AppSection\Chat\Actions;

use App\Containers\AppSection\Chat\Data\Repositories\ConversationRepository;
use App\Ship\Parents\Actions\Action as ParentAction;
use Illuminate\Database\Eloquent\Collection;

final class ListConversationsAction extends ParentAction
{
    public function __construct(private readonly ConversationRepository $conversations)
    {
    }

    public function run(int $userId): Collection
    {
        return $this->conversations->forParticipant($userId);
    }
}
