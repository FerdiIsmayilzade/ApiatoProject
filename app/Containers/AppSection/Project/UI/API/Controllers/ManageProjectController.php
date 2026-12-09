<?php
namespace App\Containers\AppSection\Project\UI\API\Controllers;
use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Project\Actions\ManageProjectAction;
use App\Containers\AppSection\Project\UI\API\Requests\ManageProjectRequest;
use App\Containers\AppSection\Project\UI\API\Transformers\ProjectTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;
final class ManageProjectController extends ApiController {
    public function index(ManageProjectAction $action): JsonResponse { return Response::create($action->run('list', public: true), ProjectTransformer::class)->paginate(); }
    public function show(int $id, ManageProjectAction $action): JsonResponse { return Response::create($action->run('find', id: $id, public: true), ProjectTransformer::class)->ok(); }
    public function store(ManageProjectRequest $request, ManageProjectAction $action): JsonResponse { $data=$request->validated(); validator($data,['title'=>'required|string|max:255','slug'=>'required|string|max:255'])->validate(); return Response::create($action->run('create',$data),ProjectTransformer::class)->created(); }
    public function update(int $id, ManageProjectRequest $request, ManageProjectAction $action): JsonResponse { return Response::create($action->run('update',$request->validated(),$id),ProjectTransformer::class)->ok(); }
    public function destroy(int $id, ManageProjectAction $action): JsonResponse { $action->run('delete',id:$id); return Response::noContent(); }
}
