<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Project extends Model {
    protected $fillable = ['title','slug','badge','badge_type','thumb_text','thumb_image','challenge','outcome','short_desc','is_featured','order','is_active'];
    public function tags() { return $this->hasMany(ProjectTag::class)->orderBy('order'); }
}
