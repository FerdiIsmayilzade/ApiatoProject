<?php

namespace App\Containers\AppSection\Chat\UI\WEB\Controllers;

use App\Ship\Parents\Controllers\WebController;
use Illuminate\Contracts\View\View;

final class ChatPageController extends WebController
{
    public function __invoke(): View
    {
        return view('appSection@chat::chat');
    }
}
