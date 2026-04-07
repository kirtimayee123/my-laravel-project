<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Post extends Model {
    protected $fillable = ['title','slug','excerpt','content','category','read_time','icon','featured_image','is_featured','is_active','order'];
}
