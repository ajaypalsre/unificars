<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'details',
        'images',
        'status',
        'customer_id',
    ];

    // Relationship
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

     protected $casts = [
        'details' => 'array',
        'images'  => 'array',
    ];
}
