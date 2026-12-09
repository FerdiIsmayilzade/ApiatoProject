<?php

namespace App\Containers\AppSection\TaskManagement\UI\API\Controllers;

use App\Containers\AppSection\TaskManagement\Actions\CreateTaskManagementAction;
use App\Containers\AppSection\TaskManagement\UI\API\Requests\CreateTaskManagementRequest;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class CreateTaskManagementController extends ApiController
{
    public function __construct(
        private readonly CreateTaskManagementAction $action,
    ) {
    }

    public function __invoke(CreateTaskManagementRequest $request): JsonResponse
    {
        $task = $this->action->run($request->validated());

        return response()->json([
            'message' => 'Task created successfully',
            'data' => $task,
        ], 201);
    }
}