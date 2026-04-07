<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ProjectTag extends Model {
    public $timestamps = false;
    protected $fillable = ['project_id','tag','order'];
    public function project() { return $this->belongsTo(Project::class); }
}
