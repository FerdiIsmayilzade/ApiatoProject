<?php
namespace App\Containers\AppSection\Blog\Tasks;
use App\Containers\AppSection\Blog\Data\Repositories\BlogRepository;
use App\Ship\Parents\Tasks\Task as ParentTask;
final class ManageBlogTask extends ParentTask {
    public function __construct(private readonly BlogRepository $repository) {}
    public function run(string $operation, array $data = [], ?int $id = null, bool $public = false): mixed {
        return match ($operation) {
            'list' => $this->repository->listing($public), 'find' => $this->repository->findRecord($id, $public),
            'find-slug' => $this->repository->findSlug((string) ($data['slug'] ?? ''), $public),
            'create' => $this->repository->createRecord($data), 'update' => $this->repository->updateRecord($id, $data),
            'delete' => $this->repository->deleteRecord($id), default => throw new \InvalidArgumentException('Unknown operation'),
        };
    }
}
