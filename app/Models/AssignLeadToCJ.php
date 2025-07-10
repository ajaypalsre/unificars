<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignLeadToCJ extends Model
{
    use HasFactory;
    protected $fillable = ['lead_id', 'cj_id', 'assigned_by'];
    public  function Lead()
    {
        return $this->belongsTo(Lead::class, 'lead_id','id');
    }
}
