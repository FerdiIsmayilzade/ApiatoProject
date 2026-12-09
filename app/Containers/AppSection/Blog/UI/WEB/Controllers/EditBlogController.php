<?php

namespace App\Containers\AppSection\Blog\UI\WEB\Controllers;

use App\Containers\AppSection\Blog\UI\WEB\Requests\EditBlogRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\View\View;

final class EditBlogController extends WebController
{
    public function __invoke(EditBlogRequest $request): View
    {
        return view('placeholder');
    }
}
