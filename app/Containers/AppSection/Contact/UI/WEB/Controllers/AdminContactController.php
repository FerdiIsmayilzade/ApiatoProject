<?php
namespace App\Containers\AppSection\Contact\UI\WEB\Controllers;
use App\Containers\AppSection\Contact\Actions\ManageContactAction;
use App\Containers\AppSection\Contact\Data\Repositories\ContactRepository;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\View;
final class AdminContactController extends WebController {
 public function index(ContactRepository $repo):View{return view('appSection@project::admin-extra-list',['kind'=>'contacts','items'=>$repo->listing()]);}
 public function show(int $id,ContactRepository $repo):View{return view('appSection@project::admin-contact-show',['contact'=>$repo->findRecord($id)]);}
 public function update(int $id,Request $r,ManageContactAction $a):RedirectResponse{$d=$r->validate(['status'=>'required|in:new,read,replied']);$a->run('update',$d,$id);return back()->with('status','Message updated.');}
 public function destroy(int $id,ManageContactAction $a):RedirectResponse{$a->run('delete',id:$id);return back()->with('status','Message deleted.');}
}
