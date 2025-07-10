<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class leadNextCall extends Model
{
    use HasFactory;

    public function Leads(){
        return $this->belongsTo(Lead::class,'lead_id');

    }
}
