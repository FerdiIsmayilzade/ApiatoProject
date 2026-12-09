<?php
namespace App\Containers\AppSection\Contact\UI\API\Requests;
use App\Ship\Parents\Requests\Request as ParentRequest;
final class ManageContactRequest extends ParentRequest { public function rules():array{return ['name'=>'sometimes|required|string|max:255','email'=>'sometimes|required|email|max:255','subject'=>'nullable|string|max:255','message'=>'sometimes|required|string|max:5000','status'=>'sometimes|in:new,read,replied'];} };
