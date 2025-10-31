<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\Roles as role;
use Illuminate\Notifications\Notifiable;

class Roles extends Model
{
    use HasFactory, Notifiable;
    
    protected $fillable = [
        'role'
    ];
    public function users()
    {
        return $this->hasMany(User::class, 'role', 'id');
    }
}
