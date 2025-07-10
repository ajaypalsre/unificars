<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class leadStatus extends Model
{
    use HasFactory;
    public function User(){
        return $this->belongsTo(User::class,'add_by');
    }
    public function Lead(){
        return $this->belongsTo(Lead::class,'lead_id');
    }
}
