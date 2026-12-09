<?php

namespace App\Containers\AppSection\TaskManagement\Tests\Unit\Data\Migrations;

use App\Containers\AppSection\TaskManagement\Tests\UnitTestCase;
use PHPUnit\Framework\Attributes\CoversNothing;

#[CoversNothing]
final class TaskManagementsMigrationTest extends UnitTestCase
{
    public function testTaskManagementsTableHasExpectedColumns(): void
    {
        $columns = [
            'id' => 'int8',
            'created_at' => 'timestamp',
            'updated_at' => 'timestamp',
        ];

        $this->assertDatabaseTable('task_managements', $columns);
    }
}
