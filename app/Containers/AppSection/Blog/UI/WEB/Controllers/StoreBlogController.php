<?php

namespace App\Containers\AppSection\Blog\UI\WEB\Controllers;

use App\Containers\AppSection\Blog\Actions\CreateBlogAction;
use App\Containers\AppSection\Blog\UI\WEB\Requests\StoreBlogRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\RedirectResponse;

final class StoreBlogController extends WebController
{
    public function __invoke(StoreBlogRequest $request, CreateBlogAction $action): RedirectResponse
    {
        $action->run($request);

        return back();
    }
}
