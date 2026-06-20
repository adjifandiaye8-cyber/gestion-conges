<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable {
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    // Vérifie si l'utilisateur est admin
    public function isAdmin(): bool {
        return $this->role === 'admin';
    }

    // Vérifie si l'utilisateur est gestionnaire
    public function isGestionnaire(): bool {
        return $this->role === 'gestionnaire';
    }
}
