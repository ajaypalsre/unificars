<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignToPrecurement extends Model
{
    protected $fillable = ['lead_id', 'user_id', 'assigned_by','team_id'];

    use HasFactory;
    public function lead(){
        return $this->hasMany(Lead::class,'id','lead_id');
    }
}
