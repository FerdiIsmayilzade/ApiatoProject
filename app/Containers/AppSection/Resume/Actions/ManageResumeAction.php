<?php
namespace App\Containers\AppSection\Resume\Actions;
use App\Containers\AppSection\Resume\Tasks\ManageResumeTask;
use App\Ship\Parents\Actions\Action as ParentAction;
final class ManageResumeAction extends ParentAction { public function __construct(private readonly ManageResumeTask $task){} public function run(string $op,array $data=[],?int $id=null,bool $public=false):mixed{return $this->task->run($op,$data,$id,$public);} }
