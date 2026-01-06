<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InspectDetail extends Model
{
    use HasFactory;


    public function images()
    {
        return $this->hasMany(InspectedImage::class, 'inspect_detail_id', 'id');
    }
}
