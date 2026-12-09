<?php

namespace App\Containers\AppSection\Resume\Models;

use App\Ship\Parents\Models\Model as ParentModel;

final class Resume extends ParentModel
{
    protected $fillable = ['title','organization','type','description','start_date','end_date','is_current','is_published','sort_order'];
    protected $casts = ['start_date'=>'date','end_date'=>'date','is_current'=>'boolean','is_published'=>'boolean','sort_order'=>'integer'];
}
