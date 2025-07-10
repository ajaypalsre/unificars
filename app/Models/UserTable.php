<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Scopes\FlagScope;

class UserTable extends Model
{
    use HasFactory;
    
    protected $table = 'user_table';

    public function staff(){
        return  $this->hasMany(staff::class,'staff_id');
    }

    public function doctor(){
        return  $this->hasMany(doctor::class,'doctor_id');
    }

    protected static function boot()
    {
        parent::boot();
  
        return static::addGlobalScope(new FlagScope);
    }
}
