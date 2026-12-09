<?php

namespace App\Containers\AppSection\Contact\UI\API\Transformers;

use App\Containers\AppSection\Contact\Models\Contact;
use App\Ship\Parents\Transformers\Transformer as ParentTransformer;

final class ContactTransformer extends ParentTransformer
{
    protected array $defaultIncludes = [];

    protected array $availableIncludes = [];

    public function transform(Contact $contact): array
    {
        return [
            'type' => $contact->getResourceKey(),
            'id' => $contact->getHashedKey(),
            'name'=>$contact->name,'email'=>$contact->email,'subject'=>$contact->subject,'message'=>$contact->message,'status'=>$contact->status,
            'created_at' => $contact->created_at,
            'updated_at' => $contact->updated_at,
            'readable_created_at' => $contact->created_at->diffForHumans(),
            'readable_updated_at' => $contact->updated_at->diffForHumans(),
        ];
    }
}
