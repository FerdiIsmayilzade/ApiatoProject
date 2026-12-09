<?php
namespace App\Containers\AppSection\Resume\Tasks;
use App\Containers\AppSection\Resume\Data\Repositories\ResumeRepository;
use App\Ship\Parents\Tasks\Task as ParentTask;
final class ManageResumeTask extends ParentTask { public function __construct(private readonly ResumeRepository $repo){} public function run(string $op,array $data=[],?int $id=null,bool $public=false):mixed{return match($op){'list'=>$this->repo->listing($public),'find'=>$this->repo->findRecord($id),'create'=>$this->repo->createRecord($data),'update'=>$this->repo->updateRecord($id,$data),'delete'=>$this->repo->deleteRecord($id),default=>throw new \InvalidArgumentException('Unknown operation')};} }
