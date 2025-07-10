<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadAssignToQc extends Model
{
    use HasFactory;
    protected $fillable=['lead_id','qc_id','assigned_by'];
    public  function Lead(){
        return $this->belongsTo(Lead::class,'lead_id','id');
    }
}
