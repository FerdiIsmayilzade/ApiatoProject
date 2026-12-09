<?php

namespace App\Containers\AppSection\Contact\Data\Repositories;

use App\Containers\AppSection\Contact\Models\Contact;
use App\Ship\Parents\Repositories\Repository as ParentRepository;

/**
 * @template TModel of Contact
 *
 * @extends ParentRepository<TModel>
 */
final class ContactRepository extends ParentRepository
{
    protected $fieldSearchable = ['name'=>'like','email'=>'like','status'=>'='];
    public function listing(): mixed { return Contact::query()->orderByDesc('created_at')->paginate(20); }
    public function findRecord(?int $id): Contact { return Contact::findOrFail($id); }
    public function createRecord(array $data): Contact { return Contact::create($data); }
    public function updateRecord(?int $id,array $data): Contact { $m=Contact::findOrFail($id);$m->update($data);return $m->refresh(); }
    public function deleteRecord(?int $id): bool { return (bool)Contact::findOrFail($id)->delete(); }
}
