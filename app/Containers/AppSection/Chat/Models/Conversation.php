<?php

namespace App\Containers\AppSection\Chat\Models;

use App\Containers\AppSection\User\Models\User;
use App\Ship\Parents\Models\Model as ParentModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Conversation extends ParentModel
{
    protected $fillable = ['participant_one_id', 'participant_two_id', 'last_message_at'];

    protected $casts = ['last_message_at' => 'datetime'];

    public function participantOne(): BelongsTo
    {
        return $this->belongsTo(User::class, 'participant_one_id');
    }

    public function participantTwo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'participant_two_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function includesParticipant(int $userId): bool
    {
        return (int) $this->participant_one_id === $userId || (int) $this->participant_two_id === $userId;
    }

    public function otherParticipant(int $userId): User
    {
        return (int) $this->participant_one_id === $userId
            ? $this->participantTwo
            : $this->participantOne;
    }
}
