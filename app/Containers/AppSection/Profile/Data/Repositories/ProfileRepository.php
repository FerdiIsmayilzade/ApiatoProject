<?php

namespace App\Containers\AppSection\Profile\Data\Repositories;

use App\Containers\AppSection\Profile\Models\Profile;
use App\Ship\Parents\Repositories\Repository as ParentRepository;

/**
 * @template TModel of Profile
 *
 * @extends ParentRepository<TModel>
 */
final class ProfileRepository extends ParentRepository
{
    protected $fieldSearchable = ['name'=>'like','is_active'=>'='];
    public function listing(bool $public=false): mixed { $q=Profile::query()->orderByDesc('id'); if($public)$q->where('is_active',true); return $q->paginate(12); }
    public function active(): ?Profile { return Profile::where('is_active',true)->first(); }
    public function findRecord(?int $id): Profile { return Profile::findOrFail($id); }
    public function createRecord(array $data): Profile { return Profile::create($data); }
    public function updateRecord(?int $id,array $data): Profile { $m=Profile::findOrFail($id);$m->update($data);return $m->refresh(); }
    public function deleteRecord(?int $id): bool { return (bool)Profile::findOrFail($id)->delete(); }
}
