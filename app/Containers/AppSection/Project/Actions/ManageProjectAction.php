<?php
namespace App\Containers\AppSection\Project\Actions;
use App\Containers\AppSection\Project\Tasks\ManageProjectTask;
use App\Ship\Parents\Actions\Action as ParentAction;
final class ManageProjectAction extends ParentAction {
    public function __construct(private readonly ManageProjectTask $task) {}
    public function run(string $operation, array $data = [], ?int $id = null, bool $public = false): mixed { return $this->task->run($operation, $data, $id, $public); }
}
