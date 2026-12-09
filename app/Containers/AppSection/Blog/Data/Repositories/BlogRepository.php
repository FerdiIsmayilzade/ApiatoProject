<?php

namespace App\Containers\AppSection\Blog\Data\Repositories;

use App\Containers\AppSection\Blog\Models\Blog;
use App\Ship\Parents\Repositories\Repository as ParentRepository;

/**
 * @template TModel of Blog
 *
 * @extends ParentRepository<TModel>
 */
final class BlogRepository extends ParentRepository
{
    protected $fieldSearchable = ['title' => 'like', 'slug' => '=', 'is_published' => '='];
    public function listing(bool $public = false): mixed { $query = Blog::query()->orderByDesc('published_at')->orderByDesc('created_at'); if ($public) $query->where('is_published', true); return $query->paginate(12); }
    public function findRecord(?int $id, bool $public = false): Blog { $query = Blog::query(); if ($public) $query->where('is_published', true); return $query->findOrFail($id); }
    public function findSlug(string $slug, bool $public = true): Blog { $query = Blog::query()->where('slug', $slug); if ($public) $query->where('is_published', true); return $query->firstOrFail(); }
    public function createRecord(array $data): Blog { return Blog::create($data); }
    public function updateRecord(?int $id, array $data): Blog { $record = Blog::findOrFail($id); $record->update($data); return $record->refresh(); }
    public function deleteRecord(?int $id): bool { return (bool) Blog::findOrFail($id)->delete(); }
}
