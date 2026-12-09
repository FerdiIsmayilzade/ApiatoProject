<?php

namespace App\Containers\AppSection\Resume\Data\Factories;

use App\Containers\AppSection\Resume\Models\Resume;
use App\Ship\Parents\Factories\Factory as ParentFactory;

/**
 * @template TModel of Resume
 *
 * @extends ParentFactory<TModel>
 */
final class ResumeFactory extends ParentFactory
{
    /** @var class-string<TModel> */
    protected $model = Resume::class;

    public function definition(): array
    {
        return [];
    }
}
