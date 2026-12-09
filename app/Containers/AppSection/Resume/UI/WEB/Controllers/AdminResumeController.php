<?php
namespace App\Containers\AppSection\Resume\UI\WEB\Controllers;
use App\Containers\AppSection\Resume\Actions\ManageResumeAction;
use App\Containers\AppSection\Resume\Data\Repositories\ResumeRepository;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\View;
final class AdminResumeController extends WebController {
 public function index(ResumeRepository $repo):View{return view('appSection@project::admin-extra-list',['kind'=>'resume','items'=>$repo->listing()]);}
 public function create():View{return view('appSection@project::admin-extra-form',['kind'=>'resume','item'=>null]);}
 public function edit(int $id,ResumeRepository $repo):View{return view('appSection@project::admin-extra-form',['kind'=>'resume','item'=>$repo->findRecord($id)]);}
 public function store(Request $r,ManageResumeAction $a):RedirectResponse{return $this->save($r,$a,null);}
 public function update(int $id,Request $r,ManageResumeAction $a):RedirectResponse{return $this->save($r,$a,$id);}
 public function destroy(int $id,ManageResumeAction $a):RedirectResponse{$a->run('delete',id:$id);return back()->with('status','Resume item removed.');}
 private function save(Request $r,ManageResumeAction $a,?int $id):RedirectResponse
 {
  $d=$r->validate([
   'title'=>'required|string|max:255',
   'organization'=>'nullable|string|max:255',
   'type'=>'required|in:experience,education,skill,certification',
   'description'=>'nullable|string|max:20000',
   'start_date'=>'nullable|date',
   'end_date'=>'nullable|date|after_or_equal:start_date',
   'is_current'=>'sometimes|boolean',
   'is_published'=>'sometimes|boolean',
   'sort_order'=>'nullable|integer|min:0',
  ]);
  $d['is_current']=$r->boolean('is_current');
  $d['is_published']=$r->boolean('is_published');
  $a->run($id?'update':'create',$d,$id);
  return redirect('/admin/resume')->with('status',$id?'Resume item updated.':'Resume item created.');
 }
}
