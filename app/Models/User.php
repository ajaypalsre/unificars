<?php

namespace App\Models;
use Illuminate\Notifications\Notifiable;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Scopes\FlagScope;
use App\Notifications\AssignedLead;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;
    use Notifiable;


    protected static function boot()
    {
        parent::boot();
  
        return static::addGlobalScope(new FlagScope);
    }
    public function getRoleAttribute($value){
        return ucfirst($value);
    }
    public function Teams(){
        return $this->belongsTo(Team::class,'team_id');

    }
    public function Branch(){
        return $this->belongsTo(Branch::class,'branch_id');

    }

}
