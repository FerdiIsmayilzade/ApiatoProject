<?php
namespace App\Containers\AppSection\Profile\UI\API\Requests;
use App\Ship\Parents\Requests\Request as ParentRequest;
final class ManageProfileRequest extends ParentRequest { public function rules():array{return ['name'=>'sometimes|required|string|max:255','headline'=>'nullable|string|max:255','bio'=>'nullable|string','email'=>'nullable|email|max:255','location'=>'nullable|string|max:255','avatar_url'=>'nullable|url|max:255','social_links'=>'nullable|string','is_active'=>'sometimes|boolean'];} }
