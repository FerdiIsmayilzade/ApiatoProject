<?php

namespace App\Containers\AppSection\Contact\Models;

use App\Ship\Parents\Models\Model as ParentModel;

final class Contact extends ParentModel
{
    protected $fillable = ['name','email','subject','message','status'];
}
