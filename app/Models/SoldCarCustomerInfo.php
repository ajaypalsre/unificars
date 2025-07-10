<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SoldCarCustomerInfo extends Model
{
    public $fillable  = ['lead_id','customer_name','phone','address','adharcard','invoice','pancard','payement_description','selldate'];
    use HasFactory;
}
