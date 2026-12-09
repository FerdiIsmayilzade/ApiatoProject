<?php
namespace App\Containers\AppSection\Blog\Actions;
use App\Containers\AppSection\Blog\Tasks\ManageBlogTask;
use App\Ship\Parents\Actions\Action as ParentAction;
final class ManageBlogAction extends ParentAction {
    public function __construct(private readonly ManageBlogTask $task) {}
    public function run(string $operation, array $data = [], ?int $id = null, bool $public = false): mixed { return $this->task->run($operation, $data, $id, $public); }
}
