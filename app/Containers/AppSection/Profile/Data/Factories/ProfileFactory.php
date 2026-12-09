<?php

namespace App\Containers\AppSection\Profile\Data\Factories;

use App\Containers\AppSection\Profile\Models\Profile;
use App\Ship\Parents\Factories\Factory as ParentFactory;

/**
 * @template TModel of Profile
 *
 * @extends ParentFactory<TModel>
 */
final class ProfileFactory extends ParentFactory
{
    /** @var class-string<TModel> */
    protected $model = Profile::class;

    public function definition(): array
    {
        return [];
    }
}
