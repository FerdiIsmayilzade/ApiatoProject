<?php

namespace App\Containers\AppSection\Profile\Models;

use App\Ship\Parents\Models\Model as ParentModel;

final class Profile extends ParentModel
{
    protected $fillable = ['name','headline','bio','email','location','avatar_url','social_links','is_active'];
    protected $casts = ['is_active'=>'boolean'];
}
