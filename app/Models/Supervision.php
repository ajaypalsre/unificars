<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supervision extends Model
{
    use HasFactory;
    protected $fillable   = ['id','supervisor_id','subordinate_id'];

    public function Users(){
        return $this->belongsTo(User::class,'subordinate_id');
    }
}
