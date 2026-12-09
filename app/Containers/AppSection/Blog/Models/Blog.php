<?php
namespace App\Containers\AppSection\Blog\Models;

use App\Ship\Parents\Models\Model as ParentModel;
use Illuminate\Support\Str;

final class Blog extends ParentModel
{
    protected $fillable = ['title', 'slug', 'excerpt', 'category', 'body', 'cover_image', 'published_at', 'is_published'];

    protected $casts = ['published_at' => 'datetime', 'is_published' => 'boolean'];

    public function getReadingTimeMinutesAttribute(): int
    {
        preg_match_all('/[\p{L}\p{N}]+/u', strip_tags((string) $this->body), $matches);

        return max(1, (int) ceil(count($matches[0] ?? []) / 200));
    }

    public function getRenderedBodyAttribute(): string
    {
        return Str::markdown((string) $this->body, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
    }
}
