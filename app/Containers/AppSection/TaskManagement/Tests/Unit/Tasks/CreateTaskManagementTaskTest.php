<?php

namespace App\Containers\AppSection\TaskManagement\Tests\Unit\Tasks;

use App\Containers\AppSection\TaskManagement\Tasks\CreateTaskManagementTask;
use App\Containers\AppSection\TaskManagement\Tests\UnitTestCase;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(CreateTaskManagementTask::class)]
final class CreateTaskManagementTaskTest extends UnitTestCase
{
    public function testCreateTaskManagement(): void
    {
        $data = [];

        $taskManagement = app(CreateTaskManagementTask::class)->run($data);

        $this->assertModelExists($taskManagement);
    }
}
