<?php
namespace App\Containers\AppSection\Project\UI\API\Requests;
use App\Ship\Parents\Requests\Request as ParentRequest;
use Illuminate\Validation\Rule;
final class ManageProjectRequest extends ParentRequest {
    public function rules(): array { $id=$this->route('id'); return ['title'=>'sometimes|required|string|max:255','slug'=>['sometimes','required','string','max:255',Rule::unique('projects','slug')->ignore($id)],'summary'=>'nullable|string|max:500','description'=>'nullable|string','tech_stack'=>'nullable|string','project_url'=>'nullable|url|max:255','image_url'=>'nullable|url|max:255','featured'=>'sometimes|boolean','is_published'=>'sometimes|boolean','sort_order'=>'sometimes|integer|min:0']; }
}
