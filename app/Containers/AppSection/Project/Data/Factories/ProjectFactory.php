<?php

namespace App\Containers\AppSection\Project\Data\Factories;

use App\Containers\AppSection\Project\Models\Project;
use App\Ship\Parents\Factories\Factory as ParentFactory;

/**
 * @template TModel of Project
 *
 * @extends ParentFactory<TModel>
 */
final class ProjectFactory extends ParentFactory
{
    /** @var class-string<TModel> */
    protected $model = Project::class;

    public function definition(): array
    {
        return [];
    }
}
