<?php

namespace App\Containers\AppSection\TaskManagement\Tests\Unit\Tasks;

use App\Containers\AppSection\TaskManagement\Models\TaskManagement;
use App\Containers\AppSection\TaskManagement\Tasks\ListTaskManagementsTask;
use App\Containers\AppSection\TaskManagement\Tests\UnitTestCase;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(ListTaskManagementsTask::class)]
final class ListTaskManagementsTaskTest extends UnitTestCase
{
    public function testListTaskManagements(): void
    {
        TaskManagement::factory()->count(3)->create();

        $foundTaskManagements = app(ListTaskManagementsTask::class)->run();

        $this->assertCount(3, $foundTaskManagements);
        $this->assertInstanceOf(LengthAwarePaginator::class, $foundTaskManagements);
    }
}
