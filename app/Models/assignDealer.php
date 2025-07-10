<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class assignDealer extends Model
{
    protected $fillable=['inspection_id','dealer_id','created_at','updated_at'];
    use HasFactory;

    public function Dealers(){
        return  $this->belongsTo(User::class);
    }
}
