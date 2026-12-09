<?php

namespace App\Containers\AppSection\Profile\UI\API\Transformers;

use App\Containers\AppSection\Profile\Models\Profile;
use App\Ship\Parents\Transformers\Transformer as ParentTransformer;

final class ProfileTransformer extends ParentTransformer
{
    protected array $defaultIncludes = [];

    protected array $availableIncludes = [];

    public function transform(Profile $profile): array
    {
        return [
            'type' => $profile->getResourceKey(),
            'id' => $profile->getHashedKey(),
            'name'=>$profile->name,'headline'=>$profile->headline,'bio'=>$profile->bio,'email'=>$profile->email,'location'=>$profile->location,'avatar_url'=>$profile->avatar_url,'social_links'=>$profile->social_links,'is_active'=>$profile->is_active,
            'created_at' => $profile->created_at,
            'updated_at' => $profile->updated_at,
            'readable_created_at' => $profile->created_at->diffForHumans(),
            'readable_updated_at' => $profile->updated_at->diffForHumans(),
        ];
    }
}
