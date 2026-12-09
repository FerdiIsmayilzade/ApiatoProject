<?php

namespace App\Containers\AppSection\TaskManagement\Tests\Functional\API;

use App\Containers\AppSection\TaskManagement\Models\TaskManagement;
use App\Containers\AppSection\TaskManagement\Tests\Functional\ApiTestCase;
use App\Containers\AppSection\TaskManagement\UI\API\Controllers\FindTaskManagementByIdController;
use App\Containers\AppSection\User\Models\User;
use Illuminate\Testing\Fluent\AssertableJson;
use PHPUnit\Framework\Attributes\CoversNothing;

#[CoversNothing]
final class FindTaskManagementByIdTest extends ApiTestCase
{
    public function testFindTaskManagement(): void
    {
        $this->actingAs(User::factory()->createOne());
        $taskManagement = TaskManagement::factory()->createOne();

        $response = $this->getJson(action(FindTaskManagementByIdController::class, ['id' => $taskManagement->getHashedKey()]));

        $response->assertOk();
        $response->assertJson(
            fn (AssertableJson $json) =>
                $json->has('data')
                    ->where('data.id', $taskManagement->getHashedKey())
                    ->etc()
        );
    }
}
