<?php
namespace App\Containers\AppSection\Contact\Actions;
use App\Containers\AppSection\Contact\Tasks\ManageContactTask;
use App\Ship\Parents\Actions\Action as ParentAction;
final class ManageContactAction extends ParentAction { public function __construct(private readonly ManageContactTask $task){} public function run(string $op,array $data=[],?int $id=null):mixed{return $this->task->run($op,$data,$id);} }
