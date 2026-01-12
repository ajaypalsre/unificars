<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Auction extends Model
{
    use HasFactory;
    public  function lead()
    {
        return $this->belongsTo(Lead::class, 'lead_id', 'id');
    }

    public function bids()
{
    return $this->hasMany(BidAmount::class, 'auction_id', 'id');
}


}
