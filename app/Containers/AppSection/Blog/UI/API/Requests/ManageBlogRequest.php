<?php
namespace App\Containers\AppSection\Blog\UI\API\Requests;
use App\Ship\Parents\Requests\Request as ParentRequest;
use Illuminate\Validation\Rule;
final class ManageBlogRequest extends ParentRequest {
    public function rules(): array { $id=$this->route('id'); return ['title'=>'sometimes|required|string|max:255','slug'=>['sometimes','required','string','max:255',Rule::unique('blogs','slug')->ignore($id)],'excerpt'=>'nullable|string|max:500','category'=>'nullable|string|max:120','body'=>'sometimes|required|string','cover_image'=>'nullable|url|max:255','published_at'=>'nullable|date','is_published'=>'sometimes|boolean']; }
}
