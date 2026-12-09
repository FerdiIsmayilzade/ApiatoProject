<?php

namespace App\Containers\AppSection\Blog\UI\WEB\Controllers;

use App\Containers\AppSection\Blog\Actions\ListBlogsAction;
use App\Containers\AppSection\Blog\UI\WEB\Requests\ListBlogsRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\RedirectResponse;

final class ListBlogsController extends WebController
{
    public function __invoke(ListBlogsRequest $request, ListBlogsAction $action): RedirectResponse
    {
        $action->run($request);

        return back();
    }
}
