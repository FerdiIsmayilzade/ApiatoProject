<?php
namespace App\Containers\AppSection\Project\UI\WEB\Controllers;
use Illuminate\Validation\Rule;
use App\Containers\AppSection\Project\Actions\ManageProjectAction;
use App\Containers\AppSection\Blog\Actions\ManageBlogAction;
use App\Containers\AppSection\Project\Data\Repositories\ProjectRepository;
use App\Containers\AppSection\Blog\Data\Repositories\BlogRepository;
use App\Containers\AppSection\Project\Tasks\ManagePortfolioImageTask;
use App\Containers\AppSection\Profile\Actions\ManageProfileAction;
use App\Containers\AppSection\Resume\Actions\ManageResumeAction;
use App\Containers\AppSection\Contact\Actions\ManageContactAction;
use App\Containers\AppSection\Profile\Data\Repositories\ProfileRepository;
use App\Containers\AppSection\Resume\Data\Repositories\ResumeRepository;
use App\Containers\AppSection\Contact\Data\Repositories\ContactRepository;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
final class PortfolioAdminController extends WebController {
    public function dashboard(ProjectRepository $projects, BlogRepository $blogs): View { return view('appSection@project::admin-dashboard',['projectCount'=>$projects->listing()->total(),'blogCount'=>$blogs->listing()->total()]); }
    public function projects(ProjectRepository $repo): View { return view('appSection@project::admin-list',['title'=>'Projects','kind'=>'projects','items'=>$repo->listing()]); }
    public function blogs(BlogRepository $repo): View { return view('appSection@project::admin-list',['title'=>'Blog posts','kind'=>'blogs','items'=>$repo->listing()]); }
    public function supplemental(string $kind, ProfileRepository $profiles, ResumeRepository $resume, ContactRepository $contacts): View { abort_unless(in_array($kind,['profile','resume','contacts'],true),404); $items=match($kind){'profile'=>$profiles->listing(),'resume'=>$resume->listing(),'contacts'=>$contacts->listing()}; return view('appSection@project::admin-extra-list',compact('kind','items')); }
    public function create(string $kind): View { abort_unless(in_array($kind,['projects','blogs'],true),404); return view('appSection@project::admin-form',['kind'=>$kind,'item'=>null]); }
    public function edit(string $kind, int $id, ProjectRepository $projects, BlogRepository $blogs): View { abort_unless(in_array($kind,['projects','blogs'],true),404); $item=$kind==='projects'?$projects->findRecord($id):$blogs->findRecord($id); return view('appSection@project::admin-form',compact('kind','item')); }
    public function store(string $kind, Request $request, ManageProjectAction $projects, ManageBlogAction $blogs, ProjectRepository $projectRepo, BlogRepository $blogRepo, ManagePortfolioImageTask $images): RedirectResponse { $this->save($kind,$request,$projects,$blogs,$projectRepo,$blogRepo,$images,null); return redirect('/admin/'.$kind)->with('status','Content created.'); }
    public function update(string $kind, int $id, Request $request, ManageProjectAction $projects, ManageBlogAction $blogs, ProjectRepository $projectRepo, BlogRepository $blogRepo, ManagePortfolioImageTask $images): RedirectResponse { $this->save($kind,$request,$projects,$blogs,$projectRepo,$blogRepo,$images,$id); return redirect('/admin/'.$kind)->with('status','Content updated.'); }
    public function destroy(string $kind, int $id, ManageProjectAction $projects, ManageBlogAction $blogs): RedirectResponse { abort_unless(in_array($kind,['projects','blogs'],true),404); ($kind==='projects'?$projects:$blogs)->run('delete',id:$id); return back()->with('status','Content deleted.'); }
    public function supplementalForm(string $kind, ProfileRepository $profiles, ResumeRepository $resume, ?int $id=null): View { abort_unless(in_array($kind,['profile','resume'],true),404); $item=$id?($kind==='profile'?$profiles->findRecord($id):$resume->findRecord($id)):null; return view('appSection@project::admin-extra-form',compact('kind','item')); }
    public function supplementalSave(string $kind, Request $request, ManageProfileAction $profiles, ManageResumeAction $resume, ?int $id=null): RedirectResponse { abort_unless(in_array($kind,['profile','resume'],true),404); $rules=$kind==='profile'?['name'=>'required|string|max:255','headline'=>'nullable|string|max:255','bio'=>'nullable|string','email'=>'nullable|email','location'=>'nullable|string','avatar_url'=>'nullable|url','social_links'=>'nullable|string','is_active'=>'sometimes|boolean']:['title'=>'required|string|max:255','organization'=>'nullable|string','type'=>'required|in:experience,education,skill,certification','description'=>'nullable|string','start_date'=>'nullable|date','end_date'=>'nullable|date','is_current'=>'sometimes|boolean','is_published'=>'sometimes|boolean','sort_order'=>'nullable|integer|min:0']; $data=$request->validate($rules); if($kind==='profile')$data['is_active']=$request->boolean('is_active');else{$data['is_current']=$request->boolean('is_current');$data['is_published']=$request->boolean('is_published');} ($kind==='profile'?$profiles:$resume)->run($id?'update':'create',$data,$id); return redirect('/admin/'.$kind)->with('status','Saved.'); }
    public function contactStatus(int $id, Request $request, ManageContactAction $contacts): RedirectResponse { $data=$request->validate(['status'=>'required|in:new,read,replied']); $contacts->run('update',$data,$id); return back()->with('status','Message updated.'); }
    public function supplementalDelete(string $kind,int $id,ManageProfileAction $profiles,ManageResumeAction $resume,ManageContactAction $contacts):RedirectResponse { abort_unless(in_array($kind,['profile','resume','contacts'],true),404); ($kind==='profile'?$profiles:($kind==='resume'?$resume:$contacts))->run('delete',id:$id); return back()->with('status','Deleted.'); }
    private function save(string $kind, Request $request, ManageProjectAction $projects, ManageBlogAction $blogs, ProjectRepository $projectRepo, BlogRepository $blogRepo, ManagePortfolioImageTask $images, ?int $id): void {
        abort_unless(in_array($kind,['projects','blogs'],true),404);
        $slugTable = $kind === 'projects' ? 'projects' : 'blogs';
        $slugRule = Rule::unique($slugTable, 'slug')->ignore($id);
        $imageField = $kind === 'projects' ? 'image_url' : 'cover_image';
        $imageRules = 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:5120';
        $rules=$kind==='projects'?['title'=>'required|string|max:255','slug'=>['required','string','max:255',$slugRule],'summary'=>'nullable|string|max:500','category'=>'nullable|string|max:120','role'=>'nullable|string|max:120','description'=>'nullable|string','tech_stack'=>'nullable|string','project_url'=>'nullable|url','image_url'=>$imageRules,'remove_image'=>'sometimes|boolean','featured'=>'sometimes|boolean','is_published'=>'sometimes|boolean','sort_order'=>'nullable|integer|min:0']:['title'=>'required|string|max:255','slug'=>['required','string','max:255',$slugRule],'excerpt'=>'nullable|string|max:500','category'=>'nullable|string|max:120','body'=>'required|string','cover_image'=>$imageRules,'remove_image'=>'sometimes|boolean','published_at'=>'nullable|date','is_published'=>'sometimes|boolean'];
        $data=$request->validate($rules);
        $data['is_published']=$request->boolean('is_published');
        if($kind==='projects') $data['featured']=$request->boolean('featured');
        if($kind==='blogs'&&$data['is_published']&&!isset($data['published_at'])) $data['published_at']=now();

        $upload = $request->file($imageField);
        $removeImage = $request->boolean('remove_image');
        $oldImage = $id ? ($kind === 'projects' ? $projectRepo->findRecord($id)->image_url : $blogRepo->findRecord($id)->cover_image) : null;
        unset($data[$imageField], $data['remove_image']);
        $newImage = $upload ? $images->store($upload, $kind) : null;
        if ($newImage !== null) {
            $data[$imageField] = $newImage;
        } elseif ($removeImage) {
            $data[$imageField] = null;
        }

        try {
            ($kind==='projects'?$projects:$blogs)->run($id?'update':'create',$data,$id);
        } catch (\Throwable $exception) {
            if ($newImage !== null) {
                $images->deleteIfUnreferenced($newImage);
            }
            throw $exception;
        }

        if (($newImage !== null || $removeImage) && $oldImage !== $newImage) {
            $images->deleteIfUnreferenced($oldImage);
        }
    }
}
