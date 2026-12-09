<?php

namespace App\Containers\AppSection\Blog\Data\Factories;

use App\Containers\AppSection\Blog\Models\Blog;
use App\Ship\Parents\Factories\Factory as ParentFactory;

/**
 * @template TModel of Blog
 *
 * @extends ParentFactory<TModel>
 */
final class BlogFactory extends ParentFactory
{
    /** @var class-string<TModel> */
    protected $model = Blog::class;

    public function definition(): array
    {
        return [];
    }
}
