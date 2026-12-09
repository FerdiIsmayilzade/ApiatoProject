<?php
namespace App\Containers\AppSection\Blog\UI\WEB\Controllers;
use App\Containers\AppSection\Blog\Data\Repositories\BlogRepository;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Contracts\View\View;
final class PublicBlogController extends WebController {
    public function index(BlogRepository $blogs): View { return view('appSection@project::blog-index', ['posts'=>$blogs->listing(true)]); }
    public function show(string $slug, BlogRepository $blogs): View { return view('appSection@project::blog-show', ['post'=>$blogs->findSlug($slug)]); }
}
