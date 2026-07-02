<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;   // <-- add this

use App\Models\Lead;
use App\Models\Activity;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;  // <-- add here

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function leads()
    {
        return $this->hasMany(Lead::class,'assigned_to');
    }

    public function activities()
    {
        return $this->hasMany(Activity::class);
    }
}