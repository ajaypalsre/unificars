<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    protected $fillable = ['user_id', 'car_id'];

    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function isWishlistedByUser()
    {
        if (!auth()->check())
            return false;

        return Wishlist::where('user_id', auth()->id())
            ->where('car_id', $this->id)
            ->exists();
    }

}
