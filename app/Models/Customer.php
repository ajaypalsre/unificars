<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;


class Customer extends Authenticatable
{
    
    use HasApiTokens, HasFactory, Notifiable;


    protected $table = 'customers';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'phone_verified_at',
        'password',
    ];
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'phone_verified_at' => 'datetime',
    ];

    // Relationship
    public function cars()
    {
        return $this->hasMany(Car::class);
    }
}
