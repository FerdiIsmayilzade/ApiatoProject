<?php

namespace App\Containers\AppSection\Chat\Data\Repositories;

use App\Containers\AppSection\Chat\Models\Conversation;
use App\Ship\Parents\Repositories\Repository as ParentRepository;
use Illuminate\Database\Eloquent\Collection;

final class ConversationRepository extends ParentRepository
{
    public function model(): string
    {
        return Conversation::class;
    }

    public function firstOrCreateDirect(int $participantOneId, int $participantTwoId): Conversation
    {
        return Conversation::query()->firstOrCreate([
            'participant_one_id' => min($participantOneId, $participantTwoId),
            'participant_two_id' => max($participantOneId, $participantTwoId),
        ]);
    }

    public function forParticipant(int $userId): Collection
    {
        return Conversation::query()
            ->with(['participantOne:id,name', 'participantTwo:id,name', 'messages' => static fn ($query) => $query->latest('id')->limit(1), 'messages.sender:id,name'])
            ->where(static function ($query) use ($userId): void {
                $query->where('participant_one_id', $userId)->orWhere('participant_two_id', $userId);
            })
            ->orderByDesc('last_message_at')
            ->orderByDesc('id')
            ->get();
    }

    public function findForParticipant(int $conversationId, int $userId): ?Conversation
    {
        return Conversation::query()
            ->with(['participantOne:id,name', 'participantTwo:id,name'])
            ->whereKey($conversationId)
            ->where(static function ($query) use ($userId): void {
                $query->where('participant_one_id', $userId)->orWhere('participant_two_id', $userId);
            })
            ->first();
    }
}
