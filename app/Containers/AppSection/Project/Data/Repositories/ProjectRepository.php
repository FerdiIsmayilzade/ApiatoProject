<?php

namespace App\Containers\AppSection\Project\Data\Repositories;

use App\Containers\AppSection\Project\Models\Project;
use App\Ship\Parents\Repositories\Repository as ParentRepository;

/**
 * @template TModel of Project
 *
 * @extends ParentRepository<TModel>
 */
final class ProjectRepository extends ParentRepository
{
    protected $fieldSearchable = ['title' => 'like', 'slug' => '=', 'is_published' => '='];
    public function listing(bool $public = false): mixed { $query = Project::query()->orderBy('sort_order')->orderByDesc('created_at'); if ($public) $query->where('is_published', true); return $query->paginate(12); }
    public function findRecord(?int $id, bool $public = false): Project { $query = Project::query(); if ($public) $query->where('is_published', true); return $query->findOrFail($id); }
    public function findSlug(string $slug, bool $public = true): Project { $query = Project::query()->where('slug', $slug); if ($public) $query->where('is_published', true); return $query->firstOrFail(); }
    public function createRecord(array $data): Project { return Project::create($data); }
    public function updateRecord(?int $id, array $data): Project { $record = Project::findOrFail($id); $record->update($data); return $record->refresh(); }
    public function deleteRecord(?int $id): bool { return (bool) Project::findOrFail($id)->delete(); }
}
