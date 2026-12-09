<?php

namespace App\Containers\AppSection\Blog\UI\API\Transformers;

use App\Containers\AppSection\Blog\Models\Blog;
use App\Ship\Parents\Transformers\Transformer as ParentTransformer;

final class BlogTransformer extends ParentTransformer
{
    protected array $defaultIncludes = [];

    protected array $availableIncludes = [];

    public function transform(Blog $blog): array
    {
        return [
            'type' => $blog->getResourceKey(),
            'id' => $blog->getHashedKey(),
            'title' => $blog->title, 'slug' => $blog->slug, 'excerpt' => $blog->excerpt, 'category' => $blog->category, 'body' => $blog->body,
            'cover_image' => $blog->cover_image, 'published_at' => $blog->published_at, 'is_published' => $blog->is_published,
            'reading_time_minutes' => $blog->reading_time_minutes,
            'created_at' => $blog->created_at,
            'updated_at' => $blog->updated_at,
            'readable_created_at' => $blog->created_at->diffForHumans(),
            'readable_updated_at' => $blog->updated_at->diffForHumans(),
        ];
    }
}
