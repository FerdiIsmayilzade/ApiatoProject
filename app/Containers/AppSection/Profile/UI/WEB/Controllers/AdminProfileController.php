<?php
namespace App\Containers\AppSection\Profile\UI\WEB\Controllers;
use App\Containers\AppSection\Profile\Actions\ManageProfileAction;
use App\Containers\AppSection\Profile\Data\Repositories\ProfileRepository;
use App\Containers\AppSection\Project\Tasks\ManagePortfolioImageTask;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\View;
final class AdminProfileController extends WebController {
 public function index(ProfileRepository $repo):View{return view('appSection@project::admin-extra-list',['kind'=>'profile','items'=>$repo->listing()]);}
 public function create():View{return view('appSection@project::admin-extra-form',['kind'=>'profile','item'=>null]);}
 public function edit(int $id,ProfileRepository $repo):View{return view('appSection@project::admin-extra-form',['kind'=>'profile','item'=>$repo->findRecord($id)]);}
 public function store(Request $r,ManageProfileAction $a,ProfileRepository $repo,ManagePortfolioImageTask $images):RedirectResponse{return $this->save($r,$a,$repo,$images,null);}
 public function update(int $id,Request $r,ManageProfileAction $a,ProfileRepository $repo,ManagePortfolioImageTask $images):RedirectResponse{return $this->save($r,$a,$repo,$images,$id);}
 public function destroy(int $id,ManageProfileAction $a):RedirectResponse{$a->run('delete',id:$id);return back()->with('status','Profile removed.');}
 private function save(Request $r,ManageProfileAction $a,ProfileRepository $repo,ManagePortfolioImageTask $images,?int $id):RedirectResponse
 {
  $data=$r->validate([
   'name'=>'required|string|max:255',
   'headline'=>'nullable|string|max:255',
   'bio'=>'nullable|string|max:20000',
   'email'=>'nullable|email|max:255',
   'location'=>'nullable|string|max:255',
   'avatar_url'=>'nullable|file|image|mimes:jpg,jpeg,png,webp|max:5120',
   'social_links'=>'nullable|string|max:10000',
   'is_active'=>'sometimes|boolean',
  ]);
  $data['is_active']=$r->boolean('is_active');
  $upload=$r->file('avatar_url');
  $oldImage=$id?$repo->findRecord($id)->avatar_url:null;
  unset($data['avatar_url']);
  $newImage=$upload?$images->store($upload,'profile'):null;
  if($newImage!==null)$data['avatar_url']=$newImage;
  try {
   $a->run($id?'update':'create',$data,$id);
  } catch (\Throwable $exception) {
   if($newImage!==null)$images->deleteIfUnreferenced($newImage);
   throw $exception;
  }
  if($newImage!==null&&$oldImage!==$newImage)$images->deleteIfUnreferenced($oldImage);
  return redirect('/admin/profile')->with('status',$id?'Profile updated.':'Profile created.');
 }
}
