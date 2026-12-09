<?php
namespace App\Containers\AppSection\Resume\UI\API\Requests;
use App\Ship\Parents\Requests\Request as ParentRequest;
final class ManageResumeRequest extends ParentRequest { public function rules():array{return ['title'=>'sometimes|required|string|max:255','organization'=>'nullable|string|max:255','type'=>'sometimes|in:experience,education,skill,certification','description'=>'nullable|string','start_date'=>'nullable|date','end_date'=>'nullable|date','is_current'=>'sometimes|boolean','is_published'=>'sometimes|boolean','sort_order'=>'sometimes|integer|min:0'];} }
