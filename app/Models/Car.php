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
        'sold_at',
        'is_sold',
    ];

    // Relationship
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    protected $casts = [
        'details' => 'array',
        'images' => 'array',
        'sold_at' => 'datetime',
        'is_sold' => 'boolean',
    ];

    public function isSold(): bool
    {
        return $this->is_sold;
    }
    /**
     * Scope to filter only available (not sold) cars
     */
    public function scopeAvailable($query)
    {
        return $query->where('is_sold', 0);
    }

}
