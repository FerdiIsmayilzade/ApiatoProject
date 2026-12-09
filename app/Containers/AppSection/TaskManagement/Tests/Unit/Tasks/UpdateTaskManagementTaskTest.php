<?php

namespace App\Containers\AppSection\TaskManagement\Tests\Unit\Tasks;

use App\Containers\AppSection\TaskManagement\Models\TaskManagement;
use App\Containers\AppSection\TaskManagement\Tasks\UpdateTaskManagementTask;
use App\Containers\AppSection\TaskManagement\Tests\UnitTestCase;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(UpdateTaskManagementTask::class)]
final class UpdateTaskManagementTaskTest extends UnitTestCase
{
    // TODO TEST
    public function testUpdateTaskManagement(): void
    {
        $taskManagement = TaskManagement::factory()->create([
            // 'some_field' => 'new_field_value',
        ]);
        $data = [
            // 'some_field' => 'new_field_value',
        ];

        $updatedTaskManagement = app(UpdateTaskManagementTask::class)->run($data, $taskManagement->id);

        $this->assertEquals($taskManagement->id, $updatedTaskManagement->id);
        // $this->assertEquals($data['some_field'], $updatedTaskManagement->some_field);
    }
}
