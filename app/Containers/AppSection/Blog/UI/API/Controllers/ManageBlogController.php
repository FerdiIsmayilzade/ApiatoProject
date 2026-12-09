<?php
namespace App\Containers\AppSection\Blog\UI\API\Controllers;
use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Blog\Actions\ManageBlogAction;
use App\Containers\AppSection\Blog\UI\API\Requests\ManageBlogRequest;
use App\Containers\AppSection\Blog\UI\API\Transformers\BlogTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;
final class ManageBlogController extends ApiController {
    public function index(ManageBlogAction $action): JsonResponse { return Response::create($action->run('list', public: true), BlogTransformer::class)->paginate(); }
    public function show(string $slug, ManageBlogAction $action): JsonResponse { return Response::create($action->run('find-slug', ['slug'=>$slug], public:true), BlogTransformer::class)->ok(); }
    public function store(ManageBlogRequest $request, ManageBlogAction $action): JsonResponse { $data=$request->validated(); validator($data,['title'=>'required|string|max:255','slug'=>'required|string|max:255','body'=>'required|string'])->validate(); return Response::create($action->run('create',$data),BlogTransformer::class)->created(); }
    public function update(int $id, ManageBlogRequest $request, ManageBlogAction $action): JsonResponse { return Response::create($action->run('update',$request->validated(),$id),BlogTransformer::class)->ok(); }
    public function destroy(int $id, ManageBlogAction $action): JsonResponse { $action->run('delete',id:$id); return Response::noContent(); }
}
