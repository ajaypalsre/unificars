<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListingReport extends Model
{
    protected $fillable = [
        'listing_id',
        'user_id',
        'listing_not_genuine',
        'seller_not_contactable',
        'photos_not_visible',
        'car_details_mismatch',
        'car_sold',
        'other_issue',
        'message',
        'status',
        'ip_address',
        'user_agent',
    ];

        // Relationship
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
