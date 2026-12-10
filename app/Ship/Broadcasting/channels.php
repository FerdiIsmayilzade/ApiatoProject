<?php

use App\Containers\AppSection\Chat\Models\Conversation;
use App\Containers\AppSection\User\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('conversations.{conversationId}', static function (User $user, int $conversationId): bool {
    return Conversation::query()
        ->whereKey($conversationId)
        ->where(static function ($query) use ($user): void {
            $query->where('participant_one_id', $user->getKey())
                ->orWhere('participant_two_id', $user->getKey());
        })
        ->exists();
}, ['guards' => ['web']]);
