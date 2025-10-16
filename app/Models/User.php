<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the tasks associated with the user.
     */
    public function tasks()
    {
        // Explicitly defining 'user_id' as the foreign key
        return $this->hasMany(Task::class, 'user_id');
    }

    /**
     * Check if the user has an 'admin' role.
     */
    public function isAdmin(): bool
    {
        // Added the ': bool' return type hint
        return $this->role === 'admin';
    }
}

