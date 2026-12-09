<?php

namespace App\Containers\AppSection\Resume\Data\Repositories;

use App\Containers\AppSection\Resume\Models\Resume;
use App\Ship\Parents\Repositories\Repository as ParentRepository;

/**
 * @template TModel of Resume
 *
 * @extends ParentRepository<TModel>
 */
final class ResumeRepository extends ParentRepository
{
    protected $fieldSearchable = ['title'=>'like','type'=>'=','is_published'=>'='];
    public function listing(bool $public=false): mixed { $q=Resume::query()->orderBy('sort_order')->orderByDesc('start_date');if($public)$q->where('is_published',true);return $q->paginate(20); }
    public function findRecord(?int $id): Resume { return Resume::findOrFail($id); }
    public function createRecord(array $data): Resume { return Resume::create($data); }
    public function updateRecord(?int $id,array $data): Resume { $m=Resume::findOrFail($id);$m->update($data);return $m->refresh(); }
    public function deleteRecord(?int $id): bool { return (bool)Resume::findOrFail($id)->delete(); }
}
