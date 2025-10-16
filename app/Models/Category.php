<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model {
    use HasFactory;
    protected $fillable = ['name','description','status','created_by'];

    public function tasks() { return $this->hasMany(Task::class); }
    public function creator() { return $this->belongsTo(User::class,'created_by'); }
}

