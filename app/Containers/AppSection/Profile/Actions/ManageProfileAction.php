<?php
namespace App\Containers\AppSection\Profile\Actions;
use App\Containers\AppSection\Profile\Tasks\ManageProfileTask;
use App\Ship\Parents\Actions\Action as ParentAction;
final class ManageProfileAction extends ParentAction { public function __construct(private readonly ManageProfileTask $task){} public function run(string $op,array $data=[],?int $id=null,bool $public=false):mixed{return $this->task->run($op,$data,$id,$public);} }
