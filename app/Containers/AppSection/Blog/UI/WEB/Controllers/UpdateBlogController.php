<?php

namespace App\Containers\AppSection\Blog\UI\WEB\Controllers;

use App\Containers\AppSection\Blog\Actions\UpdateBlogAction;
use App\Containers\AppSection\Blog\UI\WEB\Requests\UpdateBlogRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\RedirectResponse;

final class UpdateBlogController extends WebController
{
    public function __invoke(UpdateBlogRequest $request, UpdateBlogAction $action): RedirectResponse
    {
        $action->run($request);

        return back();
    }
}
