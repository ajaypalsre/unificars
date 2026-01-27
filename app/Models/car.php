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

     /**
     * Accessor: return full image URLs
     */
    // public function getImagesAttribute($value)
    // {
    //     $images = json_decode($value, true) ?? [];

    //     return collect($images)->map(function ($img) {
    //         return asset('uploads/cars/' . $img);
    //     })->toArray();
    // }

}
