<?php

namespace App\Containers\AppSection\Chat\Data\Repositories;

use App\Containers\AppSection\Chat\Models\Message;
use App\Ship\Parents\Repositories\Repository as ParentRepository;
use Illuminate\Database\Eloquent\Collection;

final class MessageRepository extends ParentRepository
{
    public function model(): string
    {
        return Message::class;
    }

    public function recentForConversation(int $conversationId, int $limit = 100): Collection
    {
        return Message::query()
            ->with('sender:id,name')
            ->where('conversation_id', $conversationId)
            ->latest('id')
            ->limit($limit)
            ->get()
            ->reverse()
            ->values();
    }
}
