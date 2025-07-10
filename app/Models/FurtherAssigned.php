<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FurtherAssigned extends Model
{
  protected $fillable = ['assigned_by', 'lead_id', 'assigned_user', 'created_at'];

  use HasFactory;

  public  function Lead()
  {
    return $this->belongsTo(Lead::class, 'lead_id', 'id');
  }
}
