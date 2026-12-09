<?php
namespace App\Containers\AppSection\Project\Tasks;
use App\Containers\AppSection\Project\Data\Repositories\ProjectRepository;
use App\Ship\Parents\Tasks\Task as ParentTask;
final class ManageProjectTask extends ParentTask {
    public function __construct(private readonly ProjectRepository $repository) {}
    public function run(string $operation, array $data = [], ?int $id = null, bool $public = false): mixed {
        return match ($operation) {
            'list' => $this->repository->listing($public), 'find' => $this->repository->findRecord($id, $public),
            'create' => $this->repository->createRecord($data), 'update' => $this->repository->updateRecord($id, $data),
            'delete' => $this->repository->deleteRecord($id), default => throw new \InvalidArgumentException('Unknown operation'),
        };
    }
}
