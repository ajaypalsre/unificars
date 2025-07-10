<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assign_lead extends Model
{
    use HasFactory;
    protected $fillable = ['user_id','team_id','lead_id','created_at'];

    public function lead(){
        return $this->hasMany(Lead::class,'id','lead_id');
    }
}
