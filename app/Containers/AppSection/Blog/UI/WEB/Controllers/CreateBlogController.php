<?php

namespace App\Containers\AppSection\Blog\UI\WEB\Controllers;

use App\Containers\AppSection\Blog\UI\WEB\Requests\CreateBlogRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\View\View;

final class CreateBlogController extends WebController
{
    public function __invoke(CreateBlogRequest $request): View
    {
        return view('placeholder');
    }
}
