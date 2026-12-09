<?php

namespace App\Containers\AppSection\Blog\UI\WEB\Controllers;

use App\Containers\AppSection\Blog\Actions\FindBlogByIdAction;
use App\Containers\AppSection\Blog\UI\WEB\Requests\FindBlogByIdRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\RedirectResponse;

final class FindBlogByIdController extends WebController
{
    public function __invoke(FindBlogByIdRequest $request, FindBlogByIdAction $action): RedirectResponse
    {
        $action->run($request);

        return back();
    }
}
