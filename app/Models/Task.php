<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model {
    use HasFactory;
    protected $fillable = [
      'title','description','category_id','user_id','assignment_date','deadline','status','progress'
    ];

    protected $casts = [
      'assignment_date' => 'date',
      'deadline' => 'date',
    ];

    public function category() {
        return $this->belongsTo(Category::class);
     }
    public function user() {
         return $this->belongsTo(User::class);
         }
    public function comments() {
        return $this->hasMany(Comment::class);
    }
    public function attachments() {
         return $this->hasMany(Attachment::class);
         }
}

