<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Car extends Model
{
    use HasFactory, SoftDeletes;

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
