<?php
namespace App\Containers\AppSection\Profile\Tasks;
use App\Containers\AppSection\Profile\Data\Repositories\ProfileRepository;
use App\Ship\Parents\Tasks\Task as ParentTask;
final class ManageProfileTask extends ParentTask { public function __construct(private readonly ProfileRepository $repo){} public function run(string $op,array $data=[],?int $id=null,bool $public=false):mixed{return match($op){'list'=>$this->repo->listing($public),'active'=>$this->repo->active(),'find'=>$this->repo->findRecord($id),'create'=>$this->repo->createRecord($data),'update'=>$this->repo->updateRecord($id,$data),'delete'=>$this->repo->deleteRecord($id),default=>throw new \InvalidArgumentException('Unknown operation')};} }
