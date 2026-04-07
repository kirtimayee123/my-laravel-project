<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Service extends Model {
    protected $fillable = ['title','slug','icon','short_desc','full_desc','for_whom','order','is_active'];
    public function deliverables() { return $this->hasMany(ServiceDeliverable::class)->orderBy('order'); }
}
