<?php

namespace App\Containers\AppSection\Project\UI\API\Transformers;

use App\Containers\AppSection\Project\Models\Project;
use App\Ship\Parents\Transformers\Transformer as ParentTransformer;

final class ProjectTransformer extends ParentTransformer
{
    protected array $defaultIncludes = [];

    protected array $availableIncludes = [];

    public function transform(Project $project): array
    {
        return [
            'type' => $project->getResourceKey(),
            'id' => $project->getHashedKey(),
            'title' => $project->title, 'slug' => $project->slug, 'summary' => $project->summary,
            'description' => $project->description, 'tech_stack' => $project->tech_stack, 'project_url' => $project->project_url,
            'image_url' => $project->image_url, 'featured' => $project->featured, 'is_published' => $project->is_published,
            'sort_order' => $project->sort_order,
            'created_at' => $project->created_at,
            'updated_at' => $project->updated_at,
            'readable_created_at' => $project->created_at->diffForHumans(),
            'readable_updated_at' => $project->updated_at->diffForHumans(),
        ];
    }
}
