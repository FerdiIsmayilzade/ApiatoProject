<?php
namespace App\Containers\AppSection\Project\Models;
use App\Ship\Parents\Models\Model as ParentModel;
final class Project extends ParentModel {
    protected $fillable = ['title','slug','summary','category','role','description','tech_stack','project_url','image_url','featured','is_published','sort_order'];
    protected $casts = ['featured'=>'boolean','is_published'=>'boolean','sort_order'=>'integer'];
}
