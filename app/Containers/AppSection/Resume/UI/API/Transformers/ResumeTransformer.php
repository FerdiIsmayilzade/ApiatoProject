<?php

namespace App\Containers\AppSection\Resume\UI\API\Transformers;

use App\Containers\AppSection\Resume\Models\Resume;
use App\Ship\Parents\Transformers\Transformer as ParentTransformer;

final class ResumeTransformer extends ParentTransformer
{
    protected array $defaultIncludes = [];

    protected array $availableIncludes = [];

    public function transform(Resume $resume): array
    {
        return [
            'type' => $resume->getResourceKey(),
            'id' => $resume->getHashedKey(),
            'title'=>$resume->title,'organization'=>$resume->organization,'type'=>$resume->type,'description'=>$resume->description,'start_date'=>$resume->start_date,'end_date'=>$resume->end_date,'is_current'=>$resume->is_current,'is_published'=>$resume->is_published,'sort_order'=>$resume->sort_order,
            'created_at' => $resume->created_at,
            'updated_at' => $resume->updated_at,
            'readable_created_at' => $resume->created_at->diffForHumans(),
            'readable_updated_at' => $resume->updated_at->diffForHumans(),
        ];
    }
}
