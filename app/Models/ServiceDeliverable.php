<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ServiceDeliverable extends Model {
    public $timestamps = false;
    protected $fillable = ['service_id','title','description','order'];
    public function service() { return $this->belongsTo(Service::class); }
}
