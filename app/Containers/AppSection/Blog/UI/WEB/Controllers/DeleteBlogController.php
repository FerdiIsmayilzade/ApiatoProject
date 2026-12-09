<?php

namespace App\Containers\AppSection\Blog\UI\WEB\Controllers;

use App\Containers\AppSection\Blog\Actions\DeleteBlogAction;
use App\Containers\AppSection\Blog\UI\WEB\Requests\DeleteBlogRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\RedirectResponse;

final class DeleteBlogController extends WebController
{
    public function __invoke(DeleteBlogRequest $request, DeleteBlogAction $action): RedirectResponse
    {
        $action->run($request);

        return back();
    }
}
