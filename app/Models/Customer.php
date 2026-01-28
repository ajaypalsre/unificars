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
        'phone',
        'name',
        'email',
        'city',
        'note',
        'phone_verified_at',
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

    // wallet relationships
    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }
    public function walletTransactions()
    {
        return $this->hasMany(WalletTransaction::class);
    }
    public function razorpayOrders()
    {
        return $this->hasMany(RazorpayOrder::class);
    }
}
