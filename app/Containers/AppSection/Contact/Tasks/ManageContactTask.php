<?php
namespace App\Containers\AppSection\Contact\Tasks;
use App\Containers\AppSection\Contact\Data\Repositories\ContactRepository;
use App\Ship\Parents\Tasks\Task as ParentTask;
final class ManageContactTask extends ParentTask { public function __construct(private readonly ContactRepository $repo){} public function run(string $op,array $data=[],?int $id=null):mixed{return match($op){'list'=>$this->repo->listing(),'find'=>$this->repo->findRecord($id),'create'=>$this->repo->createRecord($data),'update'=>$this->repo->updateRecord($id,$data),'delete'=>$this->repo->deleteRecord($id),default=>throw new \InvalidArgumentException('Unknown operation')};} }
